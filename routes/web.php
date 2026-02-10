<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Http\Controllers\ProfileController;

// 1. AUTH & REDIRECT
Route::get('/', function () { return redirect()->route('login'); });

Route::middleware(['auth'])->group(function () {
    
// 2. DASHBOARD (Semua Role)
Route::get('/dashboard', function () {
    $jumlahKelas = Kelas::count();
    $jumlahKriteria = Kriteria::count();
    $rataRataNilai = round(Penilaian::avg('skor'), 1) ?? 0;
    
    // Ambil data kelas untuk dropdown cetak
    $kelas = Kelas::all(); 

    $ranking = Kelas::withAvg('penilaians as rata_skor', 'skor')->orderByDesc('rata_skor')->get();
    $sudahDinilai = $ranking->where('rata_skor', '>', 0);
    $top3 = $sudahDinilai->take(3);
    $bottom3 = $sudahDinilai->take(-3)->reverse(); 
    $tertinggiObj = $sudahDinilai->first();
    $nilaiTertinggi = $tertinggiObj ? round($tertinggiObj->rata_skor, 1) . " (" . $tertinggiObj->nama_kelas . ")" : "N/A";
    $terendahObj = $sudahDinilai->last(); 
    $nilaiTerendah = $terendahObj ? round($terendahObj->rata_skor, 1) . " (" . $terendahObj->nama_kelas . ")" : "N/A";

    // Tambahkan 'kelas' ke dalam compact
    return view('dashboard', compact('jumlahKelas', 'jumlahKriteria', 'rataRataNilai', 'top3', 'bottom3', 'nilaiTertinggi', 'nilaiTerendah', 'kelas'));
})->name('dashboard');

    // 3. DATA KELAS (Semua Role)
    Route::get('/data-kelas', function () {
        $kelas = Kelas::withAvg('penilaians as rata_skor', 'skor')->get();
        return view('kelas_index', compact('kelas'));
    })->name('kelas.index');

    Route::get('/data-kelas/info/{id}', function ($id) {
        $kelas = Kelas::withAvg('penilaians as rata_skor', 'skor')->findOrFail($id);
        $latestDate = Penilaian::where('kelas_id', $id)->latest('tanggal_penilaian')->value('tanggal_penilaian');
        if ($latestDate) {
            $kelas->load(['penilaians' => function($query) use ($latestDate) {
                $query->where('tanggal_penilaian', $latestDate)->with('kriteria');
            }]);
        }
        return view('kelas_info', compact('kelas'));
    })->name('kelas.info');

    // 4. KRITERIA (Semua Role)
    Route::get('/kriteria', function () {
        $kriteria = Kriteria::all();
        return view('kriteria_index', compact('kriteria'));
    })->name('kriteria.index');

    // 5. PROSES PENILAIAN (Input Skor)
    Route::get('/penilaian', function (Request $request) {
        $kelas = Kelas::all();
        $dataKriteria = Kriteria::all();
        $selectedKelasId = $request->query('kelas_id');
        $dataKelas = $selectedKelasId ? Kelas::find($selectedKelasId) : null;
        $existingPenilaian = [];
        $existingDeskripsi = [];

        if ($selectedKelasId) {
            $latestRecord = Penilaian::where('kelas_id', $selectedKelasId)->latest('tanggal_penilaian')->first();
            if ($latestRecord) {
                $existingPenilaian = Penilaian::where('kelas_id', $selectedKelasId)->where('tanggal_penilaian', $latestRecord->tanggal_penilaian)->pluck('skor', 'kriteria_id')->toArray();
                $existingDeskripsi = Penilaian::where('kelas_id', $selectedKelasId)->where('tanggal_penilaian', $latestRecord->tanggal_penilaian)->pluck('deskripsi', 'kriteria_id')->toArray();
            }
        }
        return view('penilaian_input', compact('kelas', 'dataKriteria', 'dataKelas', 'existingPenilaian', 'existingDeskripsi'));
    })->name('penilaian.index');

    Route::middleware(['checkrole:admin,guru,siswa'])->group(function () {
        Route::get('/penilaian/input/{id}', function ($id) {
            $kelas = Kelas::all(); 
            $dataKriteria = Kriteria::all();
            $dataKelas = Kelas::findOrFail($id);
            $existingPenilaian = Penilaian::where('kelas_id', $id)->where('tanggal_penilaian', now()->format('Y-m-d'))->pluck('skor', 'kriteria_id')->toArray();
            $existingDeskripsi = Penilaian::where('kelas_id', $id)->where('tanggal_penilaian', now()->format('Y-m-d'))->pluck('deskripsi', 'kriteria_id')->toArray();
            return view('penilaian_input', compact('kelas', 'dataKriteria', 'dataKelas', 'existingPenilaian', 'existingDeskripsi'));
        })->name('penilaian.input');

        Route::post('/penilaian/simpan', function (Request $request) {
            foreach ($request->skor as $k_id => $nilai) {
                Penilaian::updateOrCreate(
                    ['kelas_id' => $request->kelas_id, 'kriteria_id' => $k_id, 'tanggal_penilaian' => now()->format('Y-m-d')],
                    ['skor' => $nilai, 'deskripsi' => $request->deskripsi[$k_id] ?? null]
                );
            }
            return redirect()->route('dashboard')->with('success', 'Berhasil!');
        })->name('penilaian.simpan');
    });

    // 6. KHUSUS ADMIN (Manage Kelas & Kriteria)
    Route::middleware(['checkrole:admin'])->group(function () {
        // Manage Kelas
        Route::post('/data-kelas/simpan', function (Request $request) {
            Kelas::create($request->all());
            return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambah');
        })->name('kelas.simpan');

        Route::put('/data-kelas/update/{id}', function (Request $request, $id) {
            Kelas::findOrFail($id)->update($request->all());
            return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil diubah');
        })->name('kelas.update');

        Route::delete('/data-kelas/hapus/{id}', function ($id) {
            Kelas::findOrFail($id)->delete();
            return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus');
        })->name('kelas.hapus');

        // Manage Kriteria
        Route::post('/kriteria/simpan', function (Request $request) {
            Kriteria::create($request->all());
            return redirect()->back()->with('success', 'Kriteria berhasil ditambah!');
        })->name('kriteria.simpan');

        // INI YANG TADI GA ADA: Update Kriteria
        Route::put('/kriteria/update/{id}', function (Request $request, $id) {
            Kriteria::findOrFail($id)->update($request->all());
            return redirect()->route('kriteria.index')->with('success', 'Kriteria berhasil diubah!');
        })->name('kriteria.update');

        Route::delete('/kriteria/hapus/{id}', function ($id) {
            Kriteria::findOrFail($id)->delete();
            return redirect()->back()->with('success', 'Kriteria berhasil dihapus!');
        })->name('kriteria.hapus');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // 7. FITUR CETAK
Route::get('/penilaian/cetak', function (Request $request) {
    $kelasId = $request->query('kelas_id');
    
    // Cari kelas beserta nilai terakhirnya
    $kelas = Kelas::withAvg('penilaians as rata_skor', 'skor')->findOrFail($kelasId);
    
    $latestDate = Penilaian::where('kelas_id', $kelasId)->latest('tanggal_penilaian')->value('tanggal_penilaian');
    
    if ($latestDate) {
        $kelas->load(['penilaians' => function($query) use ($latestDate) {
            $query->where('tanggal_penilaian', $latestDate)->with('kriteria');
        }]);
    }

    return view('penilaian_cetak', compact('kelas', 'latestDate'));
})->name('penilaian.cetak');
});

require __DIR__.'/auth.php';