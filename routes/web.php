<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProviderPublicController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReviewReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Technician;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/cari', [SearchController::class, 'index'])->name('search.index');
Route::get('/teknisi/{slug}', [ProviderPublicController::class, 'show'])->name('providers.show');
Route::get('/ketentuan-layanan', [LegalController::class, 'terms'])->name('legal.terms');
Route::get('/kebijakan-privasi', [LegalController::class, 'privacy'])->name('legal.privacy');

// Guest authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

    Route::get('/daftar/pelanggan', [AuthController::class, 'showRegisterCustomer'])->name('register.customer');
    Route::post('/daftar/pelanggan', [AuthController::class, 'registerCustomer'])->middleware('throttle:register');

    Route::get('/daftar/teknisi', [AuthController::class, 'showRegisterTechnician'])->name('register.technician');
    Route::post('/daftar/teknisi', [AuthController::class, 'registerTechnician'])->middleware('throttle:register');

    Route::get('/lupa-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:password-reset')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->middleware('throttle:password-reset')->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated common routes
Route::middleware(['auth', 'active'])->group(function () {
    // Review reporting (Customer & Technician)
    Route::get('/ulasan/{review}/laporkan', [ReviewReportController::class, 'create'])->name('reviews.report.create');
    Route::post('/ulasan/{review}/laporkan', [ReviewReportController::class, 'store'])->middleware('throttle:reports')->name('reviews.report.store');

    // Customer routes
    Route::middleware('role:customer')->prefix('pelanggan')->name('customer.')->group(function () {
        Route::get('/dashboard', [Customer\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [Customer\DashboardController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profil', [Customer\DashboardController::class, 'updateProfile'])->name('profile.update');
        Route::get('/ulasan', [Customer\DashboardController::class, 'reviews'])->name('reviews.index');
    });

    // Review CRUD (Customer only, policy enforced)
    Route::middleware(['role:customer', 'throttle:reviews'])->group(function () {
        Route::post('/teknisi/{provider}/ulasan', [ReviewController::class, 'store'])->name('reviews.store');
        Route::put('/ulasan/{review}', [ReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
    });

    // Technician routes
    Route::middleware('role:technician')->prefix('dashboard-teknisi')->name('technician.')->group(function () {
        Route::get('/', [Technician\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [Technician\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [Technician\ProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profil/status', [Technician\ProfileController::class, 'updateStatus'])->name('profile.status');

        Route::get('/layanan', [Technician\ServiceController::class, 'index'])->name('services.index');
        Route::get('/layanan/tambah', [Technician\ServiceController::class, 'create'])->name('services.create');
        Route::post('/layanan', [Technician\ServiceController::class, 'store'])->name('services.store');
        Route::get('/layanan/{service}/edit', [Technician\ServiceController::class, 'edit'])->name('services.edit');
        Route::put('/layanan/{service}', [Technician\ServiceController::class, 'update'])->name('services.update');
        Route::patch('/layanan/{service}/toggle', [Technician\ServiceController::class, 'toggleAvailability'])->name('services.toggle');
        Route::delete('/layanan/{service}', [Technician\ServiceController::class, 'destroy'])->name('services.destroy');
        Route::delete('/layanan/{service}/gambar/{image}', [Technician\ServiceController::class, 'destroyImage'])->name('services.images.destroy');

        Route::get('/wilayah', [Technician\ServiceAreaController::class, 'edit'])->name('areas.edit');
        Route::put('/wilayah', [Technician\ServiceAreaController::class, 'update'])->name('areas.update');

        Route::get('/ulasan', [Technician\ReviewController::class, 'index'])->name('reviews.index');
    });

    // Admin routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/pengguna', [Admin\UserController::class, 'index'])->name('users.index');
        Route::patch('/pengguna/{user}/status', [Admin\UserController::class, 'updateStatus'])->name('users.status');

        Route::get('/teknisi', [Admin\ProviderController::class, 'index'])->name('providers.index');
        Route::patch('/teknisi/{provider}/status', [Admin\ProviderController::class, 'updateStatus'])->name('providers.status');

        Route::get('/kategori', [Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori', [Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::put('/kategori/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::patch('/kategori/{category}/toggle', [Admin\CategoryController::class, 'toggleActive'])->name('categories.toggle');
        Route::delete('/kategori/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/ulasan', [Admin\ReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/ulasan/{review}/moderasi', [Admin\ReviewController::class, 'moderate'])->name('reviews.moderate');

        Route::get('/laporan', [Admin\ReviewReportController::class, 'index'])->name('reports.index');
        Route::patch('/laporan/{report}', [Admin\ReviewReportController::class, 'update'])->name('reports.update');
    });
});
