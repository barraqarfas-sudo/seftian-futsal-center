<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\LapanganController;
use App\Http\Controllers\Admin\UserController;

// --- 1. ROUTE PUBLIC (Bisa diakses siapa saja) ---
Route::get('/', function () {
    return redirect('/login'); // Redirect awal ke login
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// --- 2. ROUTE ADMIN (Wajib Login) ---
// Semua route di dalam group ini TERPROTEKSI
Route::middleware(['auth'])->group(function () {
    
    // Dashboard & Booking
    Route::get('/admin', [BookingController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/status/{id}/{status}', [BookingController::class, 'updateStatus']);
    
    // 2. Halaman Transaksi (Konfirmasi)
    Route::get('/admin/transaksi', [BookingController::class, 'transaksi'])->name('admin.transaksi');
    Route::get('/admin/status/{id}/{status}', [BookingController::class, 'updateStatus']);

    // Booking Manual
    Route::get('/admin/booking/create', [BookingController::class, 'create'])->name('booking.create');
    Route::get('/admin/booking/index', [BookingController::class, 'index'])->name('booking.index');
    Route::post('/admin/booking/store', [BookingController::class, 'store'])->name('booking.store');

    // CRUD Lapangan
    Route::resource('admin/lapangan', LapanganController::class);

    Route::resource('admin/pelanggan', \App\Http\Controllers\Admin\PelangganController::class);
});