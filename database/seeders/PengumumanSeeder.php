<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengumumanSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = DB::table('users')->where('role', 'admin')->value('id');

        $pengumuman = [
            [
                'judul'       => 'Jadwal Try Out SNBT Gelombang 2',
                'isi'         => 'Try Out SNBT Gelombang 2 akan dilaksanakan pada Sabtu, 18 April 2025. Seluruh siswa kelas 12 wajib hadir pukul 07.00 WIB. Bawa alat tulis dan kartu ujian.',
                'prioritas'   => 'urgent',
                'target_role' => 'siswa',
                'published_at'=> now()->subDays(2),
            ],
            [
                'judul'       => 'Libur Hari Kartini — 21 April 2025',
                'isi'         => 'Diberitahukan kepada seluruh warga sekolah bahwa pada tanggal 21 April 2025 adalah hari libur nasional dalam rangka memperingati Hari Kartini.',
                'prioritas'   => 'normal',
                'target_role' => 'semua',
                'published_at'=> now()->subDays(5),
            ],
            [
                'judul'       => 'Pengumpulan Rapor Semester Ganjil',
                'isi'         => 'Bapak/Ibu Guru diharapkan segera melengkapi nilai akhir semester ganjil paling lambat tanggal 25 April 2025. Nilai diinput melalui sistem LearnUp.',
                'prioritas'   => 'penting',
                'target_role' => 'guru',
                'published_at'=> now()->subDays(3),
            ],
            [
                'judul'       => 'Pelatihan Penggunaan LMS LearnUp',
                'isi'         => 'Diadakan pelatihan penggunaan sistem LearnUp untuk seluruh guru pada hari Sabtu, 10 Mei 2025 pukul 08.00 – 12.00 di Lab Komputer.',
                'prioritas'   => 'normal',
                'target_role' => 'guru',
                'published_at'=> now(),
            ],
        ];

        foreach ($pengumuman as $p) {
            DB::table('pengumuman')->insert([
                'dibuat_oleh' => $adminId,
                'judul'       => $p['judul'],
                'isi'         => $p['isi'],
                'prioritas'   => $p['prioritas'],
                'target_role' => $p['target_role'],
                'published_at'=> $p['published_at'],
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}
