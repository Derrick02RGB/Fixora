<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\PelangganController as AdminPelangganController;
use App\Http\Controllers\Admin\TeknisiController as AdminTeknisiController;
use App\Http\Controllers\Customer\AddressController as CustomerAddressController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Teknisi\DashboardController as TeknisiDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'services'])->name('services.index');
Route::get('/layanan/{slug}', [HomeController::class, 'serviceDetail'])->name('services.detail');

// Role-based Dashboard Redirection
Route::get('/dashboard', function () {
    $user = Auth::user();
    if (!$user) {
        return redirect()->route('login');
    }
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    if ($user->isTeknisi()) {
        return redirect()->route('teknisi.dashboard');
    }
    return redirect()->route('customer.dashboard');
})->middleware(['auth', 'prevent-back'])->name('dashboard');

// Customer Routes
Route::middleware(['auth', 'role:customer', 'prevent-back'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    
    // Booking
    Route::get('/bookings', [CustomerBookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/create', [CustomerBookingController::class, 'create'])->name('booking.create');
    Route::post('/booking', [CustomerBookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{id}', [CustomerBookingController::class, 'show'])->name('booking.show');
    Route::post('/booking/{id}/approve-quote', [CustomerBookingController::class, 'approveQuote'])->name('booking.approve_quote');
    Route::post('/booking/{id}/reject-quote', [CustomerBookingController::class, 'rejectQuote'])->name('booking.reject_quote');
    Route::post('/booking/{id}/pay', [CustomerBookingController::class, 'submitPayment'])->name('booking.pay');
    Route::post('/booking/{id}/review', [CustomerBookingController::class, 'submitReview'])->name('booking.review');
    Route::post('/booking/{id}/cancel', [CustomerBookingController::class, 'cancel'])->name('booking.cancel');

    // Addresses
    Route::get('/addresses', [CustomerAddressController::class, 'index'])->name('address.index');
    Route::post('/addresses', [CustomerAddressController::class, 'store'])->name('address.store');
    Route::put('/addresses/{id}', [CustomerAddressController::class, 'update'])->name('address.update');
    Route::delete('/addresses/{id}', [CustomerAddressController::class, 'destroy'])->name('address.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin', 'prevent-back'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Bookings Management
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('booking.index');
    Route::get('/bookings/{id}', [AdminBookingController::class, 'show'])->name('booking.show');
    Route::post('/bookings/{id}/quote', [AdminBookingController::class, 'setQuote'])->name('booking.quote');
    Route::post('/bookings/{id}/verify-payment', [AdminBookingController::class, 'verifyPayment'])->name('booking.verify_payment');
    Route::post('/bookings/{id}/assign', [AdminBookingController::class, 'assignPetugas'])->name('booking.assign');
    Route::post('/bookings/{id}/status', [AdminBookingController::class, 'updateStatus'])->name('booking.update_status');
    Route::get('/bookings/{id}/invoice', [AdminBookingController::class, 'invoice'])->name('booking.invoice');

    // Layanan & Kategori CRUD
    Route::resource('layanan', AdminLayananController::class);
    Route::resource('kategori', AdminKategoriController::class)->except(['create', 'show', 'edit']);

    // Teknisi Management
    Route::get('/teknisi', [AdminTeknisiController::class, 'index'])->name('teknisi.index');
    Route::post('/teknisi', [AdminTeknisiController::class, 'store'])->name('teknisi.store');
    Route::put('/teknisi/{id}', [AdminTeknisiController::class, 'update'])->name('teknisi.update');

    // Pelanggan Management
    Route::get('/pelanggan', [AdminPelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/pelanggan/{id}', [AdminPelangganController::class, 'show'])->name('pelanggan.show');

    // Laporan & Print
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/print', [AdminLaporanController::class, 'print'])->name('laporan.print');
});

// Teknisi Routes
Route::middleware(['auth', 'role:teknisi', 'prevent-back'])->prefix('teknisi')->name('teknisi.')->group(function () {
    Route::get('/dashboard', [TeknisiDashboardController::class, 'index'])->name('dashboard');
    Route::get('/tugas/{id}', [TeknisiDashboardController::class, 'showTask'])->name('task.show');
    Route::post('/tugas/{id}/status', [TeknisiDashboardController::class, 'updateStatus'])->name('task.update_status');
    Route::post('/availability', [TeknisiDashboardController::class, 'updateAvailability'])->name('availability.update');
});

// Profile Routes (Laravel Breeze default)
Route::middleware(['auth', 'prevent-back'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
