<!DOCTYPE html>
<html lang="id" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kriteria | E-MAJIK SMKN 1 MAJA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #1e40af; --bg-soft: #f8fafc; }
        body { background-color: var(--bg-soft); font-family: 'Inter', sans-serif; }
        
        .navbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar-brand { font-weight: 800; color: var(--primary-color) !important; }
        
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); background: white; }
        .kriteria-icon { width: 40px; height: 40px; background: #eff6ff; color: var(--primary-color); display: flex; align-items: center; justify-content: center; border-radius: 10px; }
        
        /* Samakan style tombol aksi dengan data-kelas */
        .btn-action-group { display: flex; gap: 5px; justify-content: flex-end; }
        .rounded-pill-custom { border-radius: 50px; padding: 5px 12px; font-size: 0.85rem; }
        
        .footer { background: #1e293b; color: #cbd5e1; padding: 40px 0 20px; }
    </style>
</head>
<body class="d-flex flex-column h-100">

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
            <img src="{{ asset('img/logoSMKN1MAJA.png') }}" alt="Logo" width="40" class="me-2">
            <span>SMK Negeri 1 Maja</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('dashboard') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('kelas.index') }}">Data Kelas</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold active" href="{{ route('kriteria.index') }}">Kriteria</a></li>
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

<main class="flex-shrink-0 container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
            </div>
            @endif

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0">Kriteria Penilaian</h3>
                    <p class="text-muted">Daftar aspek yang dinilai dalam kebersihan kelas.</p>
                </div>
            </div>

            @if(Auth::user()->role == 'admin')
            <div class="card card-custom mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 text-dark">Tambah Kriteria Baru</h6>
                    <form action="{{ route('kriteria.simpan') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-9">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="fa fa-tasks text-muted"></i></span>
                                <input type="text" name="nama_kriteria" class="form-control form-control-lg border-light bg-light" 
                                       placeholder="Contoh: Kebersihan Lantai" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 shadow-sm fw-bold">
                                <i class="fa fa-plus me-2"></i>Tambah
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            <div class="card card-custom">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="text-muted small text-uppercase">
                                <tr>
                                    <th class="ps-4 py-3" width="100px">No</th>
                                    <th>Nama Kriteria</th>
                                    @if(Auth::user()->role == 'admin')
                                    <th class="text-center" style="width: 150px;">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kriteria as $item)
                                <tr>
                                    <td class="ps-4 fw-bold text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="kriteria-icon me-3">
                                                <i class="fa fa-clipboard-check"></i>
                                            </div>
                                            <span class="fw-bold text-dark">{{ $item->nama_kriteria }}</span>
                                        </div>
                                    </td>
                                    @if(Auth::user()->role == 'admin')
                                    <td class="text-center">
                                        <div class="btn-action-group pe-4">
                                            <button class="btn btn-warning btn-sm text-white rounded-pill-custom"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEditKriteria"
                                                data-id="{{ $item->id }}"
                                                data-nama="{{ $item->nama_kriteria }}">
                                                <i class="fa fa-pencil-alt"></i>
                                            </button>

                                            <form action="{{ route('kriteria.hapus', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm rounded-pill-custom" 
                                                        onclick="return confirm('Menghapus kriteria akan menghapus semua riwayat nilai terkait kriteria ini. Lanjutkan?')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    @endif
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">Belum ada data kriteria.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

{{-- MODAL EDIT KRITERIA --}}
@if(Auth::user()->role == 'admin')
<div class="modal fade" id="modalEditKriteria" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="border-radius: 15px;">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Edit Kriteria</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditKriteria" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Kriteria</label>
                        <input type="text" name="nama_kriteria" id="edit_nama_kriteria" class="form-control rounded-3" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<footer class="footer mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="fw-bold text-white mb-3">SMK Negeri 1 MAJA</h5>
                <p class="small opacity-75">Sistem monitoring kebersihan digital untuk mewujudkan lingkungan sekolah yang sehat, nyaman, dan asri.</p>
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
                    <li class="mb-2 text-secondary"><i class="fa fa-map-marker-alt me-2 text-primary"></i> Jl. Pasukan Sindangkasih No.155</li>
                </ul>
            </div>
        </div>
        <hr class="my-4 border-secondary opacity-25">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start small opacity-50">
                &copy; 2026 Alna SMKN 1 Maja. v1.2.0
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const modalEditKriteria = document.getElementById('modalEditKriteria');
    if (modalEditKriteria) {
        modalEditKriteria.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');

            const form = document.getElementById('formEditKriteria');
            const inputNama = document.getElementById('edit_nama_kriteria');

            // Pastikan URL action-nya benar sesuai route kamu
            form.action = `/kriteria/update/${id}`; 
            inputNama.value = nama;
        });
    }
</script>
</body>
</html>