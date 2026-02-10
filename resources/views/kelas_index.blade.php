<!DOCTYPE html>
<html lang="id" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas | E-MAJIK SMKN 1 MAJA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-color: #1e40af; }
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .navbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .navbar-brand { font-weight: 800; color: var(--primary-color); }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .table thead { background-color: #f1f5f9; }
        .footer { flex-shrink: 0; background: #1e293b; color: #cbd5e1; padding: 40px 0 20px; }
        .btn-action-group { display: flex; gap: 5px; justify-content: center; }
        .rounded-pill-custom { border-radius: 50px; padding: 5px 12px; font-size: 0.85rem; }
        @media (max-width: 576px) {
            .btn-tambah-mobile { border-radius: 50px !important; }
            .table td, .table th { font-size: 13px; }
        }
    </style>
</head>
<body class="d-flex flex-column h-100">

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

<main class="flex-shrink-0 container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">Data Kelas</h3>
            <p class="text-muted mb-0">Status penilaian kebersihan seluruh kelas.</p>
        </div>
        
        @if(Auth::user()->role == 'admin')
        <button class="btn btn-primary btn-tambah-mobile shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fa fa-plus me-1"></i> <span class="d-none d-sm-inline">Tambah Kelas</span><span class="d-inline d-sm-none">Tambah</span>
        </button>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 60px;">No</th>
                            <th>Nama Kelas</th>
                            <th class="d-none d-md-table-cell">Wali Kelas</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($kelas as $item)
                        @php $lastPenilaian = $item->penilaians->first(); @endphp
                        <tr>
                            <td class="ps-4">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-bold">{{ $item->nama_kelas }}</div>
                                <div class="d-md-none text-muted" style="font-size: 11px;">{{ $item->wali_kelas }}</div>
                            </td>
                            <td class="d-none d-md-table-cell">{{ $item->wali_kelas }}</td>
                            <td class="text-center">
                                @if($lastPenilaian)
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                        <i class="fa fa-check-circle me-1"></i> 
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2">
                                        <i class="fa fa-exclamation-triangle me-1"></i> 
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-action-group">
                                    <a href="{{ route('kelas.info', $item->id) }}" class="btn btn-info btn-sm text-white rounded-pill-custom">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                    @if(Auth::user()->role == 'admin')
                                        <button class="btn btn-warning btn-sm text-white rounded-pill-custom" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEdit"
                                                data-id="{{ $item->id }}"
                                                data-nama="{{ $item->nama_kelas }}"
                                                data-wali="{{ $item->wali_kelas }}">
                                            <i class="fa fa-pencil-alt"></i>
                                        </button>
                                        
                                        <form action="{{ route('kelas.hapus', $item->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm rounded-pill-custom" onclick="return confirm('Hapus kelas ini?')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

{{-- MODAL TAMBAH & EDIT --}}
@if(Auth::user()->role == 'admin')
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 15px;">
                <div class="modal-header border-0">
                    <h5 class="fw-bold">Tambah Kelas Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('kelas.simpan') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="form-control rounded-3" placeholder="Contoh: XII TKJ 1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Wali Kelas</label>
                            <input type="text" name="wali_kelas" class="form-control rounded-3" placeholder="Nama Guru" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Kelas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius: 15px;">
                <div class="modal-header border-0">
                    <h5 class="fw-bold">Edit Data Kelas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formEditKelas" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Kelas</label>
                            <input type="text" name="nama_kelas" id="edit_nama_kelas" class="form-control rounded-3" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Wali Kelas</label>
                            <input type="text" name="wali_kelas" id="edit_wali_kelas" class="form-control rounded-3" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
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
<script>
    const modalEdit = document.getElementById('modalEdit');
    if (modalEdit) {
        modalEdit.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');
            const wali = button.getAttribute('data-wali');

            const form = document.getElementById('formEditKelas');
            const inputNama = document.getElementById('edit_nama_kelas');
            const inputWali = document.getElementById('edit_wali_kelas');

            form.action = `/data-kelas/update/${id}`; 
            inputNama.value = nama;
            inputWali.value = wali;
        });
    }
</script>
</body>
</html>