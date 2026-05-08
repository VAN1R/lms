<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──────────────────────────────────────────────────────────────
        $adminId = DB::table('users')->insertGetId([
            'name'       => 'Siti Aminah',
            'email'      => 'admin@learnup.sch.id',
            'password'   => Hash::make('password'),
            'role'       => 'admin',
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ── Guru ───────────────────────────────────────────────────────────────
        $guru = [
            ['name' => 'Wahyu Santoso',    'email' => 'wahyu@learnup.sch.id',    'nip' => '198503152010011001'],
            ['name' => 'Rina Kusumawati',  'email' => 'rina@learnup.sch.id',     'nip' => '198712042011012002'],
            ['name' => 'Budi Prasetyo',    'email' => 'budi@learnup.sch.id',     'nip' => '197809202009011003'],
            ['name' => 'Sari Indrawati',   'email' => 'sari@learnup.sch.id',     'nip' => '199001152012012004'],
            ['name' => 'Joko Widodo',      'email' => 'joko@learnup.sch.id',     'nip' => '198605102011011005'],
            ['name' => 'Dewi Rahayu',      'email' => 'dewi@learnup.sch.id',     'nip' => '199203082013012006'],
            ['name' => 'Ani Sumarni',      'email' => 'ani@learnup.sch.id',      'nip' => '198808162010012007'],
        ];

        foreach ($guru as $g) {
            $guruId = DB::table('users')->insertGetId([
                'name'       => $g['name'],
                'email'      => $g['email'],
                'password'   => Hash::make('password'),
                'role'       => 'guru',
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('profil_guru')->insert([
                'user_id'    => $guruId,
                'nip'        => $g['nip'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ── Siswa (sample — Kelas 11A, 36 siswa) ──────────────────────────────
        $namaLakiLaki = [
            'Ahmad Fauzi', 'Budi Hartono', 'Dimas Pratama', 'Eko Setiawan', 'Fajar Nugraha',
            'Gilang Ramadhan', 'Hendra Kusuma', 'Ivan Saputra', 'Jaka Wibowo', 'Kevin Hidayat',
            'Lukman Hakim', 'Muhammad Rizky', 'Noval Ardiansyah', 'Oscar Firmansyah', 'Putra Mahardika',
            'Rafli Anggara', 'Surya Dinata', 'Teguh Santoso',
        ];
        $namaPerempuan = [
            'Aisha Putri', 'Bella Safira', 'Citra Dewi', 'Dinda Amelia', 'Eva Nurhaliza',
            'Fira Ramadhani', 'Gina Septiani', 'Hana Wijaya', 'Indah Permatasari', 'Julia Maharani',
            'Kirana Sari', 'Layla Azzahra', 'Mira Septiani', 'Nisa Safira', 'Oktavia Dewi',
            'Putri Anggraini', 'Rina Fitriani', 'Siska Wulandari',
        ];

        $allSiswa = array_merge($namaLakiLaki, $namaPerempuan);

        foreach ($allSiswa as $i => $nama) {
            $slug    = strtolower(str_replace(' ', '.', $nama));
            $siswaId = DB::table('users')->insertGetId([
                'name'       => $nama,
                'email'      => "{$slug}@siswa.learnup.sch.id",
                'password'   => Hash::make('password'),
                'role'       => 'siswa',
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('profil_siswa')->insert([
                'user_id'    => $siswaId,
                'nis'        => '2025' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'kelas_id'   => null, // akan di-update setelah KelasSeeder
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
