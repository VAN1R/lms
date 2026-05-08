<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tahun_ajaran')->insert([
            [
                'nama'            => '2024/2025',
                'semester'        => 'ganjil',
                'tanggal_mulai'   => '2024-07-15',
                'tanggal_selesai' => '2024-12-20',
                'is_aktif'        => false,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'nama'            => '2024/2025',
                'semester'        => 'genap',
                'tanggal_mulai'   => '2025-01-06',
                'tanggal_selesai' => '2025-06-20',
                'is_aktif'        => false,
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            [
                'nama'            => '2025/2026',
                'semester'        => 'ganjil',
                'tanggal_mulai'   => '2025-07-14',
                'tanggal_selesai' => '2025-12-19',
                'is_aktif'        => true,   // ← semester aktif saat ini
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
        ]);
    }
}
