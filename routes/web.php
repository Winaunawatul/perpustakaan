<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DashboardController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Halaman utama
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // AJAX pencarian buku
    Route::get('/books/search', [BukuController::class, 'search'])
        ->name('books.search');

    // AJAX pengecekan kode buku realtime
    Route::get('/books/cek-kode', [BukuController::class, 'cekKode'])
        ->name('books.cek-kode');

    // AJAX pencarian anggota
    Route::get('/members/search', [MemberController::class, 'search'])
        ->name('members.search');

    // AJAX pengecekan NIS/NIM
    Route::get('/members/cek-nis', [MemberController::class, 'cekNis'])
        ->name('members.cek-nis');

    // Route Resource Buku
    Route::resource('books', BukuController::class);

    // Route Resource Anggota
    Route::resource('members', MemberController::class);

    // Route Resource Peminjaman
    Route::resource('loans', LoanController::class)
        ->only(['index', 'create', 'store']);

    // Route Pengembalian Buku
    Route::patch('loans/{loan}/kembalikan', [LoanController::class, 'kembalikan'])
        ->name('loans.kembalikan');

    // Profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Route autentikasi
require __DIR__.'/auth.php';
