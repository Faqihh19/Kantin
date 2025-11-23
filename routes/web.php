<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\Cashier\ActivityLogController as CashierActivityLogController;
use App\Http\Controllers\Cashier\ReportController as CashierReportController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/order', [LandingController::class, 'orderPage'])->name('order');
Route::get('/menus/data', [LandingController::class, 'menus'])->name('menus.data');

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{code}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/orders/{code}/qris', [OrderController::class, 'qris'])->name('orders.qris');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('menus', AdminMenuController::class)->except(['show', 'create', 'edit']);
    Route::get('logs', [ActivityLogController::class, 'index'])->name('logs.index');
});

Route::middleware(['auth', 'role:cashier'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/', [CashierController::class, 'index'])->name('index');
    Route::get('/orders/{order}', [CashierController::class, 'detail'])->name('orders.detail');
    Route::post('/orders/{order}/pay', [CashierController::class, 'confirmPayment'])->name('orders.pay');
    Route::get('/reports', [CashierReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/print', [CashierReportController::class, 'print'])->name('reports.print');
    Route::get('/reports/orders/{order}/receipt', [CashierReportController::class, 'receipt'])->name('reports.receipt');
    Route::get('/logs', [CashierActivityLogController::class, 'index'])->name('logs.index');
});
