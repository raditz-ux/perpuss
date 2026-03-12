<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Buku | E-Perpus</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #334155; }
        .navbar { background-color: #ffffff !important; border-bottom: 1px solid #e2e8f0; padding: 1rem 0; }
        .navbar-brand { font-weight: 700; color: #4f46e5 !important; }
        .nav-link { color: #64748b !important; font-weight: 500; margin: 0 5px; }
        .nav-link.active { color: #4f46e5 !important; font-weight: 600; }

        .custom-card {
            background: white; border-radius: 20px; padding: 2rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9; margin-bottom: 2rem;
        }

        .table thead th {
            background-color: #f8fafc; color: #64748b; font-size: 0.75rem;
            text-transform: uppercase; letter-spacing: 0.05em; border: none; padding: 15px;
        }

        .category-badge {
            background-color: #e0e7ff; color: #4338ca;
            padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600;
        }

        .btn-action { padding: 5px 12px; border-radius: 8px; font-size: 0.8rem; font-weight: 600; }
        
        .btn-back {
            border-radius: 12px;
            font-weight: 600;
            padding: 8px 20px;
            transition: all 0.3s;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">E-Perpus <small class="text-muted fw-normal">| Petugas</small></a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="/petugas/dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="/petugas/buku">Data Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/petugas/laporan">Laporan</a></li>
            </ul>
            <a class="btn btn-outline-danger btn-sm px-3" href="/logout">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 12px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="custom-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Koleksi Buku</h4>
            <div class="d-flex gap-2">
                <a href="/petugas/dashboard" class="btn btn-outline-secondary btn-back">
                    ← Kembali
                </a>
                <a href="/petugas/buku/tambah" class="btn btn-primary px-4 py-2" style="border-radius: 12px; background-color: #4f46e5; border:none;">
                    + Tambah Buku
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $b)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td><span class="fw-semibold text-dark">{{ $b->JudulBuku }}</span></td>
                        <td><span class="category-badge">{{ $b->NamaKategori ?? 'Uncategorized' }}</span></td>
                        <td class="text-muted small">{{ $b->Penulis }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="/petugas/buku/edit/{{ $b->BukuID }}" class="btn btn-outline-primary btn-action">Edit</a>
                                <a href="/petugas/buku/delete/{{ $b->BukuID }}" class="btn btn-outline-danger btn-action" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>