<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kelas', 'wali_kelas'];

    /**
     * Relasi ke tabel Penilaian
     * Ini wajib ada agar ranking di Dashboard bisa update otomatis
     */
    public function penilaians()
{
    return $this->hasMany(Penilaian::class, 'kelas_id');
}
    public function getRataSkorAttribute()
{
    // Mengambil rata-rata kolom 'skor' dari relasi penilaians
    // Jika tidak ada nilai, maka hasilnya 0
    return $this->penilaians()->avg('skor') ?: 0;
}
}