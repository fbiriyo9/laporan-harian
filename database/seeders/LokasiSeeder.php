<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lokasi;

class LokasiSeeder extends Seeder
{
    public function run()
    {
        $lokasi = [
            ['nama' => 'Kejuron Klampis'],
            ['nama' => 'Kejuron Tanah Merah'],
            ['nama' => 'Kejuron Jeruk Purut'],
        ];

        foreach ($lokasi as $lok) {
            Lokasi::create($lok);
        }
    }
}