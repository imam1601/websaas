<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\OpdFrontendController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// 1. Portal Utama (majalengkakab.test)
Route::domain('majalengkakab.test')->group(function () {
    Route::get('/', [PortalController::class, 'index'])->name('portal.index');
    
    // Portal Admin (Superadmin Only)
    Route::middleware(['auth', 'verified', 'role:superadmin'])->prefix('superadmin')->group(function () {
        Route::get('/dashboard', function () {
            return view('superadmin.dashboard');
        })->name('superadmin.dashboard');

        Route::resource('opd', \App\Http\Controllers\Superadmin\OpdController::class)->names('superadmin.opd');
    });

    require __DIR__.'/auth.php';
});

// 2. Web OPD (dkis.majalengkakab.test)
Route::domain('{subdomain}.majalengkakab.test')->middleware('tenant')->group(function () {
    Route::get('/', [OpdFrontendController::class, 'index'])->name('opd.index');
    Route::get('/berita/{slug}', [OpdFrontendController::class, 'showPost'])->name('opd.post.show');
    Route::get('/halaman/{slug}', [OpdFrontendController::class, 'showPage'])->name('opd.page.show');

    // Admin Area for OPD
    Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        Route::resource('posts', PostController::class);
        Route::resource('menus', MenuController::class);
        Route::resource('pages', PageController::class);
        Route::resource('layanan', \App\Http\Controllers\LayananPublikController::class);

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    require __DIR__.'/auth.php';
});

// Fallback for local dev
Route::get('/', function () {
    return redirect()->to('http://majalengkakab.test');
});
