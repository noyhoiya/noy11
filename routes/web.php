<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VaultController;
use App\Http\Controllers\CashRequestController;
use App\Http\Controllers\VaultMovementController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Cash Requests
    Route::resource('cash-requests', CashRequestController::class);
    Route::post('/cash-requests/{id}/approve', [CashRequestController::class, 'approve']);
    Route::post('/cash-requests/{id}/reject', [CashRequestController::class, 'reject']);
    
    // Vault Movements
    Route::resource('vault-movements', VaultMovementController::class);
    Route::post('/vault-movements/{id}/post', [VaultMovementController::class, 'postMovement']);
    
    // Vaults Management
    Route::resource('vaults', VaultController::class);
    Route::get('/vaults/{id}/balance', [VaultController::class, 'getBalance']);
    
    // User Management (Admin only)
    Route::middleware(['role:ADMIN,MAIN_VAULT'])->group(function () {
        Route::resource('users', UserController::class);
    });
    
    // Reports
    Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');
    Route::get('/reports/cash-flow', [DashboardController::class, 'cashFlowReport']);
    
    // ER Diagram & Process Diagrams
    Route::get('/er-diagram', function () {
        return view('diagrams.er-diagram');
    })->name('er-diagram');
    
    Route::get('/process-diagram', function () {
        return view('diagrams.process-diagram');
    })->name('process-diagram');
});