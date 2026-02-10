<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = ['kelas_id', 'nisn', 'nama_siswa', 'jenis_kelamin'];

    // Relasi: Siswa ini punya siapa kelasnya?
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}