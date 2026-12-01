<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Profil — PERSATELITAN</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at top, #131b3a 0%, #090d1f 65%, #050712 100%);
            color: #e2e8f0;
            padding: 20px;
        }
        .register-card {
            width: 100%;
            max-width: 440px;
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(56, 189, 248, 0.25);
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6), 0 0 25px rgba(14, 165, 233, 0.15);
            backdrop-filter: blur(10px);
        }
        .brand-header {
            text-align: center;
            margin-bottom: 28px;
        }
        .brand-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 12px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0284c7, #2563eb);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #ffffff;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }
        .brand-header h1 {
            font-size: 22px;
            letter-spacing: 3px;
            color: #38bdf8;
            font-weight: 700;
        }
        .brand-header p {
            font-size: 11px;
            letter-spacing: 2px;
            color: #94a3b8;
            margin-top: 4px;
            text-transform: uppercase;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            color: #94a3b8;
            margin-bottom: 6px;
            text-transform: uppercase;
        }
        .input-wrapper {
            position: relative;
        }
        .input-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 14px;
        }
        .form-control {
            width: 100%;
            padding: 11px 14px 11px 40px;
            border-radius: 8px;
            border: 1px solid #334155;
            background-color: #f8fafc;
            color: #0f172a;
            font-size: 14px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.25);
        }
        .error-text {
            display: block;
            color: #f87171;
            font-size: 12px;
            margin-top: 5px;
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, #0284c7, #2563eb);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            text-transform: uppercase;
            transition: opacity 0.2s, transform 0.1s;
        }
        .btn-submit:hover {
            opacity: 0.92;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #94a3b8;
        }
        .login-link a {
            color: #38bdf8;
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
        <div class="brand-header">
            <div class="brand-icon">
                <i class="fas fa-satellite"></i>
            </div>
            <h1>PERSATELITAN</h1>
            <p>Registrasi Operator Stasiun Bumi</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <div class="input-wrapper">
                    <i class="fas fa-user"></i>
                    <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autocomplete="name" autofocus>
                </div>
                @error('name')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Identitas Surel (Email)</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope"></i>
                    <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="operator@satellite.com" required autocomplete="email">
                </div>
                @error('email')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Kode Keamanan (Password)</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input id="password" type="password" class="form-control" name="password" placeholder="Minimal 8 karakter" required autocomplete="new-password">
                </div>
                @error('password')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password-confirm">Konfirmasi Kode Keamanan</label>
                <div class="input-wrapper">
                    <i class="fas fa-shield-alt"></i>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="Ulangi password" required autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-user-plus"></i> Registrasi Profil
            </button>

            <div class="login-link">
                Sudah memiliki akses? <a href="{{ route('login') }}">Inisiasi Login</a>
            </div>
        </form>
    </div>
</body>
</html>