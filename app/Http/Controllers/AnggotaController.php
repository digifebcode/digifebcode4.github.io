<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    private function checkAuth()
    {
        return session('anggota_logged_in') ? true : false;
    }

    public function loginForm()
    {
        if ($this->checkAuth()) {
            return redirect()->route('anggota.dashboard');
        }
        return view('anggota.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nim'      => 'required',
            'password' => 'required',
        ]);

        $anggota = Pendaftar::where('nim', $request->nim)
                            ->where('status', 'diterima')
                            ->first();

        if (!$anggota) {
            return back()->withErrors(['login' => 'NIM tidak ditemukan atau pendaftaran belum diterima.']);
        }

        if (!Hash::check($request->password, $anggota->password)) {
            return back()->withErrors(['login' => 'Password salah.']);
        }

        session(['anggota_logged_in' => true]);
        session(['anggota_id'        => $anggota->id]);
        session(['anggota_nama'      => $anggota->nama]);

        // Set cookie selama 7 hari
        cookie()->queue('anggota_nim', $anggota->nim, 60 * 24 * 7);

        return redirect()->route('anggota.dashboard');
    }

    public function dashboard()
    {
        if (!$this->checkAuth()) return redirect()->route('anggota.login');

        $anggota = Pendaftar::findOrFail(session('anggota_id'));
        return view('anggota.dashboard', compact('anggota'));
    }

    public function logout()
    {
        session()->forget(['anggota_logged_in', 'anggota_id', 'anggota_nama']);
        cookie()->queue(cookie()->forget('anggota_nim'));
        return redirect()->route('anggota.login');
    }
}