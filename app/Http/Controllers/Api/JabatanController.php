<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Pegawai;

class JabatanController extends Controller
{
    public function getByLokasi($lokasiId)
    {
        // OPSI 1: Tampilkan semua jabatan (tidak terbatas lokasi)
        // Gunakan ini jika ingin semua jabatan muncul di setiap lokasi
        $jabatan = Jabatan::orderBy('nama')->get(['id', 'nama']);
        
        // OPSI 2: Hanya jabatan yang ada pegawainya di lokasi tersebut
        // Uncomment code di bawah jika ingin filter berdasarkan lokasi
        /*
        $jabatanIds = Pegawai::where('lokasi_id', $lokasiId)
            ->distinct()
            ->pluck('jabatan_id');
            
        $jabatan = Jabatan::whereIn('id', $jabatanIds)
            ->orderBy('nama')
            ->get(['id', 'nama']);
        */
            
        return response()->json($jabatan);
    }
}