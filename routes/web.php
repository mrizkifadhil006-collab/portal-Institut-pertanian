<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsPostController as AdminNewsPostController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicSiteController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/profil', [PublicSiteController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicSiteController::class, 'programs'])->name('programs');
Route::get('/fasilitas', [PublicSiteController::class, 'facilities'])->name('facilities');
Route::get('/prestasi', [PublicSiteController::class, 'achievements'])->name('achievements');
Route::get('/berita', [PublicSiteController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicSiteController::class, 'newsShow'])->name('news.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::middleware('role:admin,editor')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/berita', [AdminNewsPostController::class, 'index'])->name('news.index');
        Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/pengguna', [UserManagementController::class, 'index'])
            ->name('users.index')
            ->can('viewAny', User::class);
    });
});
