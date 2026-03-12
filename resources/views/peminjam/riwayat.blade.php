<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Saya | E-Perpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #334155; }
        .navbar { background-color: #ffffff !important; border-bottom: 1px solid #e2e8f0; padding: 1rem 0; }
        .navbar-brand { font-weight: 700; color: #6366f1 !important; }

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

        .history-card {
            background: white; border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); padding: 2rem; border: none;
        }

        .table thead th {
            background-color: #f1f5f9; color: #475569; font-size: 0.75rem;
            text-transform: uppercase; letter-spacing: 0.05em; padding: 15px; border: none;
        }

        .badge-status {
            padding: 6px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 600;
        }
        .status-pending { background-color: #fef3c7; color: #92400e; } /* Menunggu ACC */
        .status-dipinjam { background-color: #e0e7ff; color: #3730a3; } /* Sedang Membawa Buku */
        .status-kembali { background-color: #dcfce7; color: #166534; }  /* Sudah Dikembalikan */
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

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Riwayat Peminjaman Saya</h3>
        <p class="text-muted small">Pantau status buku yang Anda pinjam di sini.</p>
    </div>

    <div class="history-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="40%">Judul Buku</th>
                        <th width="20%">Tanggal Pinjam</th>
                        <th width="20%">Batas Kembali</th>
                        <th class="text-center" width="15%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $p)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $p->JudulBuku }}</div>
                            <div class="text-muted style" style="font-size: 0.7rem;">ID Transaksi: #{{ $p->PeminjamanID }}</div>
                        </td>
                        <td class="small">
                            {{ $p->TanggalPeminjaman ? \Carbon\Carbon::parse($p->TanggalPeminjaman)->format('d M Y') : 'Menunggu ACC' }}
                        </td>
                        <td class="small">
                            {{ $p->TanggalPengembalian ? \Carbon\Carbon::parse($p->TanggalPengembalian)->format('d M Y') : '-' }}
                        </td>
                        <td class="text-center">
                            @if($p->StatusPeminjaman == 'Pending')
                                <span class="badge-status status-pending"><i class="bi bi-clock me-1"></i> Menunggu ACC</span>
                            @elseif($p->StatusPeminjaman == 'Dipinjam')
                                <span class="badge-status status-dipinjam"><i class="bi bi-book me-1"></i> Sedang Dipinjam</span>
                            @else
                                <span class="badge-status status-kembali"><i class="bi bi-check-circle me-1"></i> Sudah Kembali</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Anda belum pernah meminjam buku.</td>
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