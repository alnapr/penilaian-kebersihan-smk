<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penilaian | E-MAJIK SMKN 1 MAJA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #1e40af; --bg-soft: #f8fafc; }
        html, body { height: 100%; }
        body { background-color: var(--bg-soft); font-family: 'Inter', sans-serif; display: flex; flex-direction: column; }
        /* Navbar & Hamburger */
        .navbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar-brand { font-weight: 800; color: var(--primary-color); }
        .main-content { flex: 1 0 auto; }
        .card-detail { border: none; border-radius: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .score-circle { width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; border: 5px solid #e2e8f0; }
        .kriteria-item { background: white; border-radius: 15px; padding: 20px; margin-bottom: 15px; border-left: 6px solid var(--primary-color); }
        .btn-floating-back {
    position: fixed;
    bottom: 30px; /* Jarak dari bawah */
    left: 20px;   /* Posisi di kiri */
    z-index: 1050;
    background-color: var(--primary-color);
    color: white;
    padding: 12px 20px;
    border-radius: 50px; /* Bentuk kapsul */
    text-decoration: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-floating-back:hover {
    color: white;
    transform: translateY(-5px); /* Efek melayang saat hover */
    background-color: #172554; /* Warna lebih gelap saat hover */
}

/* Jika di HP (Layar Kecil), buat jadi bulat saja agar tidak makan tempat */
@media (max-width: 576px) {
    .btn-floating-back {
        width: 50px;
        height: 50px;
        padding: 0;
        bottom: 20px;
        left: 15px;
    }
}
        .footer {
    flex-shrink: 0;
    background: #1e293b;
    color: #cbd5e1;
    padding: 40px 0 20px;
}
        
        @media (max-width: 768px) {
            .stat-title { font-size: 0.8rem; }
            .stat-value { font-size: 1.2rem; }
        }
    </style>
</head>
<body class="min-vh-100">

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
                <li class="nav-item"><a class="nav-link fw-semibold active" href="{{ route('kelas.index') }}">Data Kelas</a></li>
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
<br>

<main class="main-content container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <div class="card card-detail bg-primary text-white mb-4 overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    <div class="row align-items-center text-center text-md-start">
                        <div class="col-md-8">
                            <span class="badge bg-white text-primary mb-2 px-3 py-2 rounded-pill fw-bold">LAPORAN KELAS</span>
                            <h1 class="fw-bold mb-1">{{ $kelas->nama_kelas }}</h1>
                            <p class="mb-0 opacity-75"><i class="fa fa-user-tie me-2"></i>Wali Kelas: {{ $kelas->wali_kelas }}</p>
                        </div>
                        <div class="col-md-4 mt-4 mt-md-0 d-flex justify-content-center justify-content-md-end">
                            <div class="score-circle bg-white text-primary shadow">
                                {{ round($kelas->rata_skor, 1) ?? 0 }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0 text-dark">Rincian Per Kriteria</h5>
                <span class="text-muted small italic">Data Real-Time</span>
            </div>

            @forelse($kelas->penilaians as $nilai)
            <div class="kriteria-item shadow-sm">
                <div class="row align-items-center">
                    <div class="col-9 col-md-10">
                        <h6 class="fw-bold text-dark mb-1">{{ $nilai->kriteria->nama_kriteria }}</h6>
                        <div class="p-3 bg-light rounded-3 mt-2">
                            <small class="text-uppercase fw-bold text-muted d-block mb-1" style="font-size: 0.7rem;">Catatan Penilai:</small>
                            <p class="mb-0 text-secondary" style="font-size: 0.95rem;">
                                <i class="fa fa-quote-left me-2 opacity-25"></i>
                                {{ $nilai->deskripsi ?? 'Tidak ada catatan tambahan untuk kriteria ini.' }}
                            </p>
                        </div>
                    </div>
                    <div class="col-3 col-md-2 text-end">
                        <div class="h4 fw-bold text-primary mb-0">{{ round($nilai->skor) }}</div>
                        <small class="text-muted" style="font-size: 0.7rem;">POIN</small>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="fa fa-folder-open fa-3x text-muted mb-3 opacity-25"></i>
                <p class="text-muted">Belum ada data penilaian untuk kelas ini.</p>
            </div>
            @endforelse

            <div class="text-center mt-5 d-md-none"> 
    <a href="{{ route('kelas.index') }}" class="btn-floating-back shadow" title="Kembali">
        <i class="fa fa-arrow-left"></i>
        <span class="d-none d-sm-inline ms-1">Kembali</span>
    </a>
</div>

        </div>
    </div>
</main>

<footer class="footer mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="fw-bold text-white mb-3">SMK Negeri 1 MAJA</h5>
                <p class="small opacity-75">Sistem monitoring kebersihan digital untuk mewujudkan lingkungan sekolah yang sehat, nyaman, dan asri. Berintegritas dalam penilaian, transparan dalam data.</p>
                <div class="mt-3">
    <a href="https://www.instagram.com/smkn1maja.official/" target="_blank" class="text-white me-3">
        <i class="fab fa-instagram fa-lg"></i>
    </a>
    <a href="https://www.facebook.com/smkn1maja" target="_blank" class="text-white me-3">
        <i class="fab fa-facebook fa-lg"></i>
    </a>
    <a href="https://smkn1maja.sch.id" target="_blank" class="text-white">
        <i class="fa fa-globe fa-lg"></i>
    </a>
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
                <ul class="list-unstyled small">
                    <li class="mb-2 text-secondary">
                        <i class="fa fa-map-marker-alt me-2 text-primary"></i> 
                        Jl. Pasukan Sindangkasih No.155 Maja Selatan - Maja Kab. Majalengka
                    </li>
                    <li class="mb-2 text-secondary">
                        <i class="fa fa-phone me-2 text-primary"></i> 
                        0233-282480
                    </li>
                    <li class="text-secondary">
                        <i class="fa fa-envelope me-2 text-primary"></i> 
                        info@smkn1maja.sch.id
                    </li>
                </ul>
            </div>
        </div>
        
        <hr class="my-4 border-secondary opacity-25">
        
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start small opacity-50">
                &copy; 2026 Alna SMKN 1 Maja. Hak Cipta Dilindungi.
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <span class="badge bg-secondary p-2 small opacity-75">v1.2.0 - Stable Edition</span>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> 
</body>
</html>