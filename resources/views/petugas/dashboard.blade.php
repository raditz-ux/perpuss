<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas | E-Perpus</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #334155; }
        .navbar { background-color: #ffffff !important; border-bottom: 1px solid #e2e8f0; padding: 1rem 0; }
        .navbar-brand { font-weight: 700; color: #4f46e5 !important; }
        .nav-link { color: #64748b !important; font-weight: 500; margin: 0 5px; }
        .nav-link.active { color: #4f46e5 !important; font-weight: 600; }
        .custom-card { background: white; border-radius: 20px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); border: 1px solid #f1f5f9; padding: 2rem; margin-bottom: 2rem; }
        .section-title { position: relative; padding-bottom: 10px; margin-bottom: 25px; border-bottom: 2px solid #f1f5f9; }
        .table thead th { background-color: #f8fafc; color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; border: none; padding: 15px; }
        .rating-badge { background-color: #fffbeb; color: #92400e; padding: 4px 10px; border-radius: 8px; font-weight: 600; font-size: 0.85rem; }
        .category-badge { background-color: #e0e7ff; color: #4338ca; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand" href="/petugas/dashboard">E-Perpus <small class="fw-normal text-muted ms-1">| Petugas</small></a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link active" href="/petugas/dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="/petugas/buku">Data Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/petugas/laporan">Laporan</a></li>
            </ul>
            <a class="btn btn-outline-danger btn-sm fw-bold px-3" href="/logout">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="mb-4">
        <h3 class="fw-bold text-dark mb-1">Panel Petugas</h3>
        <p class="text-muted">Selamat datang kembali! Berikut ringkasan aktivitas perpustakaan.</p>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="custom-card">
                <div class="section-title d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Buku Baru Ditambahkan</h5>
                    <a href="/petugas/buku" class="btn btn-primary btn-sm px-3" style="border-radius: 8px; background-color: #4f46e5; border:none;">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Judul Buku</th>
                                <th>Kategori</th>
                                <th>Penulis</th>
                                <th>Penerbit</th>
                                <th class="text-center">Tahun</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($buku_terbaru as $bt)
                            <tr>
                                <td><span class="fw-semibold text-dark">{{ $bt->JudulBuku }}</span></td>
                                <td><span class="category-badge">{{ $bt->NamaKategori ?? 'Umum' }}</span></td>
                                <td class="text-muted small">{{ $bt->Penulis }}</td>
                                <td class="text-muted small">{{ $bt->Penerbit }}</td>
                                <td class="text-center small">{{ $bt->TahunTerbit }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada buku yang ditambahkan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="custom-card">
                <div class="section-title">
                    <h5 class="fw-bold mb-0">Ulasan & Rating Buku</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">No</th>
                                <th width="20%">Peminjam</th>
                                <th width="25%">Buku & Kategori</th>
                                <th width="35%">Ulasan</th>
                                <th class="text-center" width="15%">Rating</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ulasan as $u)
                            <tr>
                                <td class="text-center fw-bold text-muted small">{{ $loop->iteration }}</td>
                                <td><span class="fw-semibold text-dark">{{ $u->NamaLengkap }}</span></td>
                                <td>
                                    <span class="d-block fw-medium text-dark mb-1">{{ $u->JudulBuku }}</span>
                                    <span class="category-badge">{{ $u->NamaKategori }}</span>
                                </td>
                                <td class="text-muted small"><i>"{{ $u->Ulasan }}"</i></td>
                                <td class="text-center">
                                    <span class="rating-badge">
                                        {{ $u->Rating }} 
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" class="bi bi-star-fill mb-1 ms-1" viewBox="0 0 16 16">
                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                                        </svg>
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Bel_um ada ulasan buku.</td>
                            </tr>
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