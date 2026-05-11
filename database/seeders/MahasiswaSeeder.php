<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua nidn dosen yang tersedia
        $nidnList = DB::table('dosen')->pluck('nidn')->toArray();

        $mahasiswa = [
            ['npm' => '2210101001', 'nama' => 'Ahmad Fauzi',         'nidn' => $nidnList[0]],
            ['npm' => '2210101002', 'nama' => 'Bella Permata Sari',  'nidn' => $nidnList[1]],
            ['npm' => '2210101003', 'nama' => 'Candra Setiawan',     'nidn' => $nidnList[2]],
            ['npm' => '2210101004', 'nama' => 'Diana Pratiwi',       'nidn' => $nidnList[0]],
            ['npm' => '2210101005', 'nama' => 'Eko Purnomo',         'nidn' => $nidnList[3]],
            ['npm' => '2210101006', 'nama' => 'Fitri Handayani',     'nidn' => $nidnList[1]],
            ['npm' => '2210101007', 'nama' => 'Gilang Ramadhan',     'nidn' => $nidnList[4]],
            ['npm' => '2210101008', 'nama' => 'Hani Safitri',        'nidn' => $nidnList[2]],
            ['npm' => '2210101009', 'nama' => 'Ivan Kurniawan',      'nidn' => $nidnList[5]],
            ['npm' => '2210101010', 'nama' => 'Julia Anggraini',     'nidn' => $nidnList[3]],
            ['npm' => '2210101011', 'nama' => 'Kevin Dwi Putra',     'nidn' => $nidnList[6]],
            ['npm' => '2210101012', 'nama' => 'Laila Nur Azizah',    'nidn' => $nidnList[4]],
            ['npm' => '2210101013', 'nama' => 'Muhammad Rizky',      'nidn' => $nidnList[7]],
            ['npm' => '2210101014', 'nama' => 'Nadia Ramadhani',     'nidn' => $nidnList[5]],
            ['npm' => '2210101015', 'nama' => 'Oscar Ferdian',       'nidn' => $nidnList[8]],
            ['npm' => '2210101016', 'nama' => 'Putri Ayu Lestari',   'nidn' => $nidnList[6]],
            ['npm' => '2210101017', 'nama' => 'Qori Indah Sari',     'nidn' => $nidnList[9]],
            ['npm' => '2210101018', 'nama' => 'Rafi Akbar Maulana',  'nidn' => $nidnList[7]],
            ['npm' => '2210101019', 'nama' => 'Sinta Dewi Astuti',   'nidn' => $nidnList[8]],
            ['npm' => '2210101020', 'nama' => 'Teguh Ari Wibowo',    'nidn' => $nidnList[9]],
        ];

        foreach ($mahasiswa as $m) {
            DB::table('mahasiswa')->insert([
                'npm'        => $m['npm'],
                'nidn'       => $m['nidn'],
                'nama'       => $m['nama'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('MahasiswaSeeder selesai: ' . count($mahasiswa) . ' data mahasiswa berhasil ditambahkan.');
    }
}
