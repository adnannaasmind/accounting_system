<?php

use App\Http\Controllers\AccountTransferController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LedgerEntryController;
use Illuminate\Support\Facades\Route;

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Account Transfer Routes
    Route::prefix('transfers')->name('transfers.')->group(function () {
        Route::get('/create', [AccountTransferController::class, 'create'])->name('create');
        Route::post('/', [AccountTransferController::class, 'store'])->name('store');
        Route::get('/', [AccountTransferController::class, 'index'])->name('index');
    });

    // Ledger Entry Routes
    Route::prefix('ledger')->name('ledger.')->group(function () {
        Route::get('/', [LedgerEntryController::class, 'index'])->name('index');
        Route::post('/{id}/reverse', [LedgerEntryController::class, 'reverse'])->name('reverse');
    });
});
