<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('kriterias', function (Blueprint $table) {
        $table->id();
        $table->string('nama_kriteria'); // Contoh: Kebersihan Lantai
        $table->integer('bobot')->default(1); // Jika nanti mau ada kriteria yang nilainya lebih penting
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kriterias');
    }
};
