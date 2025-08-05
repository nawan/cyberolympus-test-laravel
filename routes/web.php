<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [App\Http\Controllers\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/customers', [App\Http\Controllers\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/api/customers', [App\Http\Controllers\CustomerController::class, 'getCustomers'])->name('api.customers.index');
    Route::post('/api/customers', [App\Http\Controllers\CustomerController::class, 'store'])->name('api.customers.store');
    Route::put('/api/customers/{id}', [App\Http\Controllers\CustomerController::class, 'update'])->name('api.customers.update');
    Route::get('/api/customers/{id}', [App\Http\Controllers\CustomerController::class, 'show'])->name('api.customers.show');
});
Route::middleware(['auth'])->group(function () {
    Route::prefix('reports')->group(function () {
        Route::get('/', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
        Route::get('/top-products', [App\Http\Controllers\ReportController::class, 'top10ProductsSold'])->name('reports.topProducts');
        Route::get('/top-customers', [App\Http\Controllers\ReportController::class, 'top10CustomersByPurchase'])->name('reports.topCustomers');
        Route::get('/top-agents', [App\Http\Controllers\ReportController::class, 'top10AgentsByCustomerAcquisition'])->name('reports.topAgents');
        // Order List and Detail
        Route::get('/orders', [App\Http\Controllers\ReportController::class, 'listOrders'])->name('reports.orders.list');
        Route::get('/orders/{id}', [App\Http\Controllers\ReportController::class, 'showOrder'])->name('reports.orders.show');
    });
});

