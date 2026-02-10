<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BUAT USER
        User::create(['name' => 'Admin Maja', 'email' => 'admin@maja.com', 'password' => Hash::make('123'), 'role' => 'admin']);
        User::create(['name' => 'Guru Maja', 'email' => 'guru@maja.com', 'password' => Hash::make('123'), 'role' => 'guru']);
        User::create(['name' => 'Siswa Maja', 'email' => 'siswa@maja.com', 'password' => Hash::make('123'), 'role' => 'siswa']);

        // 2. BUAT KRITERIA
        $kriterias = [
            'Kebersihan Lantai',
            'Kerapihan Meja & Kursi',
            'Kebersihan Kaca Jendela',
            'Ketersediaan Alat Kebersihan',
            'Kondisi Tempat Sampah'
        ];

        foreach ($kriterias as $k) {
            Kriteria::create(['nama_kriteria' => $k]);
        }

        // 3. BUAT KELAS & PENILAIAN OTOMATIS
        $daftarKelas = [
            'X RPL 1', 'X RPL 2', 'X TKJ 1', 'X TKJ 2', 
            'XI RPL 1', 'XI RPL 2', 'XI TKJ 1', 'XI TKJ 2',
            'XII RPL 1', 'XII RPL 2', 'XII AKL 1', 'XII AKL 2'
        ];

        $allKriteria = Kriteria::all();

        foreach ($daftarKelas as $namaKelas) {
            $kelas = Kelas::create([
                'nama_kelas' => $namaKelas,
                'wali_kelas' => 'Guru ' . $namaKelas
            ]);

            // Isi Penilaian untuk setiap kriteria di kelas ini
            foreach ($allKriteria as $krit) {
                $skorRandom = rand(70, 100); // Ngasih nilai acak 70-100
                
                Penilaian::create([
                    'kelas_id' => $kelas->id,
                    'kriteria_id' => $krit->id,
                    'tanggal_penilaian' => now()->format('Y-m-d'),
                    'skor' => $skorRandom,
                    'deskripsi' => 'Kondisi ' . $krit->nama_kriteria . ' di ' . $namaKelas . ' terpantau baik.'
                ]);
            }
        }
    }
}