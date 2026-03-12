<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Buku | E-Perpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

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
        .navbar-brand { font-weight: 700; color: #6366f1 !important; }

        .btn-back-nav {
            color: #94a3b8;
            transition: 0.2s;
            font-size: 1.5rem;
            margin-right: 1rem;
        }
        .btn-back-nav:hover { color: #6366f1; }

        .page-header { margin-bottom: 2rem; }

        .breadcrumb { font-size: 0.85rem; }
        .breadcrumb-item a { color: #6366f1; text-decoration: none; }

        .table-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            border: none;
        }

        .table thead th {
            background-color: #f1f5f9;
            color: #475569;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 15px;
            border: none;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .badge-kategori {
            font-size: 0.7rem;
            background-color: #e0e7ff;
            color: #6366f1;
            padding: 4px 12px;
            border-radius: 50px;
            font-weight: 600;
        }

        .rating-stars {
            color: #f59e0b;
            font-size: 0.85rem;
        }

        .btn-action {
            padding: 6px 14px;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 8px;
            transition: 0.2s;
        }
        
        .btn-pinjam {
            background-color: #6366f1;
            color: white;
            border: none;
        }
        .btn-pinjam:hover { background-color: #4f46e5; color: white; transform: translateY(-1px); }

        .btn-koleksi {
            background-color: #ffffff;
            color: #6366f1;
            border: 1px solid #6366f1;
        }
        .btn-koleksi:hover { background-color: #f5f3ff; transform: translateY(-1px); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-4">
    <div class="container">
        <div class="d-flex align-items-center">
            <a href="/peminjam/dashboard" class="btn-back-nav">
                <i class="bi bi-arrow-left-circle-fill"></i>
            </a>
            <a class="navbar-brand" href="/peminjam/dashboard">E-Perpus</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/peminjam/dashboard">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pinjam Buku Baru</li>
        </ol>
    </nav>

    <div class="page-header d-flex justify-content-between align-items-end">
        <div>
            <h3 class="fw-bold mb-1">Pinjam Buku Baru</h3>
            <p class="text-muted mb-0">Pilih buku yang ingin Anda baca hari ini.</p>
        </div>
        <a href="/peminjam/dashboard" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-house-door me-1"></i> Dashboard
        </a>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th> 
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th class="text-center">Tahun</th>
                        <th>Rating</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($buku as $b)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $b->JudulBuku }}</div>
                        </td>
                        <td>
                            <span class="badge-kategori">{{ $b->kategori->NamaKategori ?? 'Umum' }}</span>
                        </td>
                        <td class="small">{{ $b->Penulis }}</td>
                        <td class="small text-muted">{{ $b->Penerbit }}</td>
                        <td class="text-center small">{{ $b->TahunTerbit }}</td>
                        <td>
                            <div class="rating-stars">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star"></i>
                                <span class="text-muted small ms-1">(4.0)</span>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="d-flex gap-2 justify-content-center">
                                <a href="/peminjam/pinjam/{{ $b->BukuID }}" class="btn btn-action btn-pinjam shadow-sm">
                                    Pinjam
                                </a>
                                <a href="/peminjam/koleksi/{{ $b->BukuID }}" class="btn btn-action btn-koleksi shadow-sm">
                                    <i class="bi bi-plus-lg"></i> Koleksi
                                </a>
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