<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SMKN 1 MAJA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #1e40af; --secondary-color: #10b981; --danger-color: #ef4444; }
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .navbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar-brand { font-weight: 800; color: var(--primary-color); }
        .stat-card { border: none; border-radius: 12px; transition: 0.3s; background: white; }
        .stat-card:hover { transform: translateY(-3px); }
        .rank-card { border-radius: 15px; border: none; overflow: hidden; height: 100%; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .rank-header-top { background: linear-gradient(45deg, #1e40af, #3b82f6); color: white; padding: 15px; }
        .rank-header-bottom { background: linear-gradient(45deg, #dc2626, #f87171); color: white; padding: 15px; }
        .footer { flex-shrink: 0; background: #1e293b; color: #cbd5e1; padding: 40px 0 20px; }
        
        @media (max-width: 768px) {
            .stat-title { font-size: 0.8rem; }
            .stat-value { font-size: 1.2rem; }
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
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link fw-semibold active" href="{{ route('dashboard') }}">Beranda</a></li>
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

<div class="container my-4">
    <div class="row mb-4 align-items-center">
        <div class="col-7">
            <h3 class="fw-bold mb-0">SMKN 1 MAJA</h3>
            <p class="text-muted mb-0">
                Hai, Selamat Datang <strong>{{ Auth::user()->name }}</strong>! 
                <span class="badge bg-primary-subtle text-primary text-uppercase" style="font-size: 0.7rem;">
                    {{ Auth::user()->roles->pluck('name')->first() ?? 'User' }}
                </span>
            </p>
        </div>
        <div class="col-5 text-end">
            <div class="badge bg-white text-dark shadow-sm p-2 rounded-3 border">
                {{ date('d M Y') }}
            </div>
        </div>
    </div>

    <div class="row mt-4 g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white h-100">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-0"><i class="fa fa-edit me-2"></i>Input Nilai</h6>
                        <small class="opacity-75" style="font-size: 0.7rem;">Update kebersihan hari ini</small>
                    </div>
                    <a href="{{ route('penilaian.index') }}" class="btn btn-light btn-sm rounded-pill fw-bold px-3">
                        Mulai
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white h-100 border">
                <div class="card-body p-3 d-flex align-items-center">
                    <form action="{{ route('penilaian.cetak') }}" method="GET" target="_blank" class="d-flex w-100 align-items-center gap-2">
                        <div class="flex-grow-1">
                            <select name="kelas_id" class="form-select form-select-sm border-primary rounded-pill" required>
                                <option value="">Pilih Kelas Cetak...</option>
                                @foreach($kelas as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                            <i class="fa fa-print me-1"></i> Cetak
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 shadow-sm border-start border-primary border-4 text-center text-md-start">
                <small class="text-muted">Total Kelas</small>
                <div class="fw-bold fs-4 text-primary">{{ $jumlahKelas }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 shadow-sm border-start border-success border-4 text-center text-md-start">
                <small class="text-muted">Rata-rata</small>
                <div class="fw-bold fs-4 text-success">{{ $rataRataNilai }}</div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="card stat-card p-3 shadow-sm border-start border-warning border-4">
                <small class="text-muted">Terbersih 🏆</small>
                <div class="fw-bold text-dark text-truncate small">{{ $nilaiTertinggi }}</div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="card stat-card p-3 shadow-sm border-start border-danger border-4">
                <small class="text-muted">Terendah ⚠️</small>
                <div class="fw-bold text-dark text-truncate small">{{ $nilaiTerendah }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card rank-card shadow-sm">
                <div class="rank-header-top">
                    <h6 class="mb-0 fw-bold"><i class="fa fa-medal me-2"></i>3 KELAS TERBERSIH</h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($top3 as $index => $row)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div>
                                <span class="badge bg-primary-subtle text-primary me-2">#{{ $index + 1 }}</span>
                                <span class="fw-bold text-dark">{{ $row->nama_kelas }}</span>
                                <div class="text-muted small" style="font-size: 0.7rem;">{{ $row->wali_kelas }}</div>
                            </div>
                            <span class="badge bg-success rounded-pill">{{ round($row->rata_skor, 1) }}</span>
                        </li>
                        @empty
                        <li class="p-4 text-center text-muted">Belum ada data</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card rank-card shadow-sm">
                <div class="rank-header-bottom">
                    <h6 class="mb-0 fw-bold"><i class="fa fa-broom me-2"></i>3 KELAS TERENDAH</h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($bottom3 as $index => $row)
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div>
                                <span class="badge bg-danger-subtle text-danger me-2">#{{ $loop->iteration }}</span>
                                <span class="fw-bold text-dark">{{ $row->nama_kelas }}</span>
                                <div class="text-muted small" style="font-size: 0.7rem;">{{ $row->wali_kelas }}</div>
                            </div>
                            <span class="badge bg-danger rounded-pill">{{ round($row->rata_skor, 1) }}</span>
                        </li>
                        @empty
                        <li class="p-4 text-center text-muted">Belum ada data</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="fw-bold text-white mb-3">SMK Negeri 1 MAJA</h5>
                <p class="small opacity-75">Sistem monitoring kebersihan digital untuk mewujudkan lingkungan sekolah yang sehat. Berintegritas dalam penilaian, transparan dalam data.</p>
                <div class="mt-3">
                    <a href="https://www.instagram.com/smkn1maja.official/" target="_blank" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="https://www.facebook.com/smkn1maja" target="_blank" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="https://smkn1maja.sch.id" target="_blank" class="text-white"><i class="fa fa-globe fa-lg"></i></a>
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
                <p class="small text-secondary mb-1"><i class="fa fa-map-marker-alt me-2 text-primary"></i> Jl. Pasukan Sindangkasih No.155 Maja Selatan</p>
                <p class="small text-secondary mb-1"><i class="fa fa-phone me-2 text-primary"></i> 0233-282480</p>
                <p class="small text-secondary"><i class="fa fa-envelope me-2 text-primary"></i> info@smkn1maja.sch.id</p>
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