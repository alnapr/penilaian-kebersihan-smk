<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelas | E-MAJIK SMKN 1 MAJA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #1e40af; --bg-soft: #f8fafc; }
        body { background-color: var(--bg-soft); font-family: 'Inter', sans-serif; display: flex; flex-direction: column; min-vh-100; }
                /* Navbar & Hamburger */
        .navbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar-brand { font-weight: 800; color: var(--primary-color); }
        .main-content { flex: 1 0 auto; }
        .card-edit { border: none; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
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
        <div class="col-md-6">
            <div class="mb-4">
                <h3 class="fw-bold mb-0">Edit Data Kelas</h3>
                <p class="text-muted">Perbarui informasi nama kelas atau wali kelas.</p>
            </div>

            <div class="card card-edit">
                <div class="card-body p-4">
                    <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="form-control form-control-lg rounded-3" 
                                   value="{{ $kelas->nama_kelas }}" placeholder="Contoh: XI PPLG 1" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Wali Kelas</label>
                            <input type="text" name="wali_kelas" class="form-control form-control-lg rounded-3" 
                                   value="{{ $kelas->wali_kelas }}" placeholder="Nama Guru" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow">
                                <i class="fa fa-save me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('kelas.index') }}" class="btn btn-light rounded-pill">Batal</a>
                        </div>
                    </form>
                </div>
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

</body>
</html>