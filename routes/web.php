<?php

use App\Http\Controllers\Admin\DailyQuotaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaketWisataController;
use Illuminate\Support\Facades\Route;

// Halaman Beranda Sementara (Nanti diisi katalog wisata oleh Anggota 2/3)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rute Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $totalUsers = \App\Models\User::count();
        return view('admin.dashboard', compact('totalUsers'));
    })->name('dashboard');

    Route::resource('users', UserController::class)->except(['show']);
    // Modul Kuota Harian (Ulfatun)
    Route::resource('daily-quotas', DailyQuotaController::class)
        ->except(['show'])
        ->parameters(['daily-quotas' => 'daily_quota']);
    
        // Modul Verifikasi Pembayaran (Rayhanuun)
Route::get('payments', [App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('payments.index');
Route::get('payments/{booking}', [App\Http\Controllers\Admin\PaymentController::class, 'show'])->name('payments.show');
Route::patch('payments/{booking}/verify', [App\Http\Controllers\Admin\PaymentController::class, 'verify'])->name('payments.verify');
Route::patch('payments/{booking}/reject', [App\Http\Controllers\Admin\PaymentController::class, 'reject'])->name('payments.reject');

// Modul Laporan (Rayhanuun)
Route::get('reports/visitors', [App\Http\Controllers\Admin\ReportController::class, 'visitors'])->name('reports.visitors');
Route::get('reports/revenue', [App\Http\Controllers\Admin\ReportController::class, 'revenue'])->name('reports.revenue');
Route::get('reports/recap', [App\Http\Controllers\Admin\ReportController::class, 'recap'])->name('reports.recap');
});

Route::middleware(['auth', 'role:pengunjung'])->group(function () {
    // Modul Pemesanan Tiket (Ulfatun)
    // cek-kuota harus didaftarkan sebelum resource supaya tidak dianggap {booking}
    Route::get('pesanan/cek-kuota', [BookingController::class, 'cekKuota'])->name('bookings.cek-kuota');
    Route::resource('pesanan', BookingController::class)
        ->parameters(['pesanan' => 'booking'])
        ->names('bookings')
        ->except(['destroy']);
    Route::patch('pesanan/{booking}/batal', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('pesanan/{booking}/bukti-bayar', [BookingController::class, 'uploadBukti'])->name('bookings.bukti');
});

Route::get('/', function () {
    return redirect()->route('paketwisata.index');
});

Route::resource('paketwisata', PaketWisataController::class);
