<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jabatan;

class JabatanSeeder extends Seeder
{
    public function run()
    {
        $jabatan = [
            ['nama' => 'ASN', 'deskripsi' => 'PNS'],
            ['nama' => 'PPA', 'deskripsi' => 'Petugas Pintu Air'],
            ['nama' => 'Pekarya', 'deskripsi' => 'Tenaga Harian Lepas'],
        ];

        foreach ($jabatan as $jab) {
            Jabatan::create($jab);
        }
    }
}