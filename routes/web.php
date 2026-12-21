<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Komandan\VerifikasiTimKesehatanController;
use App\Http\Controllers\Komandan\ValidasiController;
use App\Http\Controllers\Komandan\UserController;
use App\Http\Controllers\Operasional\AnggotaController;
use App\Http\Controllers\Operasional\PelatihanController;
use App\Http\Controllers\Operasional\DelegasiKesehatanController;
use App\Http\Controllers\Sekretaris\SuratController;
use App\Http\Controllers\Sekretaris\DokumenKegiatanController;
use App\Http\Controllers\Bendahara\TransaksiDanaController;
use App\Http\Controllers\Kegiatan\KegiatanController;
use App\Http\Controllers\Logistik\BarangAsetController;
use App\Http\Controllers\Logistik\TransaksiBarangController;
use App\Http\Controllers\Logistik\PeminjamanBarangController;

/*
|--------------------------------------------------------------------------
| 1. Rute Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'index'])->name('public.index');
Route::post('/pengajuan-tim-kesehatan', [PublicController::class, 'storePengajuan'])->name('public.pengajuan.store');
Route::get('/cek-pengajuan', [PublicController::class, 'cekStatus'])->name('public.cek-pengajuan');
Route::get('/berita', [PublicController::class, 'berita'])->name('public.berita');

/*
|--------------------------------------------------------------------------
| 2. Rute Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class,    'showLoginForm'])->name('login');
    Route::post('/login',   [AuthController::class,    'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register',[RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| 3. Rute Terproteksi
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Dasbor Utama (semua pengurus)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- Komandan & Wakil ---
    Route::middleware('role:komandan_wakil')->group(function () {
        Route::get('/verifikasi-tim-kesehatan', [VerifikasiTimKesehatanController::class, 'index'])
            ->name('verifikasi-tim-kesehatan.index');
        Route::patch('/verifikasi-tim-kesehatan/{id}', [VerifikasiTimKesehatanController::class, 'update'])
            ->name('verifikasi-tim-kesehatan.update');

        Route::patch('/validasi/kegiatan/{id}', [ValidasiController::class, 'kegiatan'])
            ->name('validasi.kegiatan');
        Route::patch('/validasi/dokumen/{id}', [ValidasiController::class, 'dokumen'])
            ->name('validasi.dokumen');
        Route::patch('/validasi/dana/{id}', [ValidasiController::class, 'dana'])
            ->name('validasi.dana');

        Route::resource('users', UserController::class);
    });

    // --- Operasional ---
    Route::middleware('role:operasional')->group(function () {
        Route::resource('anggota', AnggotaController::class);
        Route::resource('pelatihan', PelatihanController::class);
        Route::resource('delegasi-kesehatan', DelegasiKesehatanController::class);
    });

    // --- Sekretaris ---
    Route::middleware('role:sekretaris')->group(function () {
        Route::resource('surat', SuratController::class);
        Route::resource('dokumen-kegiatan', DokumenKegiatanController::class);
    });

    // --- Bendahara ---
    Route::middleware('role:bendahara')->group(function () {
        Route::resource('transaksi-dana', TransaksiDanaController::class);
    });

    // --- Kegiatan ---
    Route::middleware('role:kegiatan')->group(function () {
        Route::resource('kegiatan', KegiatanController::class);
    });

    // --- Logistik ---
    Route::middleware('role:logistik')->group(function () {
        Route::resource('barang-aset', BarangAsetController::class);
        Route::resource('transaksi-barang', TransaksiBarangController::class);
        Route::resource('peminjaman-barang', PeminjamanBarangController::class);
    });
});
