<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - SiJAGA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Pacifico&display=swap" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            margin: 0;
            background: linear-gradient(to bottom right, #d9decb, #003399, #021859);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Montserrat', sans-serif;
            color: #fff;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 10px;
            max-width: 400px;
            width: 150%;
            color: #333;
        }

        .login-title {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-title h1 {
            font-family: 'Pacifico', cursive;
            font-size: 2.5rem;
            margin-bottom: 15px;
            margin-top: -35px;
        }

        .login-title h2 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 2rem;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .login-title p {
            font-size: 0.95rem;
            color: #fff;
            margin-bottom: -30px;
        }

        .btn-dark {
            background-color: #333;
            border: none;
        }

        a {
            color: #003399;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="d-flex flex-column align-items-center justify-content-center w-100 h-100">
        <div class="login-title text-center">
            <h1>Welcome</h1>
            <h2>SiJAGA</h2>
            <p>Sistem Informasi Jadwal & Kegiatan</p>
        </div>

        <div class="login-container shadow mt-4">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-dark w-100">Sign In</button>

                <div class="text-center mt-2">
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                </div>

                <div class="text-center mt-3">
                    <small>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></small>
                </div>
            </form>
        </div>
    </div>
</body>
</html>