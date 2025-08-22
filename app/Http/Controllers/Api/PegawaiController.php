<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    public function getByLokasiAndJabatan($lokasiId, $jabatanId)
    {
        $pegawai = Pegawai::where('lokasi_id', $lokasiId)
            ->where('jabatan_id', $jabatanId)
            ->orderBy('nama')
            ->get(['id', 'nama', 'nip']);
            
        return response()->json($pegawai);
    }
}