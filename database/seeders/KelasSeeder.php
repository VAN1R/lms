<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $taId = DB::table('tahun_ajaran')->where('is_aktif', true)->value('id');

        // Ambil ID guru untuk wali kelas
        $guruIds = DB::table('users')->where('role', 'guru')->pluck('id');

        $kelas = [
            ['nama' => '10A', 'tingkat' => '10', 'wali_idx' => 3], // Bu Sari (idx 3)
            ['nama' => '10B', 'tingkat' => '10', 'wali_idx' => 4], // Pak Joko
            ['nama' => '10C', 'tingkat' => '10', 'wali_idx' => 5], // Bu Dewi
            ['nama' => '11A', 'tingkat' => '11', 'wali_idx' => 1], // Pak Wahyu
            ['nama' => '11B', 'tingkat' => '11', 'wali_idx' => 2], // Bu Rina
            ['nama' => '11C', 'tingkat' => '11', 'wali_idx' => 6], // Bu Ani
            ['nama' => '12A', 'tingkat' => '12', 'wali_idx' => 0], // Pak Budi (idx 0 = id pertama)
            ['nama' => '12B', 'tingkat' => '12', 'wali_idx' => 2], // Bu Rina
            ['nama' => '12C', 'tingkat' => '12', 'wali_idx' => 3], // Bu Sari
        ];

        foreach ($kelas as $k) {
            $waliId = $guruIds[$k['wali_idx']] ?? null;
            DB::table('kelas')->insert([
                'nama'           => $k['nama'],
                'tingkat'        => $k['tingkat'],
                'wali_kelas_id'  => $waliId,
                'tahun_ajaran_id'=> $taId,
                'kapasitas'      => 36,
                'is_aktif'       => true,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }

        // Assign siswa ke kelas 11A (kelas contoh dari desain)
        $kelas11aId = DB::table('kelas')->where('nama', '11A')->where('tahun_ajaran_id', $taId)->value('id');
        $siswaIds   = DB::table('profil_siswa')->pluck('user_id');

        foreach ($siswaIds as $sid) {
            DB::table('profil_siswa')
                ->where('user_id', $sid)
                ->update(['kelas_id' => $kelas11aId, 'updated_at' => now()]);
        }
    }
}
