<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman | E-Perpus</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #1e293b; }
        
        /* Navbar Style */
        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 0;
        }

        .custom-card {
            background: white; border-radius: 20px; padding: 2.5rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;
        }

        .filter-box {
            background-color: #f8fafc;
            border-radius: 15px;
            border: 1px solid #e2e8f0;
        }

        .table thead th {
            background-color: #f8fafc; color: #64748b; font-size: 0.75rem;
            text-transform: uppercase; letter-spacing: 0.05em; border: none; padding: 15px;
        }
        .table tbody td { padding: 15px; border-bottom: 1px solid #f1f5f9; }

        .status-badge {
            padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600;
            display: inline-flex; align-items: center; gap: 5px;
        }
        .status-kembali { background-color: #dcfce7; color: #15803d; }
        .status-pinjam { background-color: #e0e7ff; color: #3730a3; }
        .status-pending { background-color: #fef9c3; color: #a16207; }
        .status-tolak { background-color: #fee2e2; color: #b91c1c; }

        .action-container { display: flex; justify-content: center; gap: 8px; }

        .btn-action {
            border: none; padding: 8px 12px; border-radius: 10px; font-size: 0.75rem;
            font-weight: 700; transition: all 0.2s ease; text-decoration: none;
            display: inline-flex; align-items: center; gap: 5px; color: white;
        }

        .btn-acc { background-color: #10b981; }
        .btn-done { background-color: #3b82f6; }
        .btn-reject { background-color: #ef4444; }
        
        .verified-text { color: #64748b; font-weight: 600; font-size: 0.8rem; }

        @media print {
            .no-print { display: none !important; }
            .custom-card { box-shadow: none; border: none; padding: 0; }
            body { background-color: white; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg no-print mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="/petugas/dashboard">
            <i class="bi bi-book-half me-2"></i>E-Perpus Petugas
        </a>
        <div class="ms-auto">
            <a href="/petugas/dashboard" class="btn btn-outline-secondary btn-sm fw-bold" style="border-radius: 8px;">
                <i class="bi bi-house-door me-1"></i> Dashboard
            </a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="no-print mb-3">
        <a href="/petugas/dashboard" class="text-decoration-none text-muted small fw-bold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu Utama
        </a>
    </div>

    <div class="custom-card">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-4">
            <div>
                <h2 class="fw-bold mb-1"><i class="bi bi-journal-check me-2"></i>Kontrol Peminjaman</h2>
                <p class="text-muted mb-0">Kelola persetujuan dan pengembalian buku.</p>
            </div>
            <button onclick="window.print()" class="btn btn-dark no-print" style="border-radius: 12px;">
                <i class="bi bi-printer me-2"></i>Cetak Laporan
            </button>
        </div>

        <div class="filter-box p-4 mb-4 no-print">
            <form action="/petugas/laporan" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="Kembali" {{ request('status') == 'Kembali' ? 'selected' : '' }}>Selesai</option>
                        <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 fw-bold">
                        <i class="bi bi-filter"></i> Filter
                    </button>
                    <a href="/petugas/laporan" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="20%">Peminjam</th>
                        <th width="20%">Judul Buku</th>
                        <th width="15%">Kategori</th>
                        <th width="15%">Tgl Pinjam</th>
                        <th class="text-center" width="10%">Status</th>
                        <th class="text-center no-print" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $d->NamaLengkap }}</td>
                        <td>{{ $d->JudulBuku }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $d->NamaKategori ?? 'Umum' }}</span></td>
                        <td class="text-muted small">
                            {{ $d->TanggalPeminjaman ? date('d/m/Y', strtotime($d->TanggalPeminjaman)) : '-' }}
                        </td>
                        <td class="text-center">
                            @if($d->StatusPeminjaman == 'Pending')
                                <span class="status-badge status-pending border border-warning">
                                    <i class="bi bi-clock-history"></i> Pending
                                </span>
                            @elseif($d->StatusPeminjaman == 'Dipinjam')
                                <span class="status-badge status-pinjam border border-primary">
                                    <i class="bi bi-book"></i> Pinjam
                                </span>
                            @elseif($d->StatusPeminjaman == 'Ditolak')
                                <span class="status-badge status-tolak border border-danger">
                                    <i class="bi bi-x-circle"></i> Tolak
                                </span>
                            @else
                                <span class="status-badge status-kembali border border-success">
                                    <i class="bi bi-check-all"></i> Selesai
                                </span>
                            @endif
                        </td>
                        <td class="text-center no-print">
                            <div class="action-container">
                                @if($d->StatusPeminjaman == 'Pending')
                                    <a href="/petugas/peminjaman/acc/{{ $d->PeminjamanID }}" 
                                       class="btn-action btn-acc" onclick="return confirm('Setujui?')">
                                        <i class="bi bi-check-lg"></i>
                                    </a>
                                    <a href="/petugas/peminjaman/reject/{{ $d->PeminjamanID }}" 
                                       class="btn-action btn-reject" onclick="return confirm('Tolak?')">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                @elseif($d->StatusPeminjaman == 'Dipinjam')
                                    <a href="/petugas/peminjaman/selesai/{{ $d->PeminjamanID }}" 
                                       class="btn-action btn-done" onclick="return confirm('Buku kembali?')">
                                        <i class="bi bi-check2-all"></i> Selesai
                                    </a>
                                @else
                                    <span class="verified-text small"><i class="bi bi-patch-check"></i> Arsip</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted italic">Data tidak ditemukan.</td>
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