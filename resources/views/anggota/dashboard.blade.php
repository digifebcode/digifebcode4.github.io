<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Anggota - HIMATIF UTS</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .navbar {
            background: linear-gradient(135deg, #e65c00, #f9a825);
            padding: 14px 30px; display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        .navbar .brand { color: #fff; font-size: 17px; font-weight: 700; }
        .navbar .user-info { display: flex; align-items: center; gap: 14px; }
        .navbar .user-info span { color: rgba(255,255,255,0.9); font-size: 14px; }
        .navbar form button {
            background: rgba(255,255,255,0.2); color: #fff;
            border: 1px solid rgba(255,255,255,0.3); padding: 6px 14px;
            border-radius: 6px; font-size: 13px; cursor: pointer;
        }
        .navbar form button:hover { background: rgba(255,255,255,0.35); }
        .container { max-width: 700px; margin: 36px auto; padding: 0 20px; }
        .welcome-card {
            background: #fff; border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08); overflow: hidden; margin-bottom: 20px;
        }
        .welcome-header {
            background: linear-gradient(135deg, #e65c00, #f9a825);
            padding: 24px 28px; color: #fff;
        }
        .welcome-header h2 { font-size: 20px; font-weight: 700; margin-bottom: 4px; }
        .welcome-header p { font-size: 13px; opacity: 0.9; }
        .welcome-body { padding: 24px 28px; }
        .data-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f5f5f5; font-size: 14px; }
        .data-row:last-child { border-bottom: none; }
        .data-row .key { color: #888; font-weight: 500; }
        .data-row .val { color: #333; font-weight: 600; }
        .badge-diterima { background: #e8f5e9; color: #2e7d32; padding: 3px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #bbb; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="brand">🎓 HIMATIF UTS</div>
        <div class="user-info">
            <span>👤 {{ session('anggota_nama') }}</span>
            <form action="{{ route('anggota.logout') }}" method="POST">
                @csrf
                <button type="submit">🚪 Keluar</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-card">
            <div class="welcome-header">
                <h2>👋 Selamat datang, {{ $anggota->nama }}!</h2>
                <p>Kamu telah resmi menjadi anggota HIMATIF UTS</p>
            </div>
            <div class="welcome-body">
                <div class="data-row">
                    <span class="key">Nama Lengkap</span>
                    <span class="val">{{ $anggota->nama }}</span>
                </div>
                <div class="data-row">
                    <span class="key">NIM</span>
                    <span class="val">{{ $anggota->nim }}</span>
                </div>
                <div class="data-row">
                    <span class="key">Angkatan</span>
                    <span class="val">{{ $anggota->angkatan }}</span>
                </div>
                <div class="data-row">
                    <span class="key">Alamat</span>
                    <span class="val">{{ $anggota->alamat }}</span>
                </div>
                <div class="data-row">
                    <span class="key">WhatsApp</span>
                    <span class="val">{{ $anggota->whatsapp }}</span>
                </div>
                <div class="data-row">
                    <span class="key">Status</span>
                    <span class="val"><span class="badge-diterima">✅ Anggota Aktif</span></span>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">&copy; {{ date('Y') }} HIMATIF UTS</div>
</body>
</html>