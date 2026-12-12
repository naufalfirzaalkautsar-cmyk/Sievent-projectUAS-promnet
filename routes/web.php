<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KatalogEventController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DataPendaftaranController;

// ===== POV PENGUNJUNG ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');

// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.event.index');
})->middleware('auth')->name('dashboard');

// ===== KATALOG EVENT (wajib login) ===== //
Route::middleware('auth')->group(function () {
    Route::get('/event', [KatalogEventController::class, 'index'])->name('user.event.index');
    Route::get('/event/{event}', [KatalogEventController::class, 'show'])->name('user.event.show');
});


// ===== PENDAFTARAN EVENT (login + role user) ===== //
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/event-saya', [PendaftaranController::class, 'index'])->name('user.event.saya');
    Route::post('/event/{event}/daftar', [PendaftaranController::class, 'store'])->name('user.event.daftar');
    Route::delete('/event/{event}/batal', [PendaftaranController::class, 'destroy'])->name('user.event.batal');
});

// ===== PROFIL (bawaan Breeze) ===== //
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== POV ADMIN (wajib login DAN role admin) ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('event', EventController::class);                  // sekarang termasuk show
    Route::resource('kategori', KategoriController::class)->except('show');

    Route::get('/pendaftaran', [DataPendaftaranController::class, 'index'])->name('pendaftaran.index');
});

require __DIR__ . '/auth.php';