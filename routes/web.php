<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDestinationController;
use App\Http\Controllers\Admin\AdminExportController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/destinasi', [DestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinasi/{destination:slug}', [DestinationController::class, 'show'])->name('destinations.show');
Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery');
Route::get('/kuliner', [PageController::class, 'culinary'])->name('culinary');
Route::get('/rekomendasi-rute', [PageController::class, 'routes'])->name('routes.recommendation');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [ContactController::class, 'create'])->name('contact.create');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/lupa-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
});

Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/favorit', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorit/{destination}', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/favorit/{destination}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
    Route::post('/review/{destination}', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/riwayat-aktivitas', [PageController::class, 'activities'])->name('activities.index');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::resource('/kategori', AdminCategoryController::class)->parameters(['kategori' => 'category'])->except(['show']);
        Route::resource('/destinasi', AdminDestinationController::class)->parameters(['destinasi' => 'destination'])->except(['show']);
        Route::resource('/galeri', AdminGalleryController::class)->parameters(['galeri' => 'gallery'])->except(['show']);
        Route::get('/user', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/user/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/user/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/user/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::get('/review', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/review/{review}', [AdminReviewController::class, 'update'])->name('reviews.update');
        Route::delete('/review/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::get('/pesan', [AdminMessageController::class, 'index'])->name('messages.index');
        Route::get('/pesan/{message}', [AdminMessageController::class, 'show'])->name('messages.show');
        Route::post('/pesan/{message}/balas', [AdminMessageController::class, 'reply'])->name('messages.reply');
        Route::delete('/pesan/{message}', [AdminMessageController::class, 'destroy'])->name('messages.destroy');
        Route::get('/export/{type}', [AdminExportController::class, 'export'])->name('export');
    });
});
