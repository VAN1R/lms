<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $mapel = [
            ['nama' => 'Matematika',       'kode' => 'MTK', 'warna' => '#3B82F6', 'kkm' => 75],
            ['nama' => 'Fisika',           'kode' => 'FIS', 'warna' => '#F59E0B', 'kkm' => 75],
            ['nama' => 'Kimia',            'kode' => 'KIM', 'warna' => '#8B5CF6', 'kkm' => 75],
            ['nama' => 'Biologi',          'kode' => 'BIO', 'warna' => '#10B981', 'kkm' => 75],
            ['nama' => 'Bahasa Indonesia', 'kode' => 'BIN', 'warna' => '#EC4899', 'kkm' => 75],
            ['nama' => 'Bahasa Inggris',   'kode' => 'BIG', 'warna' => '#06B6D4', 'kkm' => 75],
            ['nama' => 'Informatika',      'kode' => 'INF', 'warna' => '#06B6D4', 'kkm' => 75],
            ['nama' => 'Sejarah',          'kode' => 'SEJ', 'warna' => '#EF4444', 'kkm' => 75],
            ['nama' => 'Geografi',         'kode' => 'GEO', 'warna' => '#10B981', 'kkm' => 75],
            ['nama' => 'Ekonomi',          'kode' => 'EKO', 'warna' => '#F59E0B', 'kkm' => 75],
            ['nama' => 'Sosiologi',        'kode' => 'SOS', 'warna' => '#8B5CF6', 'kkm' => 75],
            ['nama' => 'Pendidikan Agama', 'kode' => 'PAI', 'warna' => '#1E2875', 'kkm' => 75],
            ['nama' => 'PPKN',             'kode' => 'PKN', 'warna' => '#EF4444', 'kkm' => 75],
            ['nama' => 'Penjas',           'kode' => 'PJK', 'warna' => '#10B981', 'kkm' => 70],
        ];

        foreach ($mapel as $m) {
            DB::table('mata_pelajaran')->insert([
                'nama'       => $m['nama'],
                'kode'       => $m['kode'],
                'warna'      => $m['warna'],
                'kkm'        => $m['kkm'],
                'is_aktif'   => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
