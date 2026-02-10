<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
{
    // Ambil semua kelas beserta data penilaian terakhirnya menggunakan Eager Loading
    $kelas = \App\Models\Kelas::with(['penilaians' => function($query) {
        $query->orderBy('tanggal_penilaian', 'desc');
    }])->get();

    return view('kelas.index', compact('kelas'));
}
}
