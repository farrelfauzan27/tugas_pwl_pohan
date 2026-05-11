<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = [
            ['nidn' => '0101017001', 'nama' => 'Dr. Budi Santoso, M.Kom'],
            ['nidn' => '0202027802', 'nama' => 'Dr. Siti Rahayu, M.T'],
            ['nidn' => '0303038503', 'nama' => 'Agus Wijaya, S.Kom, M.Cs'],
            ['nidn' => '0404049004', 'nama' => 'Dewi Kusuma, M.Kom'],
            ['nidn' => '0505057504', 'nama' => 'Hendra Gunawan, M.T'],
            ['nidn' => '0606068005', 'nama' => 'Rina Marlina, M.Kom'],
            ['nidn' => '0707079506', 'nama' => 'Dimas Prasetyo, M.Cs'],
            ['nidn' => '0808088807', 'nama' => 'Nur Hidayat, M.T'],
            ['nidn' => '0909097208', 'nama' => 'Lestari Wulandari, M.Kom'],
            ['nidn' => '1010107609', 'nama' => 'Wahyu Hidayanto, M.T'],
        ];

        foreach ($dosen as $d) {
            DB::table('dosen')->insert([
                'nidn'       => $d['nidn'],
                'nama'       => $d['nama'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('DosenSeeder selesai: ' . count($dosen) . ' data dosen berhasil ditambahkan.');
    }
}
