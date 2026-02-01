<?php

use App\Http\Controllers\AdminPriceController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PriceBoardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('board');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/board', [PriceBoardController::class, 'index'])->name('board');
    Route::get('/prices/data', [PriceBoardController::class, 'data'])->name('prices.data');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/prices', [AdminPriceController::class, 'index'])->name('prices.index');
    Route::post('/prices', [AdminPriceController::class, 'store'])->name('prices.store');
    Route::put('/prices/{price}', [AdminPriceController::class, 'update'])->name('prices.update');
    Route::delete('/prices/{price}', [AdminPriceController::class, 'destroy'])->name('prices.destroy');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}/password', [AdminUserController::class, 'updatePassword'])->name('users.password');
});
