<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjam | E-Perpus</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }

        /* Navbar Styling - Soft Indigo */
        .navbar {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 0;
        }
        .navbar-brand { font-weight: 700; color: #6366f1 !important; }
        .nav-link { color: #64748b !important; font-weight: 500; margin: 0 5px; transition: 0.3s; }
        .nav-link:hover { color: #6366f1 !important; }
        .btn-logout { color: #ef4444 !important; font-weight: 600; }

        /* Welcome Section */
        .welcome-banner {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border-radius: 20px;
            padding: 2.5rem;
            color: white;
            margin-bottom: 2.5rem;
        }

        /* Review Card Style */
        .review-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .review-card:hover { transform: translateY(-5px); }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #e0e7ff;
            color: #6366f1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .rating-star { color: #f59e0b; font-size: 0.9rem; }
        .book-title { color: #6366f1; font-weight: 600; text-decoration: none; transition: 0.2s; }
        .book-title:hover { color: #4338ca; }

        /* Badge Kategori */
        .badge-kategori {
            font-size: 0.65rem;
            background-color: #f1f5f9;
            color: #6366f1;
            padding: 3px 10px;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
            margin-top: 5px;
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
                <li class="nav-item"><a class="nav-link" href="/peminjam/pinjam">Pinjam Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/peminjam/riwayat">Riwayat</a></li>
                <li class="nav-item"><a class="nav-link" href="/peminjam/koleksi">Koleksi</a></li>
                <li class="nav-item"><a class="nav-link" href="/peminjam/ulasan">Ulasan Saya</a></li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link btn-logout" href="/logout">Keluar</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="welcome-banner shadow-sm">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="fw-bold mb-2">Selamat datang di Perpustakaan Digital!</h2>
                <p class="mb-0 opacity-90">Temukan buku favoritmu dan mulailah petualangan membaca hari ini.</p>
            </div>
            <div class="col-md-4 text-end d-none d-md-block">
                <img src="https://cdn-icons-png.flaticon.com/512/3330/3330314.png" alt="Read" width="100">
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Apa kata pembaca lain?</h4>
        <a href="/peminjam/pinjam" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua Buku</a>
    </div>

    <div class="row g-4 mb-5">
        @forelse($ulasan ?? [] as $u)
        <div class="col-md-4">
            <div class="review-card p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="user-avatar me-3">
                        {{ substr($u->NamaLengkap, 0, 1) }}
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold small">{{ $u->NamaLengkap }}</h6>
                        <div class="rating-star">
                            @for($i=1; $i<=$u->Rating; $i++)
                                ★
                            @endfor
                            <span class="text-muted small">({{ $u->Rating }}/5)</span>
                        </div>
                    </div>
                </div>

                <p class="small text-muted mb-3 flex-grow-1" style="font-style: italic;">
                    "{{ Str::limit($u->Ulasan, 100) }}"
                </p>

                <div class="pt-3 border-top">
                    <span class="text-xs text-muted d-block mb-1 small">Mengulas buku:</span>
                    <a href="#" class="book-title small d-block mb-1">{{ $u->JudulBuku }}</a>
                    <span class="badge-kategori">{{ $u->NamaKategori }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">Belum ada ulasan untuk ditampilkan.</p>
        </div>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>