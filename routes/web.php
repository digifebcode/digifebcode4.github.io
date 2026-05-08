<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PendaftarController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnggotaController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/daftar', [PendaftarController::class, 'form'])->name('pendaftar.form');
Route::post('/daftar', [PendaftarController::class, 'store'])->name('pendaftar.store');

Route::get('/aspirasi', [AspirasiController::class, 'form'])->name('aspirasi.form');
Route::post('/aspirasi', [AspirasiController::class, 'store'])->name('aspirasi.store');

Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/pendaftar/{id}/acc', [AdminController::class, 'acc'])->name('admin.acc');
Route::post('/admin/pendaftar/{id}/delete', [AdminController::class, 'delete'])->name('admin.delete');
Route::get('/admin/aspirasi', [AdminController::class, 'aspirasi'])->name('admin.aspirasi');

// Anggota
Route::get('/anggota/login', [AnggotaController::class, 'loginForm'])->name('anggota.login');
Route::post('/anggota/login', [AnggotaController::class, 'login'])->name('anggota.login.post');
Route::post('/anggota/logout', [AnggotaController::class, 'logout'])->name('anggota.logout');
Route::get('/anggota/dashboard', [AnggotaController::class, 'dashboard'])->name('anggota.dashboard');