<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Home (Beranda)
Route::get('/', [PageController::class, 'home'])->name('home');

// Tentang
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');

// Explore Hub
Route::get('/explore', [PageController::class, 'exploreIndex'])->name('explore.index');

// Explore Category (wisata-alam, kuliner, budaya, sejarah)
Route::get('/explore/{category}', [PageController::class, 'exploreCategory'])->name('explore.category');

// Explore Detail
Route::get('/explore/{category}/{slug}', [PageController::class, 'exploreDetail'])->name('explore.detail');

// Berita (News)
Route::get('/berita', [PageController::class, 'beritaIndex'])->name('berita.index');
Route::get('/berita/{slug}', [PageController::class, 'beritaShow'])->name('berita.show');

// Admin
Route::get('/admin', [PageController::class, 'adminDashboard'])->name('admin.dashboard');
