<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\User;

// ========================
// Halaman utama → redirect ke login
// ========================
Route::get('/', function () {
    return redirect()->route('login');
});

// ========================
// Route Breeze (Login, Register, dll)
// ========================
require __DIR__ . '/auth.php';

// ========================
// Redirect setelah login (berdasarkan role)
// ========================
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.dashboard');
})->middleware('auth')->name('dashboard');

// ========================
// Route Admin
// ========================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])
            ->name('dashboard');

        // Manajemen Buku
        Route::resource('books', Admin\BookController::class);

        // Manajemen User
        Route::resource('users', Admin\UserController::class)
            ->only(['index', 'show', 'destroy']);

        // Manajemen Peminjaman
        Route::get('/borrowings', [Admin\BorrowingController::class, 'index'])
            ->name('borrowings.index');
        Route::patch('/borrowings/{borrowing}/return', [Admin\BorrowingController::class, 'returnBook'])
            ->name('borrowings.return');
    });

// ========================
// Route User
// ========================
Route::prefix('user')
    ->name('user.')
    ->middleware(['auth', 'role:user'])
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [User\DashboardController::class, 'index'])
            ->name('dashboard');

        // Katalog Buku
        Route::resource('books', User\BookController::class)
            ->only(['index', 'show']);

        // Peminjaman
        Route::post('/books/{book}/borrow', [User\BorrowingController::class, 'store'])
            ->name('borrowings.store');
        Route::resource('borrowings', User\BorrowingController::class)
            ->only(['index', 'show']);
    });
