<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KrsSeeder extends Seeder
{
    public function run(): void
    {
        $npmList = DB::table('mahasiswa')->pluck('npm')->toArray();
        $kodeMkList = DB::table('matakuliah')->pluck('kode_matakuliah')->toArray();

        $krsData = [];
        $inserted = [];

        foreach ($npmList as $npm) {
            // Setiap mahasiswa ambil 4-6 matakuliah acak (disimulasikan dengan offset)
            $jumlahMk = rand(4, 6);
            $offset = array_search($npm, $npmList); // offset berbeda per mahasiswa
            for ($i = 0; $i < $jumlahMk; $i++) {
                $kodeMk = $kodeMkList[($offset + $i) % count($kodeMkList)];
                $key = $npm . '_' . $kodeMk;
                if (!isset($inserted[$key])) {
                    $inserted[$key] = true;
                    $krsData[] = [
                        'npm'              => $npm,
                        'kode_matakuliah'  => $kodeMk,
                        'created_at'       => now(),
                        'updated_at'       => now(),
                    ];
                }
            }
        }

        foreach ($krsData as $krs) {
            DB::table('krs')->insert($krs);
        }

        $this->command->info('KrsSeeder selesai: ' . count($krsData) . ' data KRS berhasil ditambahkan.');
    }
}
