<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Peminjaman | E-Perpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }

        .loan-container {
            max-width: 500px;
            margin: 50px auto;
        }

        .loan-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            border: none;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 0.5rem;
        }

        .form-control[readonly] {
            background-color: #f1f5f9;
            border-color: #e2e8f0;
            color: #475569;
            font-weight: 500;
        }

        /* Badge Kategori Modern */
        .badge-kategori {
            font-size: 0.7rem;
            background-color: #e0e7ff;
            color: #6366f1;
            padding: 5px 12px;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .btn-submit {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            color: white;
            transition: all 0.3s;
            width: 100%;
            margin-top: 1rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
            color: white;
        }

        .btn-back {
            color: #64748b;
            text-decoration: none;
            font-size: 0.9rem;
            display: block;
            text-align: center;
            margin-top: 1.5rem;
        }
    </style>
</head>
<body>

<div class="container loan-container">
    <div class="loan-card shadow">
        <div class="text-center mb-4">
            <span class="badge-kategori">{{ $buku->kategori->NamaKategori ?? 'Kategori Umum' }}</span>
            <h3 class="fw-bold">Form Pinjam Buku</h3>
            <p class="text-muted small">Detail rencana peminjaman buku Anda.</p>
        </div>

        <form action="/peminjam/pinjam/store" method="POST">
            @csrf
            <input type="hidden" name="BukuID" value="{{$buku->BukuID}}">

            <div class="mb-3">
                <label class="form-label">Judul Buku</label>
                <input type="text" class="form-control form-control-lg" value="{{$buku->JudulBuku}}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori Buku</label>
                <input type="text" class="form-control" value="{{ $buku->kategori->NamaKategori ?? 'Tidak Ada Kategori' }}" readonly>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Pinjam</label>
                    <input type="date" class="form-control" value="{{date('Y-m-d')}}" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Kembali</label>
                    <input type="date" name="TanggalPengembalian" class="form-control" 
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                </div>
            </div>

            

            <button type="submit" class="btn-submit shadow-sm">
                Konfirmasi Pinjaman
            </button>
        </form>

        <a href="/peminjam/pinjam" class="btn-back">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-1" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
            </svg>
            Batal & Kembali
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>