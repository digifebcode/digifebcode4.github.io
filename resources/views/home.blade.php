@extends('layouts.app')
@section('title', 'HMIT UTS - Beranda')

@push('styles')
<style>
.home-wrapper { display: flex; flex-direction: column; align-items: center; gap: 20px; width: 100%; max-width: 560px; }
.welcome-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.10); width: 100%; overflow: hidden; text-align: center; }
.top-banner { background: linear-gradient(135deg, #e65c00, #f9a825); padding: 36px 28px 24px; color: #fff; }
.top-banner .org-icon { font-size: 50px; margin-bottom: 12px; }
.top-banner h1 { font-size: 22px; font-weight: 800; margin-bottom: 4px; }
.top-banner p { font-size: 13px; opacity: 0.9; }
.card-body { padding: 28px; }
.subtitle { font-size: 14px; color: #777; margin-bottom: 24px; line-height: 1.6; }
.menu-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }
.menu-card {
    background: #fff8f0; border: 2px solid #ffe0b2; border-radius: 10px;
    padding: 20px 14px; text-decoration: none; color: #333;
    display: flex; flex-direction: column; align-items: center; gap: 8px;
    transition: all 0.2s;
}
.menu-card:hover { border-color: #e65c00; background: #fff3e0; transform: translateY(-2px); box-shadow: 0 4px 14px rgba(230,92,0,0.15); }
.menu-icon { font-size: 32px; }
.menu-label { font-size: 14px; font-weight: 700; color: #e65c00; }
.menu-desc { font-size: 11px; color: #999; text-align: center; line-height: 1.4; }
.admin-link { text-align: center; font-size: 12px; color: #bbb; }
.admin-link a { color: #e65c00; text-decoration: none; }
.admin-link a:hover { text-decoration: underline; }
</style>
@endpush

@section('content')
<div class="home-wrapper">
    <div class="welcome-card">
        <div class="top-banner">
            <div class="org-icon">🏫</div>
            <h1>HMIT UTS</h1>
            <p>Himpunan Mahasiswa Informatika<br>Universitas Teknologi Sumbawa</p>
        </div>
        <div class="card-body">
            <p class="subtitle">Selamat datang! Silakan pilih menu di bawah ini untuk mendaftar sebagai pengurus himpunan atau menyampaikan aspirasi Anda.</p>
            <div class="menu-grid">
                <a href="{{ route('pendaftar.form') }}" class="menu-card">
                    <div class="menu-icon">📝</div>
                    <div class="menu-label">Daftar Anggota</div>
                    <div class="menu-desc">Daftarkan diri sebagai calon pengurus himpunan</div>
                </a>
                <a href="{{ route('aspirasi.form') }}" class="menu-card">
                    <div class="menu-icon">💬</div>
                    <div class="menu-label">Aspirasi</div>
                    <div class="menu-desc">Sampaikan aspirasi dan masukan Anda</div>
                </a>
                <a href="{{ route('anggota.login') }}" class="menu-card">
                    <div class="menu-icon">🔐</div>
                    <div class="menu-label">Login Anggota</div>
                    <div class="menu-desc">Masuk ke halaman anggota HIMATIF</div>
                </a>
            </div>
        </div>
    </div>
    <div class="admin-link">
        Admin? <a href="{{ route('admin.login') }}">Masuk ke panel admin →</a>
    </div>
</div>
@endsection