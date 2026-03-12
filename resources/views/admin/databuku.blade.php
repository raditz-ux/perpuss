<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku | Administrator</title>
    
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
        .nav-link.active { color: #4f46e5 !important; }

        /* Card & Table Styling */
        .content-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            border: none;
        }

        .table thead th {
            background-color: #f1f5f9;
            color: #475569;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            border: none;
            padding: 12px;
        }

        .table td {
            padding: 16px 12px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        /* Badge Styling */
        .badge-year {
            background-color: #e0e7ff;
            color: #4338ca;
            padding: 5px 10px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge-kategori {
            background-color: #f1f5f9;
            color: #475569;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid #e2e8f0;
        }

        /* Button Styling */
        .btn-add {
            background-color: #4f46e5;
            color: white;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-add:hover { background-color: #4338ca; color: white; }

        .btn-back-dashboard {
            color: #64748b;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
            margin-bottom: 15px;
        }

        .btn-back-dashboard:hover { color: #4f46e5; }

        .btn-edit {
            background-color: #fef9c3;
            color: #854d0e;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-edit:hover { background-color: #fde047; }

        .btn-delete {
            background-color: #fee2e2;
            color: #991b1b;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-delete:hover { background-color: #fecaca; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand" href="/admin/dashboard">E-Perpus</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link active" href="/admin/buku">Data Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/buku/tambah">Tambah Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/laporan">Laporan</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/petugas">Tambah Petugas</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/kategori">Kelola Kategori</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <a href="/admin/dashboard" class="btn-back-dashboard">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
        </svg>
        Kembali ke Dashboard
    </a>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Daftar Koleksi Buku</h3>
            <p class="text-muted small">Kelola seluruh data buku yang tersedia di perpustakaan.</p>
        </div>
        <a href="/admin/buku/tambah" class="btn-add">
            + Tambah Buku Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
    @endif

    <div class="content-card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Judul Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th class="text-center">Tahun</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $buku)
                    <tr>
                        <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $buku->JudulBuku }}</div>
                        </td>
                        <td>
                            <span class="badge-kategori">
                                {{ $buku->kategori->NamaKategori ?? 'Umum' }}
                            </span>
                        </td>
                        <td>{{ $buku->Penulis }}</td>
                        <td class="text-secondary small">{{ $buku->Penerbit }}</td>
                        <td class="text-center">
                            <span class="badge-year">{{ $buku->TahunTerbit }}</span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="/admin/buku/edit/{{ $buku->BukuID }}" class="btn-edit">
                                    Edit
                                </a>
                                <a href="/admin/buku/delete/{{ $buku->BukuID }}" class="btn-delete" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                    Hapus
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