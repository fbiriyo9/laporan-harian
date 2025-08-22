<?php
namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Kegiatan;
use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'lokasi_id' => 'required|exists:lokasi,id',
            'jabatan_id' => 'required|exists:jabatan,id',
            'pegawai_id' => 'required|exists:pegawai,id',
            'kegiatan' => 'required|array|min:1',
            'kegiatan.*.tanggal' => 'required|date',
            'kegiatan.*.deskripsi' => 'required|string|max:1000',
            'kegiatan.*.foto.*' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        try {
            DB::beginTransaction();

            // Create laporan
            $laporan = Laporan::create([
                'lokasi_id' => $request->lokasi_id,
                'jabatan_id' => $request->jabatan_id,
                'pegawai_id' => $request->pegawai_id,
                'tanggal_laporan' => now()->toDateString(),
                'status' => 'dikirim',
            ]);

            // Create kegiatan
            foreach ($request->kegiatan as $index => $kegiatanData) {
                $kegiatan = Kegiatan::create([
                    'laporan_id' => $laporan->id,
                    'tanggal_kegiatan' => $kegiatanData['tanggal'],
                    'deskripsi' => $kegiatanData['deskripsi'],
                    'urutan' => $index + 1,
                ]);

                // Handle foto uploads
                if (isset($kegiatanData['foto'])) {
                    foreach ($kegiatanData['foto'] as $progress => $foto) {
                        if ($foto && $foto->isValid()) {
                            $this->storeFoto($kegiatan, $foto, $progress);
                        }
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil disimpan!',
                'laporan_id' => $laporan->id
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    private function storeFoto($kegiatan, $foto, $progress)
{
    $namaFile = time() . '_' . $progress . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
    $path = 'foto-kegiatan/' . $kegiatan->id;
    
    try {
        // PENTING: GUNAKAN DISK 'public' BUKAN DISK DEFAULT!
        
        // OPSI 1: Dengan GD Library (jika sudah terinstall)
        if (extension_loaded('gd')) {
            $image = Image::make($foto);
            $image->resize(800, 600, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            
            // ✅ BENAR: Simpan ke storage/app/public/ menggunakan disk('public')
            $fullPath = $path . '/' . $namaFile;
            Storage::disk('public')->put($fullPath, $image->encode('jpg', 85));
            
        } else {
            // ✅ BENAR: Tanpa GD Library - gunakan disk('public')
            $fullPath = Storage::disk('public')->putFileAs($path, $foto, $namaFile);
        }

        // ✅ BENAR: Simpan path relatif ke database (tanpa 'storage/')
        Foto::create([
            'kegiatan_id' => $kegiatan->id,
            'nama_file' => $namaFile,
            'nama_asli' => $foto->getClientOriginalName(),
            'progress' => $progress,
            'path' => $fullPath, // Path: foto-kegiatan/1/filename.jpg
            'ukuran' => $foto->getSize(),
        ]);
        
        // DEBUG: Log untuk memastikan path benar
        \Log::info('Foto disimpan di: storage/app/public/' . $fullPath);
        \Log::info('URL foto: ' . asset('storage/' . $fullPath));
        
    } catch (\Exception $e) {
        \Log::error('Error storing foto: ' . $e->getMessage());
        throw $e;
    }
}

// ❌ SALAH - JANGAN GUNAKAN INI:
// Storage::put() // Simpan ke storage/app/ (private)
// Storage::putFileAs() // Simpan ke storage/app/ (private)

// ✅ BENAR - GUNAKAN INI:
// Storage::disk('public')->put() // Simpan ke storage/app/public/
// Storage::disk('public')->putFileAs() // Simpan ke storage/app/public/

    public function show(Laporan $laporan)
    {
        $laporan->load(['lokasi', 'jabatan', 'pegawai', 'kegiatan.foto']);
        return view('laporan.show', compact('laporan'));
    }
}