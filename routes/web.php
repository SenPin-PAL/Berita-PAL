<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\MagazineController; // <-- TAMBAHKAN INI

// Rute Publik
Route::get('/', [PostController::class, 'index'])->name('posts.index');
Route::get('/post/{slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/berita', [PostController::class, 'list'])->name('posts.list');
Route::get('/announcement', [AnnouncementController::class, 'index'])->name('announcement.index');
Route::get('/majalah', [MagazineController::class, 'index'])->name('magazine.index'); // <-- RUTE BARU

// Rute Autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Grup Rute Admin
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
});