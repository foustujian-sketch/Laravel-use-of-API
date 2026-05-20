<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/api/chart-data', [DashboardController::class, 'getChartData']); 

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');

    // Hanya Admin dan Staff yang bisa manipulasi Inventory
    Route::middleware(['role:Super Admin,Staff'])->group(function () {
        Route::post('/inventory/add', [InventoryController::class, 'store']);
        Route::delete('/inventory/delete/{id}', [InventoryController::class, 'destroy']);
    });

    // Izinkan Super Admin, Data Analyst, dan Executive melihat Analytics
    Route::middleware(['role:Super Admin,Data Analyst,Executive'])->group(function () {
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    });
});