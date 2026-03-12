<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Pribadi | E-Perpus</title>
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

        /* Style Tombol Kembali Mandiri */
        .btn-back-custom {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 8px 16px;
            background: white;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
            margin-bottom: 1.5rem;
        }
        .btn-back-custom:hover {
            background-color: #f1f5f9;
            color: #6366f1;
            border-color: #6366f1;
            transform: translateX(-4px);
        }

        .collection-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 2rem;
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
            background-color: #eef2ff;
            color: #6366f1;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn-pinjam-sm {
            background-color: #6366f1;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: 0.2s;
            text-decoration: none;
        }
        .btn-pinjam-sm:hover {
            background-color: #4f46e5;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand" href="/peminjam/dashboard">E-Perpus</a>
    </div>
</nav>

<div class="container mt-4">
    
    <a href="/peminjam/dashboard" class="btn-back-custom shadow-sm">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Koleksi Pribadi</h3>
            <p class="text-muted small">Daftar buku yang Anda simpan untuk dibaca nanti.</p>
        </div>
    </div>

    <div class="collection-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 80px;">No</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $d->JudulBuku }}</div>
                        </td>
                        <td>
                            <span class="badge-kategori">{{ $d->NamaKategori }}</span>
                        </td>
                        <td class="text-muted small">{{ $d->Penulis }}</td>
                        <td class="text-center">
                            <a href="/peminjam/pinjam/{{ $d->BukuID }}" class="btn-pinjam-sm shadow-sm">
                                <i class="bi bi-book me-1"></i> Pinjam Sekarang
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-50">
                            <p class="text-muted">Belum ada buku di koleksi Anda.</p>
                            <a href="/peminjam/pinjam" class="btn btn-sm btn-outline-primary rounded-pill px-4">Cari Buku</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>