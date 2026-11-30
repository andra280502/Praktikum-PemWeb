<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="{{ asset('assets/icon.png') }}" />
    <title>Daftar | Catshop</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap"
        rel="stylesheet" />
    <style>
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #f5f6fa;
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }
        .auth-card h2 {
            margin: 0 0 8px;
            color: #2c3e50;
            text-align: center;
        }
        .auth-card p.subtitle {
            margin: 0 0 24px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .auth-group {
            margin-bottom: 16px;
        }
        .auth-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #333;
            font-size: 14px;
        }
        .auth-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .auth-group input:focus {
            outline: none;
            border-color: #ffb72b;
            box-shadow: 0 0 0 3px rgba(255, 183, 43, 0.18);
        }
        .auth-error {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 4px;
        }
        .auth-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #ffb72b;
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            margin-top: 8px;
        }
        .auth-btn:hover {
            background: #e5a01f;
        }
        .auth-footer {
            margin-top: 18px;
            text-align: center;
            font-size: 14px;
            color: #555;
        }
        .auth-footer a {
            color: #ffb72b;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <h2>Daftar Akun</h2>
            <p class="subtitle">Buat akun baru untuk mengelola Catshop</p>

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="auth-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus />
                    @error('name')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auth-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required />
                    @error('email')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auth-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required />
                    @error('password')
                        <div class="auth-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="auth-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required />
                </div>

                <button type="submit" class="auth-btn">Daftar</button>
            </form>

            <div class="auth-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                <br /><br />
                <a href="{{ route('welcome') }}">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>

</html>
