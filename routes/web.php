<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KonsultasiController as AdminKonsultasiController;
use App\Http\Controllers\User\KonsultasiController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// =====================================================
// HALAMAN UTAMA WEBSITE
// =====================================================

Route::get('/', function () {
    return view('welcome');
})->name('home');


// =====================================================
// REDIRECT DASHBOARD BERDASARKAN ROLE
// =====================================================

Route::get('/dashboard', function () {

    $user = auth()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'user') {
        return redirect()->route('user.dashboard');
    }

    abort(403, 'Role akun tidak dikenali.');

})->middleware('auth')->name('dashboard');


// =====================================================
// PENGATURAN PROFIL BERSAMA
// ADMIN DAN USER
// =====================================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');

});


// =====================================================
// HALAMAN KHUSUS ADMINISTRATOR
// =====================================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [
            DashboardController::class,
            'index'
        ])->name('dashboard');


        // Kelola Data Gejala
        Route::resource(
            'gejala',
            \App\Http\Controllers\Admin\GejalaController::class
        )->except(['show']);


        // Kelola Data Kesimpulan
        Route::resource(
            'kesimpulan',
            \App\Http\Controllers\Admin\KesimpulanController::class
        )->except(['show']);


        // Kelola Data Aturan
        Route::resource(
            'aturan',
            \App\Http\Controllers\Admin\AturanController::class
        )->except(['show']);


        // Data Konsultasi
        Route::get('/konsultasi', [
            AdminKonsultasiController::class,
            'index'
        ])->name('konsultasi.index');


        // Detail Konsultasi
        Route::get('/konsultasi/{id}', [
            AdminKonsultasiController::class,
            'show'
        ])
        ->whereNumber('id')
        ->name('konsultasi.show');


        // Daftar Pengguna
        Route::get('/users', [
            UserController::class,
            'index'
        ])->name('users.index');


        // Detail Pengguna
        Route::get('/users/{user}', [
            UserController::class,
            'show'
        ])->name('users.show');


        // Edit Pengguna
        Route::get('/users/{user}/edit', [
            UserController::class,
            'edit'
        ])->name('users.edit');


        // Update Pengguna
        Route::put('/users/{user}', [
            UserController::class,
            'update'
        ])->name('users.update');

    });


// =====================================================
// HALAMAN KHUSUS USER
// =====================================================

Route::middleware(['auth'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        // Dashboard User
        Route::get('/dashboard', [
            \App\Http\Controllers\User\DashboardController::class,
            'index'
        ])->name('dashboard');


        // Form Konsultasi
        Route::get('/konsultasi', [
            KonsultasiController::class,
            'create'
        ])->name('konsultasi.create');


        // Proses Konsultasi
        Route::post('/konsultasi', [
            KonsultasiController::class,
            'store'
        ])->name('konsultasi.store');


        // Riwayat Konsultasi
        Route::get('/riwayat', [
            KonsultasiController::class,
            'riwayat'
        ])->name('konsultasi.riwayat');


        // Detail Riwayat Konsultasi
        Route::get('/riwayat/{id}', [
            KonsultasiController::class,
            'detail'
        ])
        ->whereNumber('id')
        ->name('konsultasi.detail');

    });

require __DIR__.'/auth.php';
