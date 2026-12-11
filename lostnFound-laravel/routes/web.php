<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [ItemController::class, 'katalog'])->name('katalog');
Route::get('/detail/{item?}', [ItemController::class, 'detail'])->name('detail');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');

Route::get('/storage/items/{filename}', function (string $filename) {
    $path = storage_path('app/public/items/' . basename($filename));
    abort_unless(file_exists($path), 404);

    return response()->file($path);
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [ItemController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [ItemController::class, 'create'])->name('laporan.create');
    Route::post('/laporan', [ItemController::class, 'store'])->name('laporan.store');
    Route::get('/laporan/{item}/edit', [ItemController::class, 'edit'])->name('laporan.edit');
    Route::put('/laporan/{item}', [ItemController::class, 'update'])->name('laporan.update');
    Route::patch('/laporan/{item}/selesai', [ItemController::class, 'complete'])->name('laporan.complete');
    Route::delete('/laporan/{item}', [ItemController::class, 'destroy'])->name('laporan.destroy');
    Route::get('/riwayat', [ItemController::class, 'riwayat'])->name('riwayat');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
});
