<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Administrator</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }

        /* Navbar Styling */
        .navbar {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 0;
        }
        .navbar-brand { font-weight: 700; color: #4f46e5 !important; }
        .nav-link { color: #64748b !important; font-weight: 500; margin: 0 5px; }
        .nav-link:hover { color: #4f46e5 !important; }

        /* Widget Card */
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            border: none;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .icon-shape {
            width: 48px;
            height: 48px;
            background: #eef2ff;
            color: #4f46e5;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Table Card Styling */
        .report-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            border: none;
            height: 100%; /* Memastikan tinggi kartu sama */
        }

        .table thead th {
            background-color: #f1f5f9;
            color: #475569;
            font-size: 0.70rem;
            text-transform: uppercase;
            padding: 12px;
            border: none;
        }

        .table tbody td {
            padding: 12px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.85rem;
        }

        .rating-star { color: #f59e0b; font-weight: 600; }
        .badge-count {
            background-color: #eef2ff;
            color: #4f46e5;
            font-weight: 600;
            padding: 4px 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand" href="#">E-Perpus</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="/admin/buku">Data Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/buku/tambah">Tambah Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/laporan">Laporan</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/petugas">Tambah Petugas</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/kategori">Kelola Kategori</a></li>
            </ul>
        </div>
        <a class="nav-link text-danger fw-600" href="/logout">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard Administrator</h3>
        <p class="text-muted small">Ringkasan aktivitas dan statistik perpustakaan saat ini.</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center">
                <div class="icon-shape me-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16"><path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.933-.575-2.136-.967-3.557-.967-1.494 0-2.861.408-3.943.935V2.828zM14 2.828c-.885-.37-2.154-.769-3.388-.893-1.33-.134-2.458.063-3.112.752v9.746c.933-.575 2.136-.967 3.557-.967 1.494 0 2.861.408 3.943.935V2.828z"/></svg>
                </div>
                <div>
                    <h6 class="text-muted mb-0 small">Total Buku</h6>
                    <h4 class="fw-bold mb-0">{{ $totalBuku ?? '0' }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center">
                <div class="icon-shape me-3 text-success" style="background: #ecfdf5;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16"><path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/><path d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z"/></svg>
                </div>
                <div>
                    <h6 class="text-muted mb-0 small">Total Peminjam</h6>
                    <h4 class="fw-bold mb-0">{{ $totalUser ?? '0' }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center">
                <div class="icon-shape me-3 text-warning" style="background: #fffbeb;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16"><path d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0z"/><path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v13.5a.5.5 0 0 1-.777.416L8 13.101l-5.223 2.815A.5.5 0 0 1 2 15.5V2z"/></svg>
                </div>
                <div>
                    <h6 class="text-muted mb-0 small">Peminjaman Aktif</h6>
                    <h4 class="fw-bold mb-0">{{ $totalPinjam ?? '0' }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="report-card">
                <h5 class="fw-bold mb-4">Ulasan Buku Terbaru</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>Informasi Buku</th>
                                <th>Ulasan</th>
                                <th class="text-center">Rating</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ulasan as $u)
                            <tr>
                                <td class="text-center fw-bold text-muted small">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $u->JudulBuku }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $u->KategoriBuku }}</div>
                                </td>
                                <td class="text-muted italic small">"{{ \Illuminate\Support\Str::limit($u->Ulasan, 35) }}"</td>
                                <td class="text-center">
                                    <span class="rating-star">{{ $u->Rating }}</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="#f59e0b" class="bi bi-star-fill mb-1" viewBox="0 0 16 16"><path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/></svg>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada ulasan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="report-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Statistik Kategori</h5>
                    <a href="/admin/kategori" class="btn btn-sm btn-outline-primary rounded-pill px-3" style="font-size: 0.7rem;">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama Kategori</th>
                                <th class="text-center">Stok Buku</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kategoris as $kategori)
                            <tr>
                                <td class="fw-medium text-dark">{{ $kategori->NamaKategori }}</td>
                                <td class="text-center">
                                    <span class="badge rounded-pill badge-count">
                                        {{ \App\Models\Buku::where('KategoriID', $kategori->KategoriID)->count() }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>