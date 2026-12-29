<?php

use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NewsPostController as AdminNewsPostController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CommodityController;
use App\Http\Controllers\PublicSiteController;
use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\NewsPost;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/profil', [PublicSiteController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicSiteController::class, 'programs'])->name('programs');
Route::get('/fasilitas', [PublicSiteController::class, 'facilities'])->name('facilities');
Route::get('/prestasi', [PublicSiteController::class, 'achievements'])->name('achievements');
Route::get('/berita', [PublicSiteController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicSiteController::class, 'newsShow'])->name('news.show');
Route::get('/komoditas', [CommodityController::class, 'publicIndex'])->name('commodities.index');
Route::get('/komoditas/{slug}', [CommodityController::class, 'publicShow'])->name('commodities.show');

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

        Route::get('/berita', [AdminNewsPostController::class, 'index'])
            ->name('news.index')
            ->can('viewAny', NewsPost::class);
        Route::get('/berita/create', [AdminNewsPostController::class, 'create'])
            ->name('news.create')
            ->can('create', NewsPost::class);
        Route::post('/berita', [AdminNewsPostController::class, 'store'])
            ->name('news.store')
            ->can('create', NewsPost::class);
        Route::get('/berita/{newsPost}/edit', [AdminNewsPostController::class, 'edit'])
            ->name('news.edit')
            ->can('update', 'newsPost');
        Route::put('/berita/{newsPost}', [AdminNewsPostController::class, 'update'])
            ->name('news.update')
            ->can('update', 'newsPost');
        Route::delete('/berita/{newsPost}', [AdminNewsPostController::class, 'destroy'])
            ->name('news.destroy')
            ->can('delete', 'newsPost');

        Route::get('/prestasi', [AchievementController::class, 'index'])
            ->name('achievements.index')
            ->can('viewAny', Achievement::class);
        Route::get('/prestasi/create', [AchievementController::class, 'create'])
            ->name('achievements.create')
            ->can('create', Achievement::class);
        Route::post('/prestasi', [AchievementController::class, 'store'])
            ->name('achievements.store')
            ->can('create', Achievement::class);
        Route::get('/prestasi/{achievement}/edit', [AchievementController::class, 'edit'])
            ->name('achievements.edit')
            ->can('update', 'achievement');
        Route::put('/prestasi/{achievement}', [AchievementController::class, 'update'])
            ->name('achievements.update')
            ->can('update', 'achievement');
        Route::delete('/prestasi/{achievement}', [AchievementController::class, 'destroy'])
            ->name('achievements.destroy')
            ->can('delete', 'achievement');

        Route::get('/pengumuman', [AnnouncementController::class, 'index'])
            ->name('announcements.index')
            ->can('viewAny', Announcement::class);
        Route::get('/pengumuman/create', [AnnouncementController::class, 'create'])
            ->name('announcements.create')
            ->can('create', Announcement::class);
        Route::post('/pengumuman', [AnnouncementController::class, 'store'])
            ->name('announcements.store')
            ->can('create', Announcement::class);
        Route::get('/pengumuman/{announcement}/edit', [AnnouncementController::class, 'edit'])
            ->name('announcements.edit')
            ->can('update', 'announcement');
        Route::put('/pengumuman/{announcement}', [AnnouncementController::class, 'update'])
            ->name('announcements.update')
            ->can('update', 'announcement');
        Route::delete('/pengumuman/{announcement}', [AnnouncementController::class, 'destroy'])
            ->name('announcements.destroy')
            ->can('delete', 'announcement');

        Route::resource('commodities', CommodityController::class)->except(['create', 'show', 'edit']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/pengguna', [UserManagementController::class, 'index'])
            ->name('users.index')
            ->can('viewAny', User::class);
        Route::get('/pengguna/create', [UserManagementController::class, 'create'])
            ->name('users.create')
            ->can('create', User::class);
        Route::post('/pengguna', [UserManagementController::class, 'store'])
            ->name('users.store')
            ->can('create', User::class);
        Route::get('/pengguna/{user}/edit', [UserManagementController::class, 'edit'])
            ->name('users.edit')
            ->can('update', 'user');
        Route::put('/pengguna/{user}', [UserManagementController::class, 'update'])
            ->name('users.update')
            ->can('update', 'user');
        Route::delete('/pengguna/{user}', [UserManagementController::class, 'destroy'])
            ->name('users.destroy')
            ->can('delete', 'user');
    });
});