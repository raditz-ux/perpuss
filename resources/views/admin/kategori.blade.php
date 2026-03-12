<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | Administrator</title>
    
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

        /* Card Styling */
        .custom-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .custom-card-form {
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1.5px solid #e2e8f0;
            background-color: #fcfdfe;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        /* Button Styling */
        .btn-primary {
            background-color: #4f46e5;
            border: none;
            border-radius: 10px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover { background-color: #4338ca; transform: translateY(-1px); }

        .btn-back {
            background-color: #ffffff;
            color: #64748b;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        .btn-back:hover {
            background-color: #f1f5f9;
            color: #4f46e5;
        }

        .btn-sm-action {
            border-radius: 8px;
            font-size: 0.8rem;
            padding: 5px 12px;
            font-weight: 600;
        }

        /* Table Styling */
        .table thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: none;
            padding: 15px;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .section-title {
            position: relative;
            padding-bottom: 10px;
            margin-bottom: 25px;
            border-bottom: 2px solid #f1f5f9;
        }

        /* Modal Styling */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .modal-header { border-bottom: 1px solid #f1f5f9; padding: 1.5rem; }
        .modal-body { padding: 2rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top mb-4">
    <div class="container">
        <a class="navbar-brand" href="/admin/dashboard">E-Perpus</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="/admin/dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/buku">Data Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/buku/tambah">Tambah Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/laporan">Laporan</a></li>
                <li class="nav-item"><a class="nav-link" href="/admin/petugas">Tambah Petugas</a></li>
                <li class="nav-item"><a class="nav-link active" href="/admin/kategori">Kelola Kategori</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <a href="/admin/dashboard" class="btn-back">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
        </svg>
        Kembali ke Dashboard
    </a>

    <div class="row">
        <div class="col-lg-4 col-md-12">
            <div class="custom-card">
                <div class="section-title">
                    <h5 class="fw-bold mb-0">Tambah Kategori Baru</h5>
                </div>

                @if(session('success'))
                <div class="alert alert-success py-2 small border-0 mb-3" role="alert" style="background-color:#dcfce7; color:#166534; border-radius:10px;">
                    {{ session('success') }}
                </div>
                @endif

                <form action="/admin/kategori/store" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="NamaKategori" class="form-control" placeholder="Contoh: Fiksi, Sains..." required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-8 col-md-12">
            <div class="custom-card">
                <div class="section-title">
                    <h5 class="fw-bold mb-0">Daftar Kategori Buku</h5>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="10%" class="text-center">No</th>
                                <th>Nama Kategori</th>
                                <th width="30%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $k)
                            <tr>
                                <td class="text-center fw-bold text-muted small">{{ $loop->iteration }}</td>
                                <td class="fw-semibold text-dark">{{ $k->NamaKategori }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-primary btn-sm-action" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal{{$k->KategoriID}}">
                                            Edit
                                        </button>

                                        <a href="/admin/kategori/delete/{{ $k->KategoriID }}" 
                                           class="btn btn-sm btn-danger btn-sm-action" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                             Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="editModal{{$k->KategoriID}}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Edit Kategori</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="/admin/kategori/update/{{ $k->KategoriID }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Nama Kategori</label>
                                                    <input type="text" name="NamaKategori" class="form-control" value="{{ $k->NamaKategori }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 d-grid">
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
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