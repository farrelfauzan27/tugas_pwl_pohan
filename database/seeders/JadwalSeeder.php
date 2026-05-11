<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $nidnList = DB::table('dosen')->pluck('nidn')->toArray();
        $kodeMkList = DB::table('matakuliah')->pluck('kode_matakuliah')->toArray();

        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $kelasList = ['A', 'B', 'C'];
        $jamList = [
            '07:30:00', '09:10:00', '10:50:00',
            '13:00:00', '14:40:00', '16:20:00',
        ];

        $jadwal = [];
        foreach ($kodeMkList as $i => $kodeMk) {
            foreach ($kelasList as $j => $kelas) {
                $jadwal[] = [
                    'kode_matakuliah' => $kodeMk,
                    'nidn'            => $nidnList[($i + $j) % count($nidnList)],
                    'kelas'           => $kelas,
                    'hari'            => $hariList[($i + $j) % count($hariList)],
                    'jam'             => Carbon::parse('2026-01-01 ' . $jamList[($i + $j) % count($jamList)]),
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ];
            }
        }

        foreach ($jadwal as $jdw) {
            DB::table('jadwal')->insert($jdw);
        }

        $this->command->info('JadwalSeeder selesai: ' . count($jadwal) . ' data jadwal berhasil ditambahkan.');
    }
}
