<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            LokasiSeeder::class,
            JabatanSeeder::class,
            PegawaiSeeder::class,
        ]);
    }
}