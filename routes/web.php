<?php

use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/profil', [PublicSiteController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicSiteController::class, 'programs'])->name('programs');
Route::get('/fasilitas', [PublicSiteController::class, 'facilities'])->name('facilities');
Route::get('/prestasi', [PublicSiteController::class, 'achievements'])->name('achievements');
Route::get('/berita', [PublicSiteController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicSiteController::class, 'newsShow'])->name('news.show');
