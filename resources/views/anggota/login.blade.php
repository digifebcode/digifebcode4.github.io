<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Anggota - HIMATIF UTS</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e65c00 0%, #f9a825 100%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;
        }
        .login-card { background: #fff; border-radius: 14px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); width: 100%; max-width: 400px; overflow: hidden; }
        .login-header { background: linear-gradient(135deg, #e65c00, #f9a825); padding: 32px 28px; text-align: center; color: #fff; }
        .login-header .icon { font-size: 44px; margin-bottom: 10px; }
        .login-header h1 { font-size: 20px; font-weight: 700; margin-bottom: 4px; }
        .login-header p { font-size: 13px; opacity: 0.85; }
        .login-body { padding: 28px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #555; margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 10px 14px; border: 1.5px solid #ddd; border-radius: 8px; font-size: 14px; outline: none; }
        .form-group input:focus { border-color: #e65c00; box-shadow: 0 0 0 3px rgba(230,92,0,0.1); }
        .alert-error { background: #ffebee; color: #c62828; border-left: 4px solid #e53935; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 18px; }
        .btn-login { background: linear-gradient(135deg, #e65c00, #f9a825); color: #fff; border: none; padding: 12px; width: 100%; border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer; }
        .btn-login:hover { opacity: 0.9; }
        .hint { background: #fff8f0; border-radius: 8px; padding: 10px 14px; font-size: 12px; color: #888; margin-top: 16px; text-align: center; }
        .back-link { display: block; text-align: center; margin-top: 14px; font-size: 13px; color: #999; text-decoration: none; }
        .back-link:hover { color: #e65c00; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <div class="icon">🎓</div>
            <h1>Login Anggota</h1>
            <p>HIMATIF UTS &mdash; Universitas Teknologi Sumbawa</p>
        </div>
        <div class="login-body">
            @if($errors->has('login'))
                <div class="alert-error">⚠️ {{ $errors->first('login') }}</div>
            @endif

            <form action="{{ route('anggota.login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nim" value="{{ cookie('anggota_nim') ?? old('nim') }}" placeholder="Masukkan NIM Anda" autofocus required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Default password: NIM Anda" required>
                </div>
                <button type="submit" class="btn-login">🔐 Masuk</button>
            </form>

            <div class="hint">💡 Password default adalah <strong>NIM</strong> kamu</div>
            <a href="{{ route('home') }}" class="back-link">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>