<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    public function run()
    {
        $pegawai = [
            // Kejuron Klampis
            ['nama' => 'Febri Hariyono', 'nip' => '1042302900120112976', 'lokasi_id' => 1, 'jabatan_id' => 2, 'email' => 'fbiriyo@gmail.com'],
            ['nama' => 'Moh. Edi Supandi', 'nip' => '1042302900120112975', 'lokasi_id' => 1, 'jabatan_id' => 2, 'email' => 'sari@company.com'],
            ['nama' => 'Rina Sari', 'nip' => 'PEG003', 'lokasi_id' => 1, 'jabatan_id' => 2, 'email' => 'rina@company.com'],
            ['nama' => 'Dedi Kurniawan', 'nip' => 'PEG004', 'lokasi_id' => 1, 'jabatan_id' => 2, 'email' => 'dedi@company.com'],
            ['nama' => 'Andi Wijaya', 'nip' => 'PEG005', 'lokasi_id' => 1, 'jabatan_id' => 3, 'email' => 'andi@company.com'],
            ['nama' => 'Lisa Permata', 'nip' => 'PEG006', 'lokasi_id' => 1, 'jabatan_id' => 3, 'email' => 'lisa@company.com'],
            ['nama' => 'Rudi Hartono', 'nip' => 'PEG007', 'lokasi_id' => 1, 'jabatan_id' => 3, 'email' => 'rudi@company.com'],
            
            // Kejuron Tanah Merah
            ['nama' => 'Abdul Rahman', 'nip' => 'PEG008', 'lokasi_id' => 2, 'jabatan_id' => 1, 'email' => 'hendra@company.com'],
            ['nama' => 'Fitri Handayani', 'nip' => 'PEG009', 'lokasi_id' => 2, 'jabatan_id' => 2, 'email' => 'fitri@company.com'],
            ['nama' => 'Agus Setiawan', 'nip' => 'PEG010', 'lokasi_id' => 2, 'jabatan_id' => 2, 'email' => 'agus@company.com'],
            ['nama' => 'Dewi Lestari', 'nip' => 'PEG011', 'lokasi_id' => 2, 'jabatan_id' => 3, 'email' => 'dewi@company.com'],
            ['nama' => 'Yudi Pratama', 'nip' => 'PEG012', 'lokasi_id' => 2, 'jabatan_id' => 3, 'email' => 'yudi@company.com'],
            
            // Kejuron Jeruk Purut
            ['nama' => 'Moh. Sujai', 'nip' => 'PEG013', 'lokasi_id' => 3, 'jabatan_id' => 1, 'email' => 'indra@company.com'],
            ['nama' => 'Ratna Sari', 'nip' => 'PEG014', 'lokasi_id' => 3, 'jabatan_id' => 2, 'email' => 'ratna@company.com'],
            ['nama' => 'Joko Widodo', 'nip' => 'PEG015', 'lokasi_id' => 3, 'jabatan_id' => 2, 'email' => 'joko@company.com'],
            ['nama' => 'Eko Prasetyo', 'nip' => 'PEG016', 'lokasi_id' => 3, 'jabatan_id' => 3, 'email' => 'eko@company.com'],
            ['nama' => 'Lina Marlina', 'nip' => 'PEG017', 'lokasi_id' => 3, 'jabatan_id' => 3, 'email' => 'lina@company.com'],
                        
        ];

        foreach ($pegawai as $peg) {
            Pegawai::create($peg);
        }
    }
}