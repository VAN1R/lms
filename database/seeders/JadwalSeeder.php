<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        $taId    = DB::table('tahun_ajaran')->where('is_aktif', true)->value('id');
        $kelas11a = DB::table('kelas')->where('nama', '11A')->where('tahun_ajaran_id', $taId)->value('id');

        $guruId  = fn($email) => DB::table('users')->where('email', $email)->value('id');
        $mapelId = fn($kode)  => DB::table('mata_pelajaran')->where('kode', $kode)->value('id');

        // Jadwal mingguan kelas 11A (sesuai desain di test.html)
        $jadwal = [
            // SENIN
            ['hari' => 'senin',  'jam_ke' => 1, 'jam_mulai' => '07:00', 'jam_selesai' => '07:45', 'mapel' => 'MTK', 'guru' => 'wahyu@learnup.sch.id'],
            ['hari' => 'senin',  'jam_ke' => 2, 'jam_mulai' => '07:45', 'jam_selesai' => '08:30', 'mapel' => 'MTK', 'guru' => 'wahyu@learnup.sch.id'],
            ['hari' => 'senin',  'jam_ke' => 3, 'jam_mulai' => '08:30', 'jam_selesai' => '09:15', 'mapel' => 'FIS', 'guru' => 'wahyu@learnup.sch.id'],
            ['hari' => 'senin',  'jam_ke' => 4, 'jam_mulai' => '09:30', 'jam_selesai' => '10:15', 'mapel' => 'BIN', 'guru' => 'sari@learnup.sch.id'],
            ['hari' => 'senin',  'jam_ke' => 5, 'jam_mulai' => '10:15', 'jam_selesai' => '11:00', 'mapel' => 'BIN', 'guru' => 'sari@learnup.sch.id'],
            // SELASA
            ['hari' => 'selasa', 'jam_ke' => 1, 'jam_mulai' => '07:00', 'jam_selesai' => '07:45', 'mapel' => 'KIM', 'guru' => 'rina@learnup.sch.id'],
            ['hari' => 'selasa', 'jam_ke' => 2, 'jam_mulai' => '07:45', 'jam_selesai' => '08:30', 'mapel' => 'KIM', 'guru' => 'rina@learnup.sch.id'],
            ['hari' => 'selasa', 'jam_ke' => 3, 'jam_mulai' => '08:30', 'jam_selesai' => '09:15', 'mapel' => 'BIG', 'guru' => 'joko@learnup.sch.id'],
            ['hari' => 'selasa', 'jam_ke' => 4, 'jam_mulai' => '09:30', 'jam_selesai' => '10:15', 'mapel' => 'BIO', 'guru' => 'rina@learnup.sch.id'],
            // RABU
            ['hari' => 'rabu',   'jam_ke' => 1, 'jam_mulai' => '07:00', 'jam_selesai' => '07:45', 'mapel' => 'MTK', 'guru' => 'wahyu@learnup.sch.id'],
            ['hari' => 'rabu',   'jam_ke' => 2, 'jam_mulai' => '07:45', 'jam_selesai' => '08:30', 'mapel' => 'INF', 'guru' => 'budi@learnup.sch.id'],
            ['hari' => 'rabu',   'jam_ke' => 3, 'jam_mulai' => '08:30', 'jam_selesai' => '09:15', 'mapel' => 'INF', 'guru' => 'budi@learnup.sch.id'],
            ['hari' => 'rabu',   'jam_ke' => 4, 'jam_mulai' => '09:30', 'jam_selesai' => '10:15', 'mapel' => 'FIS', 'guru' => 'wahyu@learnup.sch.id'],
            // KAMIS
            ['hari' => 'kamis',  'jam_ke' => 1, 'jam_mulai' => '07:00', 'jam_selesai' => '07:45', 'mapel' => 'BIG', 'guru' => 'joko@learnup.sch.id'],
            ['hari' => 'kamis',  'jam_ke' => 2, 'jam_mulai' => '07:45', 'jam_selesai' => '08:30', 'mapel' => 'BIG', 'guru' => 'joko@learnup.sch.id'],
            ['hari' => 'kamis',  'jam_ke' => 3, 'jam_mulai' => '08:30', 'jam_selesai' => '09:15', 'mapel' => 'KIM', 'guru' => 'rina@learnup.sch.id'],
            // JUMAT
            ['hari' => 'jumat',  'jam_ke' => 1, 'jam_mulai' => '07:00', 'jam_selesai' => '07:45', 'mapel' => 'BIN', 'guru' => 'sari@learnup.sch.id'],
            ['hari' => 'jumat',  'jam_ke' => 2, 'jam_mulai' => '07:45', 'jam_selesai' => '08:30', 'mapel' => 'MTK', 'guru' => 'wahyu@learnup.sch.id'],
            ['hari' => 'jumat',  'jam_ke' => 3, 'jam_mulai' => '08:30', 'jam_selesai' => '09:15', 'mapel' => 'BIO', 'guru' => 'rina@learnup.sch.id'],
        ];

        foreach ($jadwal as $j) {
            DB::table('jadwal')->insert([
                'kelas_id'        => $kelas11a,
                'mapel_id'        => $mapelId($j['mapel']),
                'guru_id'         => $guruId($j['guru']),
                'tahun_ajaran_id' => $taId,
                'hari'            => $j['hari'],
                'jam_mulai'       => $j['jam_mulai'],
                'jam_selesai'     => $j['jam_selesai'],
                'jam_ke'          => $j['jam_ke'],
                'ruangan'         => 'Ruang ' . strtoupper(substr($j['mapel'], 0, 1)) . rand(1, 5),
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        }
    }
}
