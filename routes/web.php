<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminNotifikasiController;
use App\Http\Controllers\AdminVerifikasiKosController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DetailKosController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminTransaksiController;
use App\Http\Controllers\PemilikDashboardController;
use App\Http\Controllers\FavoritController;
use App\Http\Controllers\PencariDashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk menerima notifikasi dari Midtrans (Webhook)
Route::post('/midtrans/callback', [PaymentController::class, 'callback']);

Route::middleware('auth')->group(function () {

    // Dashboard utama: arahkan berdasarkan role
    Route::get('/dashboard', function () {

        if (Auth::user()->role === 'admin') {
            return redirect()->route('dashboard.admin');
        }

        if (Auth::user()->role === 'pemilik') {
            return redirect()->route('dashboard.pemilik');
        }

        return redirect()->route('dashboard.pencari');
    })->name('dashboard');


    // ==============================
    // ROUTE PENCARI
    // ==============================

    // Dashboard pencari
    Route::get('/dashboard/pencari', function () {
        if (Auth::user()->role !== 'pencari') {
            return redirect()->route('dashboard');
        }
        return redirect()->route('pencari.kos.index');
    })->name('dashboard.pencari');

    // Halaman pencarian kos
    Route::get('/pencari/kos', [PencariDashboardController::class, 'index'])
        ->middleware('role:pencari')
        ->name('pencari.kos.index');

    // Rekomendasi pencarian kos
    Route::get('/pencari/kos/rekomendasi', [PencariDashboardController::class, 'rekomendasi'])
        ->middleware('role:pencari')
        ->name('pencari.kos.rekomendasi');

    // Halaman detail kos
    Route::get('/pencari/kos/{id}', [DetailKosController::class, 'show'])
        ->middleware('role:pencari')
        ->whereNumber('id')
        ->name('pencari.kos.detail');

    // ==========================================
    // ROUTE BOOKING (URUTAN PENTING!)
    // ==========================================

    // 1. Halaman Formulir Pengajuan Sewa (CREATE) - HARUS DI ATAS
    Route::get('/pencari/booking/create/{kos}', [BookingController::class, 'create'])
        ->middleware('role:pencari')
        ->name('pencari.booking.create');

    // 2. Halaman Pembayaran Booking
    Route::get('/pencari/booking/{booking}/pembayaran', [PaymentController::class, 'proses'])
        ->middleware('role:pencari')
        ->whereNumber('booking')
        ->name('pencari.booking.pembayaran');

    // 3. Menampilkan konfirmasi booking (SHOW)
    Route::get('/pencari/booking/{id}', [BookingController::class, 'show'])
        ->middleware('role:pencari')
        ->whereNumber('id')
        ->name('pencari.booking.show');

    // 4. Menampilkan riwayat booking Pencari (INDEX)
    Route::get('/pencari/booking', [BookingController::class, 'index'])
        ->middleware('role:pencari')
        ->name('pencari.booking.index');

    // 5. Menyimpan pengajuan booking (STORE)
    Route::post('/pencari/kos/{id}/booking', [BookingController::class, 'store'])
        ->middleware('role:pencari')
        ->name('pencari.booking.store');

    // Fitur Favorit
    Route::get('/pencari/favorit', [FavoritController::class, 'index'])->name('pencari.favorit.index');
    Route::post('/pencari/favorit/{kos}', [FavoritController::class, 'toggle'])->name('pencari.favorit.toggle');



    // ==============================
    // ROUTE PEMILIK
    // ==============================

    // Dashboard Pemilik
    Route::get('/dashboard/pemilik', [PemilikDashboardController::class, 'index'])
        ->name('dashboard.pemilik');


    // Manajemen kos dan booking Pemilik
    Route::middleware('role:pemilik')
        ->prefix('pemilik')
        ->name('pemilik.')
        ->group(function () {

            // ==============================
            // MANAJEMEN KOS
            // ==============================

            Route::get('/kos', [KosController::class, 'index'])
                ->name('kos.index');

            Route::get('/kos/create', [KosController::class, 'create'])
                ->name('kos.create');

            Route::post('/kos', [KosController::class, 'store'])
                ->name('kos.store');

            Route::get('/kos/{ko}/edit', [KosController::class, 'edit'])
                ->name('kos.edit');

            Route::put('/kos/{ko}', [KosController::class, 'update'])
                ->name('kos.update');

            Route::delete('/kos/{ko}', [KosController::class, 'destroy'])
                ->name('kos.destroy');


            // ==============================
            // MANAJEMEN BOOKING
            // ==============================

            Route::get('/booking', [BookingController::class, 'pemilikIndex'])
                ->name('booking.index');

            // Menyetujui pengajuan booking
            Route::post('/booking/{id}/terima', [BookingController::class, 'terima'])
                ->name('booking.terima');

            // Menolak pengajuan booking
            Route::patch('/booking/{id}/tolak', [BookingController::class, 'tolak'])
                ->name('booking.tolak');
        });



    // ==============================
    // ROUTE ADMIN
    // ==============================

    // Dashboard Admin (pertahankan nama route lama)
    Route::get('/dashboard/admin', [AdminDashboardController::class, 'index'])
        ->middleware('role:admin')
        ->name('dashboard.admin');

    // Fitur Admin
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Halaman daftar notifikasi
            Route::get('/notifikasi', [AdminNotifikasiController::class, 'index'])
                ->name('notifikasi.index');

            // Membaca notifikasi
            Route::get('/notifikasi/{id}/baca', [AdminNotifikasiController::class, 'show'])
                ->name('notifikasi.baca');

            // Daftar kos yang menunggu verifikasi
            Route::get('/kos', [AdminVerifikasiKosController::class, 'index'])
                ->name('kos.index');

            // Detail kos untuk pemeriksaan Admin
            Route::get('/kos/{id}', [AdminVerifikasiKosController::class, 'show'])
                ->whereNumber('id')
                ->name('kos.show');

            // Proses persetujuan atau penolakan kos
            Route::patch('/kos/{id}/verifikasi', [AdminVerifikasiKosController::class, 'update'])
                ->whereNumber('id')
                ->name('kos.update');

            // Halaman detail kos tersendiri untuk Admin
            Route::get('/kos/{id}/detail', [AdminVerifikasiKosController::class, 'detail'])
                ->whereNumber('id')
                ->name('kos.detail');

            // Manajemen Pengguna
            Route::get('/user', [AdminUserController::class, 'index'])->name('user.index');
            Route::get('/user/{user}', [AdminUserController::class, 'show'])->name('user.show');

            // Pengelolaan Kos
            Route::get('/kos-semua', [AdminVerifikasiKosController::class, 'semuaKos'])->name('kos.semua');

            // Riwayat Transaksi
            Route::get('/transaksi', [AdminTransaksiController::class, 'index'])->name('transaksi.index');
        });


    // ==============================
    // ROUTE PROFILE
    // ==============================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // ==============================
    // ROUTE BOOKING PENCARI
    // ==============================

    // Menyimpan pengajuan booking
    Route::post('/pencari/kos/{id}/booking', [BookingController::class, 'store'])
        ->middleware('role:pencari')
        ->name('pencari.booking.store');

    // Menampilkan konfirmasi booking
    Route::get('/pencari/booking/{id}', [BookingController::class, 'show'])
        ->middleware('role:pencari')
        ->whereNumber('id')
        ->name('pencari.booking.show');

    // Menampilkan riwayat booking Pencari
    Route::get('/pencari/booking', [BookingController::class, 'index'])
        ->middleware('role:pencari')
        ->name('pencari.booking.index');
});

require __DIR__ . '/auth.php';
