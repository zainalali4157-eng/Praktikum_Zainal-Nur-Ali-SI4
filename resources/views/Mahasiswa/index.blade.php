<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h2 class="card-title mb-0">Daftar Mahasiswa</h2>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('home') }}" class="btn btn-primary mb-4">Kembali ke Home</a>

                        <h3 class="mb-4">Kartu Mahasiswa</h3>
                        <div class="row">
@foreach ($mahasiswa as $index => $mhs)
<div class="col-md-4 mb-4">
<div class="card h-100">
<div class="card-body">
<h5 class="card-title">Mahasiswa {{ $index + 1 }}</h5>
<p class="card-text"><strong>Nama:</strong> {{ $mhs['nama'] }}</p>
<p class="card-text"><strong>NIM:</strong> {{ $mhs['nim'] }}</p>
</div>
</div>
</div>
@endforeach


                        <h3 class="mb-4">Tabel Mahasiswa</h3>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
<thead class="table-dark">
<tr>
<th>Nama</th>
<th>NIM</th>
</tr>
</thead>
<tbody>
@foreach ($mahasiswa as $mhs)
<tr>
<td>{{ $mhs['nama'] }}</td>
<td>{{ $mhs['nim'] }}</td>
</tr>
@endforeach
</tbody>
</table>

                        </div>

                        <h3 class="mb-4">Tambah Mahasiswa Baru</h3>
                        <form action="{{ route('submit') }}" method="POST" class="bg-white p-4 rounded shadow-sm">

                            @csrf
                            <div class="mb-3">
                            <label for="nama" class="form-label">Nama Mahasiswa</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                            </div>

                            <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" class="form-control" id="nim" name="nim" required>
                            </div>

                            <button type="submit" class="btn btn-success">Tambah Mahasiswa</button>
                            </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>