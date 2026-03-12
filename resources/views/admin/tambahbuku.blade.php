<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku | Administrator</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }

        .navbar {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 0;
        }
        .navbar-brand { font-weight: 700; color: #4f46e5 !important; }

        .content-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            border: none;
            max-width: 600px;
            margin: 0 auto;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #475569;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .btn-save {
            background-color: #4f46e5;
            color: white;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-save:hover {
            background-color: #4338ca;
            transform: translateY(-1px);
        }

        .btn-back-dashboard {
            color: #64748b;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
            margin-bottom: 20px;
        }

        .btn-back-dashboard:hover { color: #4f46e5; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg mb-4">
    <div class="container">
        <a class="navbar-brand" href="/admin/dashboard">E-Perpus</a>
    </div>
</nav>

<div class="container mt-4">
    <a href="/admin/dashboard" class="btn-back-dashboard">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
        </svg>
        Kembali ke Dashboard
    </a>

    <div class="content-card">
        <h3 class="fw-bold mb-1">Tambah Buku Baru</h3>
        <p class="text-muted small mb-4">Lengkapi formulir di bawah untuk menambah koleksi perpustakaan.</p>

        <form action="/admin/buku/store" method="POST">
            @csrf

            <label class="form-label">Kategori Buku</label>
            <select name="KategoriID" class="form-select" required>
                <option value="" disabled selected>Pilih Kategori</option>
                @foreach($kategori as $k)
                    <option value="{{$k->KategoriID}}">{{$k->NamaKategori}}</option>
                @endforeach
            </select>

            <label class="form-label">Judul Buku</label>
            <input type="text" name="JudulBuku" class="form-control" placeholder="Contoh: Laskar Pelangi" required>

            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="Penulis" class="form-control" placeholder="Nama Penulis" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="Penerbit" class="form-control" placeholder="Nama Penerbit" required>
                </div>
            </div>

            <label class="form-label">Tahun Terbit</label>
            <input type="number" name="TahunTerbit" class="form-control" placeholder="Contoh: 2023" required>

            <button type="submit" class="btn-save mt-2">
                Simpan Data Buku
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>