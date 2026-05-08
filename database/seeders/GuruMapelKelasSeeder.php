<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GuruMapelKelasSeeder extends Seeder
{
    public function run(): void
    {
        $taId = DB::table('tahun_ajaran')->where('is_aktif', true)->value('id');

        // Helper closures
        $guruId  = fn($email) => DB::table('users')->where('email', $email)->value('id');
        $mapelId = fn($kode)  => DB::table('mata_pelajaran')->where('kode', $kode)->value('id');
        $kelasId = fn($nama)  => DB::table('kelas')->where('nama', $nama)->where('tahun_ajaran_id', $taId)->value('id');

        $assignments = [
            // Pak Wahyu → Matematika & Fisika
            ['guru' => 'wahyu@learnup.sch.id', 'mapel' => 'MTK', 'kelas' => '10A'],
            ['guru' => 'wahyu@learnup.sch.id', 'mapel' => 'MTK', 'kelas' => '11A'],
            ['guru' => 'wahyu@learnup.sch.id', 'mapel' => 'MTK', 'kelas' => '12A'],
            ['guru' => 'wahyu@learnup.sch.id', 'mapel' => 'FIS', 'kelas' => '11A'],
            ['guru' => 'wahyu@learnup.sch.id', 'mapel' => 'FIS', 'kelas' => '12A'],
            // Bu Rina → Kimia & Biologi
            ['guru' => 'rina@learnup.sch.id',  'mapel' => 'KIM', 'kelas' => '10A'],
            ['guru' => 'rina@learnup.sch.id',  'mapel' => 'KIM', 'kelas' => '11A'],
            ['guru' => 'rina@learnup.sch.id',  'mapel' => 'KIM', 'kelas' => '12B'],
            ['guru' => 'rina@learnup.sch.id',  'mapel' => 'BIO', 'kelas' => '10B'],
            ['guru' => 'rina@learnup.sch.id',  'mapel' => 'BIO', 'kelas' => '11A'],
            // Pak Budi → Informatika
            ['guru' => 'budi@learnup.sch.id',  'mapel' => 'INF', 'kelas' => '10A'],
            ['guru' => 'budi@learnup.sch.id',  'mapel' => 'INF', 'kelas' => '10B'],
            ['guru' => 'budi@learnup.sch.id',  'mapel' => 'INF', 'kelas' => '11A'],
            // Bu Sari → Bahasa Indonesia
            ['guru' => 'sari@learnup.sch.id',  'mapel' => 'BIN', 'kelas' => '10A'],
            ['guru' => 'sari@learnup.sch.id',  'mapel' => 'BIN', 'kelas' => '11A'],
            ['guru' => 'sari@learnup.sch.id',  'mapel' => 'BIN', 'kelas' => '12A'],
            // Pak Joko → Bahasa Inggris
            ['guru' => 'joko@learnup.sch.id',  'mapel' => 'BIG', 'kelas' => '10A'],
            ['guru' => 'joko@learnup.sch.id',  'mapel' => 'BIG', 'kelas' => '11A'],
            ['guru' => 'joko@learnup.sch.id',  'mapel' => 'BIG', 'kelas' => '12A'],
        ];

        foreach ($assignments as $a) {
            DB::table('guru_mapel_kelas')->insert([
                'guru_id'        => $guruId($a['guru']),
                'mapel_id'       => $mapelId($a['mapel']),
                'kelas_id'       => $kelasId($a['kelas']),
                'tahun_ajaran_id'=> $taId,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }
    }
}
