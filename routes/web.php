<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KantinController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Penjual\MenuController as PenjualMenuController;
use App\Http\Controllers\Penjual\PesananController as PenjualPesananController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Siswa\BayarController;
use App\Http\Controllers\Siswa\MenuController as SiswaMenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = auth()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    return redirect(match (true) {
        $user->isAdmin() => route('admin.dashboard'),
        $user->isPenjual() => route('penjual.pesanan'),
        default => route('siswa.menu'),
    });
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/asisten', [ChatController::class, 'index'])->name('chat');
    Route::post('/asisten', [ChatController::class, 'kirim'])->middleware('throttle:30,1')->name('chat.kirim');
});

Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/menu', [SiswaMenuController::class, 'index'])->name('menu');
    Route::get('/menu/cari', [SiswaMenuController::class, 'cari'])->name('menu.cari');
    Route::post('/keranjang/tambah/{menu}', [SiswaMenuController::class, 'tambah'])->name('keranjang.tambah');
    Route::post('/keranjang/kurangi/{menu}', [SiswaMenuController::class, 'kurangi'])->name('keranjang.kurangi');
    Route::post('/keranjang/hapus/{menu}', [SiswaMenuController::class, 'hapus'])->name('keranjang.hapus');
    Route::post('/keranjang/kosongkan', [SiswaMenuController::class, 'kosongkan'])->name('keranjang.kosongkan');
    Route::get('/keranjang', [SiswaMenuController::class, 'keranjang'])->name('keranjang');
    Route::get('/bayar', [BayarController::class, 'qris'])->name('bayar');
    Route::post('/bayar', [BayarController::class, 'proses'])->name('bayar.proses');
    Route::get('/pesanan/{order}/sukses', [BayarController::class, 'sukses'])->name('pesanan.sukses');
    Route::post('/pesanan/{order}/pesan-lagi', [SiswaMenuController::class, 'ulang'])->name('pesanan.ulang');
    Route::post('/pesanan/{order}/rating', [BayarController::class, 'beriRating'])->name('pesanan.rating');
    Route::get('/pesanan', [BayarController::class, 'riwayat'])->name('pesanan');
});

Route::middleware(['auth', 'role:penjual'])->prefix('penjual')->name('penjual.')->group(function () {
    Route::get('/pesanan', [PenjualPesananController::class, 'index'])->name('pesanan');
    Route::get('/pesanan/cek', [PenjualPesananController::class, 'cek'])->name('pesanan.cek');
    Route::post('/pesanan/{order}/status', [PenjualPesananController::class, 'setStatus'])->name('pesanan.status');
    Route::get('/menu', [PenjualMenuController::class, 'index'])->name('menu');
    Route::post('/menu', [PenjualMenuController::class, 'store'])->name('menu.simpan');
    Route::put('/menu/{menu}', [PenjualMenuController::class, 'update'])->name('menu.update');
    Route::post('/menu/{menu}/toggle', [PenjualMenuController::class, 'toggle'])->name('menu.toggle');
    Route::delete('/menu/{menu}', [PenjualMenuController::class, 'destroy'])->name('menu.hapus');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');
    Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.simpan');
    Route::put('/pengguna/{user}', [PenggunaController::class, 'update'])->name('pengguna.update');
    Route::post('/pengguna/{user}/saldo', [PenggunaController::class, 'topup'])->name('pengguna.saldo');
    Route::delete('/pengguna/{user}', [PenggunaController::class, 'destroy'])->name('pengguna.hapus');
    Route::get('/kantin', [KantinController::class, 'index'])->name('kantin');
    Route::post('/kantin', [KantinController::class, 'store'])->name('kantin.simpan');
    Route::put('/kantin/{kantin}', [KantinController::class, 'update'])->name('kantin.update');
    Route::delete('/kantin/{kantin}', [KantinController::class, 'destroy'])->name('kantin.hapus');
});
