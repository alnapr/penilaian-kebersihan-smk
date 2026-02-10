<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa SMKN 1 Maja</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Input Data Siswa</h2>
    <form action="{{ route('siswa.simpan') }}" method="POST" class="row g-3 mb-4">
        @csrf
        <div class="col-md-3">
            <select name="kelas_id" class="form-select" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach($dataKelas as $k)
                    <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="text" name="nisn" class="form-control" placeholder="NISN" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="nama_siswa" class="form-control" placeholder="Nama Lengkap" required>
        </div>
        <div class="col-md-2">
            <select name="jenis_kelamin" class="form-select">
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-success">Simpan</button>
        </div>
    </form>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>NISN</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>L/P</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataSiswa as $s)
            <tr>
                <td>{{ $s->nisn }}</td>
                <td>{{ $s->nama_siswa }}</td>
                <td>{{ $s->kelas->nama_kelas }}</td>
                <td>{{ $s->jenis_kelamin }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
</body>
</html>