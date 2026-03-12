<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Petugas | Administrator</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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
        .navbar-brand { font-weight: 700; color: #4f46e5 !important; }

        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
            padding: 2.5rem;
            max-width: 600px;
            margin: 50px auto;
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
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .btn-update {
            background-color: #4f46e5;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-update:hover {
            background-color: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
        }

        .btn-cancel {
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: #64748b;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .section-title {
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container text-center">
        <a class="navbar-brand mx-auto" href="/admin/dashboard">E-Perpus</a>
    </div>
</nav>

<div class="container">
    <div class="form-card">
        <div class="section-title">
            <h4 class="fw-bold mb-1">Edit Data Petugas</h4>
            <p class="text-muted small">Perbarui informasi akun akses staf perpustakaan.</p>
        </div>

        <form action="/admin/petugas/update/{{ $user->UserID }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="Username" class="form-control" value="{{ $user->Username }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="Email" class="form-control" value="{{ $user->Email }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password" name="Password" class="form-control" placeholder="Biarkan kosong jika tidak ingin diubah">
                <div class="form-text" style="font-size: 0.75rem;">Abaikan kolom ini jika tidak ingin mengganti password petugas.</div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="NamaLengkap" class="form-control" value="{{ $user->NamaLengkap }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Alamat</label>
                <textarea name="Alamat" class="form-control" rows="3">{{ $user->Alamat }}</textarea>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn-update">Simpan Perubahan</button>
                <a href="/admin/petugas" class="btn-cancel">Batal</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>