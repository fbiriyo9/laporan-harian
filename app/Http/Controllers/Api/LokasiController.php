<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasi = Lokasi::orderBy('nama')->get(['id', 'nama']);
        return response()->json($lokasi);
    }
}