<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kebersihan - {{ $kelas->nama_kelas }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: white; font-family: 'Times New Roman', serif; color: black; }
        .kop-surat { border-bottom: 4px double #000; margin-bottom: 20px; padding-bottom: 10px; }
        .table-bordered border-dark td, .table-bordered border-dark th { border: 1px solid black !important; }
        @media print {
            .no-print { display: none !important; }
            @page { size: A4; margin: 1.5cm; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="container mt-3">
        <div class="no-print text-center mb-4">
            <button onclick="window.print()" class="btn btn-primary">Cetak Laporan</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
        </div>

        <div class="kop-surat d-flex align-items-center text-center">
            <img src="{{ asset('img/logoSMKN1MAJA.png') }}" width="80" class="me-3">
            <div class="flex-grow-1">
                <h5 class="mb-0">PEMERINTAH PROVINSI JAWA BARAT</h5>
                <h5 class="mb-0">DINAS PENDIDIKAN</h5>
                <h4 class="mb-0 fw-bold">SMK NEGERI 1 MAJA</h4>
                <p class="mb-0 small">Jl. Pasukan Sindangkasih No.155 Maja Selatan, Kec. Maja, Kab. Majalengka</p>
                <p class="mb-0 small">Email: info@smkn1maja.sch.id | Website: smkn1maja.sch.id</p>
            </div>
        </div>

        <h5 class="text-center fw-bold text-decoration-underline mb-4">LAPORAN PENILAIAN KEBERSIHAN KELAS</h5>

        <div class="row mb-3">
            <div class="col-7">
                <table class="table table-sm table-borderless">
                    <tr><td width="120">Kelas</td><td>: <strong>{{ $kelas->nama_kelas }}</strong></td></tr>
                    <tr><td>Wali Kelas</td><td>: {{ $kelas->wali_kelas }}</td></tr>
                </table>
            </div>
            <div class="col-5">
                <table class="table table-sm table-borderless">
                    <tr><td width="120">Tanggal Cetak</td><td>: {{ date('d/m/Y') }}</td></tr>
                    <tr><td>Rata-rata Skor</td><td>: <strong>{{ round($kelas->rata_skor, 1) }}</strong></td></tr>
                </table>
            </div>
        </div>

        <table class="table table-bordered border-dark">
            <thead class="text-center align-middle">
                <tr>
                    <th width="40">No</th>
                    <th>Kriteria Penilaian</th>
                    <th width="80">Skor</th>
                    <th>Catatan / Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kelas->penilaians as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $p->kriteria->nama_kriteria }}</td>
                    <td class="text-center fw-bold">{{ $p->skor }}</td>
                    <td>{{ $p->deskripsi ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center">Data penilaian belum tersedia.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="row mt-5">
            <div class="col-8"></div>
            <div class="col-4 text-center">
                <p class="mb-0">Maja, {{ date('d F Y') }}</p>
                <p class="mb-5">Petugas Penilai,</p>
                <br>
                <p class="fw-bold text-decoration-underline">{{ Auth::user()->name }}</p>
            </div>
        </div>
    </div>
</body>
</html>