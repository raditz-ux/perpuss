<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | E-Perpus</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 40px 0; /* Memberi ruang agar tidak mentok saat layar kecil */
        }

        .register-card {
            background: white;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px; /* Sedikit lebih lebar dari login untuk menampung form yang lebih banyak */
            border: none;
        }

        .register-card h2 {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .text-muted-custom {
            color: #64748b;
            font-size: 0.9rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-label {
            font-weight: 500;
            color: #475569;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background-color: #fcfcfd;
            font-size: 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            background-color: #fff;
        }

        textarea.form-control {
            resize: none;
            height: 100px;
        }

        .btn-primary-custom {
            background-color: #6366f1;
            border: none;
            padding: 0.75rem;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            margin-top: 1.5rem;
            transition: all 0.2s;
        }

        .btn-primary-custom:hover {
            background-color: #4f46e5;
            transform: translateY(-1px);
        }

        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.875rem;
        }

        .login-link a {
            color: #6366f1;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-card">
    <h2>Daftar Akun</h2>
    <p class="text-muted-custom">Lengkapi data diri untuk bergabung dengan E-Perpus</p>

    <form method="POST" action="/register">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="Username" class="form-control" placeholder="user123" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="Email" class="form-control" placeholder="nama@email.com" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="Password" class="form-control" placeholder="••••••••" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="NamaLengkap" class="form-control" placeholder="Masukkan nama sesuai identitas" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Role Akses</label>
            <select name="role" class="form-select" required>
                <option value="" disabled selected>Pilih Role</option>
                <option value="administrator">Administrator</option>
                <option value="peminjam">Peminjam</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="Alamat" class="form-control" placeholder="Alamat lengkap tempat tinggal..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-primary-custom">
            Buat Akun Sekarang
        </button>
    </form>

    <div class="login-link">
        <span class="text-muted">Sudah punya akun?</span> 
        <a href="/login">Masuk di sini</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>