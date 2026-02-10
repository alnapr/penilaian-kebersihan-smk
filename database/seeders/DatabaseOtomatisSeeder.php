<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Kriteria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat User
        User::create(['name' => 'Admin', 'email' => 'admin@maja.com', 'password' => Hash::make('123'), 'role' => 'admin']);
        User::create(['name' => 'Guru', 'email' => 'guru@maja.com', 'password' => Hash::make('123'), 'role' => 'guru']);
        User::create(['name' => 'Siswa', 'email' => 'siswa@maja.com', 'password' => Hash::make('123'), 'role' => 'siswa']);

        // Buat Contoh Kelas
        Kelas::create(['nama_kelas' => 'X RPL 1']);
        Kelas::create(['nama_kelas' => 'XI TKJ 2']);

        // Buat Contoh Kriteria
        Kriteria::create(['nama_kriteria' => 'Kebersihan Lantai']);
        Kriteria::create(['nama_kriteria' => 'Kerapihan Meja']);
    }
}