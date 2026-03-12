<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku | E-Perpus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <h4 class="fw-bold mb-4">Edit Data Buku</h4>
                <form action="/petugas/buku/update/{{ $buku->BukuID }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Buku</label>
                        <input type="text" name="JudulBuku" class="form-control" value="{{ $buku->JudulBuku }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="KategoriID" class="form-select" required>
                            @foreach($kategori as $k)
                                <option value="{{ $k->KategoriID }}" {{ $buku->KategoriID == $k->KategoriID ? 'selected' : '' }}>
                                    {{ $k->NamaKategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Penulis</label>
                        <input type="text" name="Penulis" class="form-control" value="{{ $buku->Penulis }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Penerbit</label>
                        <input type="text" name="Penerbit" class="form-control" value="{{ $buku->Penerbit }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tahun Terbit</label>
                        <input type="number" name="TahunTerbit" class="form-control" value="{{ $buku->TahunTerbit }}" required>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="/petugas/buku" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary" style="background-color: #4f46e5; border:none;">Update Buku</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>