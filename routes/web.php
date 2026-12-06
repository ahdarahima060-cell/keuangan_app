<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChartOfAccountController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;

// Halaman Utama
Route::get('/', function () {
    return view('welcome');
});

// Route Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route yang WAJIB LOGIN
Route::middleware('auth')->group(function () {
    
    // Hanya Admin
    Route::middleware('admin')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('chart-of-accounts', ChartOfAccountController::class);
        
        // Route Export Excel (Pastikan ada di sini)
        Route::get('/profit-loss/export', [ReportController::class, 'export'])->name('profit-loss.export');
    });

    // Bisa diakses Admin & Staff
    Route::resource('transactions', TransactionController::class);
    Route::get('/profit-loss', [ReportController::class, 'profitLoss'])->name('profit-loss');
});