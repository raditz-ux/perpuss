<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Buku | E-Perpus</title>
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

        .card-custom {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            border: none;
            padding: 2rem;
        }

        .form-label { font-weight: 600; font-size: 0.85rem; color: #64748b; }

        .btn-submit {
            background-color: #6366f1;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-submit:hover { background-color: #4f46e5; transform: translateY(-2px); }

        .badge-kategori {
            font-size: 0.7rem;
            background-color: #f1f5f9;
            color: #6366f1;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 600;
        }

        .rating-star { color: #f59e0b; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand" href="/peminjam/dashboard">E-Perpus</a>
    </div>
</nav>

<div class="container">
    
    <a href="/peminjam/dashboard" class="btn-back-custom shadow-sm">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card-custom shadow-sm border">
                <h4 class="fw-bold mb-4">Tulis Ulasan</h4>
                <form action="/peminjam/ulasan/store" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">ID Buku</label>
                        <input type="text" name="BukuID" class="form-control" placeholder="Masukkan ID Buku..." required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <select name="Rating" class="form-select">
                            <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                            <option value="4">⭐⭐⭐⭐ (4)</option>
                            <option value="3">⭐⭐⭐ (3)</option>
                            <option value="2">⭐⭐ (2)</option>
                            <option value="1">⭐ (1)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Ulasan Anda</label>
                        <textarea name="Ulasan" class="form-control" rows="4" placeholder="Apa pendapatmu tentang buku ini?" required></textarea>
                    </div>

                    <button type="submit" class="btn-submit w-100 shadow-sm">Kirim Ulasan</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card-custom">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Riwayat Ulasan Saya</h4>
                    <span class="badge rounded-pill bg-light text-dark border px-3 py-2 small">
                        Total: {{ count($data) }} Ulasan
                    </span>
                </div>
                
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>Buku & Kategori</th>
                                <th>Ulasan</th>
                                <th class="text-center">Rating</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $d)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $d->JudulBuku }}</div>
                                    <span class="badge-kategori">{{ $d->NamaKategori }}</span>
                                </td>
                                <td class="small text-muted" style="max-width: 250px;">
                                    <span class="fst-italic text-secondary">"{{ $d->Ulasan }}"</span>
                                </td>
                                <td class="text-center">
                                    <span class="rating-star"><i class="bi bi-star-fill me-1"></i>{{ $d->Rating }}</span>
                                </td>
                                <td class="small text-muted">
                                    {{ \Carbon\Carbon::parse($d->created_at)->format('d/m/Y') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="bi bi-chat-left-text text-muted" style="font-size: 2rem;"></i>
                                    <p class="text-muted small mt-2">Belum ada ulasan yang dibuat.</p>
                                </td>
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