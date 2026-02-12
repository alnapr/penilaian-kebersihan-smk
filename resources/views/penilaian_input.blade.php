<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Penilaian | SMKN 1 MAJA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #1e40af; --bg-soft: #f8fafc; }
        html, body { height: 100%; }
        body { background-color: var(--bg-soft); font-family: 'Inter', sans-serif; display: flex; flex-direction: column; }
        
        .navbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar-brand { font-weight: 800; color: var(--primary-color); }
        .main-content { flex: 1 0 auto; }
        .card-input { border: none; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); background: white; overflow: hidden; }
        .kriteria-row { border-bottom: 1px solid #f1f5f9; padding: 20px; transition: 0.3s; }
        .kriteria-row:hover { background-color: #fdfdfd; }
        .kriteria-row:last-child { border-bottom: none; }

        /* FIXED: Floating Action Button Style */
        .fab-container {
            position: fixed; /* Ini yang bikin melayang nempel di layar */
            bottom: 30px;
            left: 30px;
            z-index: 1050;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .btn-fab-back {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 10px 25px rgba(30, 64, 175, 0.3);
            transition: all 0.3s ease;
            border: none;
            background-color: var(--primary-color); /* Samakan dengan design halaman Info */
            color: white;
            text-decoration: none;
        }

        .btn-fab-back:hover {
            background-color: #1e3a8a;
            color: white;
            transform: scale(1.1) translateY(-5px);
        }

        .footer {
            flex-shrink: 0;
            background: #1e293b;
            color: #cbd5e1;
            padding: 40px 0 20px;
        }
        
        @media (max-width: 768px) {
            .fab-container { bottom: 20px; left: 20px; }
            .btn-fab-back { width: 55px; height: 55px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <img src="{{ asset('img/logoSMKN1MAJA.png') }}" alt="Logo" width="40" class="me-2">SMK Negeri 1 Maja
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('dashboard') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('kelas.index') }}">Data Kelas</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('kriteria.index') }}">Kriteria</a></li>
                <li class="nav-item dropdown ms-lg-3">
                    <a class="nav-link dropdown-toggle fw-bold text-primary" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fa fa-user-circle"></i> {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger fw-bold">
                                    <i class="fa fa-sign-out-alt me-2"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="main-content container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            @if(!request()->route('id'))
                <div class="card card-input mb-4 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <h5 class="fw-bold mb-3">Pilih Kelas yang Akan Dinilai</h5>
                        <form action="{{ route('penilaian.index') }}" method="GET" id="formPilihKelas">
                            <select name="kelas_id" class="form-select form-select-lg rounded-pill border-primary" onchange="document.getElementById('formPilihKelas').submit()">
                                <option value="">-- Klik untuk Pilih Kelas --</option>
                                @foreach($kelas as $item)
                                    <option value="{{ $item->id }}" {{ request('kelas_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                                                {{-- TOMBOL MELAYANG (FAB) - Hanya di Mobile --}}
                    <div class="fab-container d-flex d-md-none">
                        <a href="{{ route('dashboard') }}" class="btn-fab-back shadow-lg">
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                        </form>
                    </div>
                </div>
            @endif

            @if($dataKelas)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="fw-bold text-primary mb-0">Form Nilai: {{ $dataKelas->nama_kelas }}</h4>
                        <p class="text-muted small mb-0">Input penilaian untuk hari ini</p>
                    </div>
                    
                    @if(!empty($existingPenilaian))
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 shadow-sm">
                            <i class="fa fa-edit me-1"></i> Mode Edit
                        </span>
                    @else
                        <span class="badge bg-success text-white rounded-pill px-3 py-2 shadow-sm">
                            <i class="fa fa-plus-circle me-1"></i> Baru
                        </span>
                    @endif
                </div>

                <form action="{{ route('penilaian.simpan') }}" method="POST">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $dataKelas->id }}">

                    <div class="card card-input mb-4 shadow-sm">
                        <div class="card-body p-0">
                            @foreach($dataKriteria as $krit)
                            <div class="kriteria-row p-3 border-bottom">
                                <div class="row align-items-center g-3">
                                    <div class="col-md-4">
                                        <label class="fw-bold text-dark">{{ $krit->nama_kriteria }}</label>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <input type="number" name="skor[{{ $krit->id }}]" class="form-control text-center border-primary shadow-sm" placeholder="0-100" min="0" max="100" required value="{{ $existingPenilaian[$krit->id] ?? '' }}">
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <textarea name="deskripsi[{{ $krit->id }}]" class="form-control bg-light border-0" placeholder="Catatan tambahan..." rows="1">{{ $existingDeskripsi[$krit->id] ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-5">
                        <a href="{{ url()->previous() }}" class="btn btn-light rounded-pill px-4 fw-bold text-muted border">Batal</a>
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow">
                            <i class="fa fa-save me-2"></i> Simpan Penilaian
                        </button>
                    </div>

                    {{-- TOMBOL MELAYANG (FAB) - Hanya di Mobile --}}
                    <div class="fab-container d-flex d-md-none">
                        <a href="{{ url()->previous() }}" class="btn-fab-back shadow-lg">
                            <i class="fa fa-arrow-left"></i>
                        </a>
                    </div>
                </form>
            @else
                <div class="text-center py-5">
                    <div class="mb-3"><i class="fa fa-clipboard-list fa-4x text-primary opacity-25"></i></div>
                    <h5 class="text-muted">Siap Melakukan Penilaian?</h5>
                    <p class="text-muted small">Silakan pilih kelas melalui dropdown di atas.</p>
                </div>
            @endif
        </div>
    </div>
</main>

<footer class="footer mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="fw-bold text-white mb-3">SMK Negeri 1 MAJA</h5>
                <p class="small opacity-75">Sistem monitoring kebersihan digital SMKN 1 Maja.</p>
                <div class="mt-3">
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fa fa-globe fa-lg"></i></a>
                </div>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold text-white mb-3 text-uppercase small">Akses Cepat</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('dashboard') }}" class="text-decoration-none text-secondary">Beranda</a></li>
                    <li class="mb-2"><a href="{{ route('kelas.index') }}" class="text-decoration-none text-secondary">Data Kelas</a></li>
                    <li class="mb-2"><a href="{{ route('kriteria.index') }}" class="text-decoration-none text-secondary">Kriteria</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold text-white mb-3 text-uppercase small">Hubungi Kami</h6>
                <p class="small text-secondary"><i class="fa fa-map-marker-alt me-2 text-primary"></i> Jl. Pasukan Sindangkasih No.155 Maja</p>
            </div>
        </div>
        <hr class="my-4 border-secondary opacity-25">
        <div class="text-center small opacity-50">&copy; 2026 Alna SMKN 1 Maja.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>