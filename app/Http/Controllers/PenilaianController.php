<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
use App\Models\Kelas;       
use App\Models\Penilaian;

class PenilaianController extends Controller
{
    // ... fungsi-fungsi lain

    public function cetak(Request $request)
    {
        $kelasId = $request->kelas_id;
        
        // Ambil data kelas beserta penilaiannya
        $kelas = Kelas::with(['penilaians.kriteria'])->findOrFail($kelasId);

        return view('penilaian.cetak', compact('kelas'));
    }
}