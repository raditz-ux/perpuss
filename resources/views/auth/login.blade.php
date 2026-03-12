    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login | E-Perpus</title>
        
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #f8fafc; /* Abu-abu sangat muda agar mata tidak lelah */
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100vh;
                margin: 0;
            }

            .login-card {
                background: white;
                padding: 2.5rem;
                border-radius: 16px;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 10px 15px -3px rgba(0, 0, 0, 0.1);
                width: 100%;
                max-width: 400px;
                border: none;
            }

            .login-card h2 {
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
            }

            .form-control {
                padding: 0.75rem 1rem;
                border-radius: 10px;
                border: 1px solid #e2e8f0;
                background-color: #fcfcfd;
            }

            .form-control:focus {
                border-color: #6366f1;
                box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            }

            .btn-primary-custom {
                background-color: #6366f1;
                border: none;
                padding: 0.75rem;
                border-radius: 10px;
                font-weight: 600;
                width: 100%;
                margin-top: 1rem;
                transition: all 0.2s;
            }

            .btn-primary-custom:hover {
                background-color: #4f46e5;
                transform: translateY(-1px);
            }

            .error-msg {
                background-color: #fef2f2;
                color: #dc2626;
                padding: 0.75rem;
                border-radius: 8px;
                font-size: 0.85rem;
                border: 1px solid #fee2e2;
                margin-bottom: 1.5rem;
            }

            .register-link {
                text-align: center;
                margin-top: 1.5rem;
                font-size: 0.875rem;
            }

            .register-link a {
                color: #6366f1;
                text-decoration: none;
                font-weight: 600;
            }

            .register-link a:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>

    <div class="login-card">
        <h2>E-Perpus</h2>
        <p class="text-muted-custom">Masuk untuk mengakses perpustakaan digital</p>

        @if(session('error'))
            <div class="error-msg text-center">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="Username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="Password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary btn-primary-custom">
                Login
            </button>
        </form>

        <div class="register-link">
            <span class="text-muted">Belum punya akun?</span> 
            <a href="/register">Daftar sekarang</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>