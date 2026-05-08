<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TahunAjaranSeeder::class,
            UserSeeder::class,
            KelasSeeder::class,
            MataPelajaranSeeder::class,
            GuruMapelKelasSeeder::class,
            JadwalSeeder::class,
            PengumumanSeeder::class,
        ]);
    }
}
