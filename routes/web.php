<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroomingProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\MyAttendanceController;
use App\Http\Controllers\OperationalItemController;
use App\Http\Controllers\OperationalUsageController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin,kapster')
        ->name('dashboard');

    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');

    // Akses bersama Admin & Kapster: daftar barang operasional dan pencatatan pemakaian
    Route::get('/operational-items', [OperationalUsageController::class, 'items'])->name('operational-items.browse');
    Route::get('/operational-usage', [OperationalUsageController::class, 'index'])->name('operational-usage.index');
    Route::post('/operational-usage', [OperationalUsageController::class, 'store'])->name('operational-usage.store');

    // Area Kapster
    Route::middleware('role:kapster')->group(function () {
        Route::get('/my-attendance', [MyAttendanceController::class, 'index'])->name('my-attendance.index');
        Route::post('/my-attendance/check-in', [MyAttendanceController::class, 'checkIn'])->name('my-attendance.check-in');
        Route::post('/my-attendance/check-out', [MyAttendanceController::class, 'checkOut'])->name('my-attendance.check-out');
    });

    // Area Admin / Supervisor
    Route::middleware('role:admin')->group(function () {
        Route::get('/master-data', [MasterDataController::class, 'index'])->name('master-data.index');

        Route::prefix('master-data')->group(function () {
            Route::resource('operational-items', OperationalItemController::class)
                ->except(['show'])
                ->parameters(['operational-items' => 'product']);
            Route::resource('grooming-products', GroomingProductController::class)
                ->except(['show'])
                ->parameters(['grooming-products' => 'product']);
            Route::resource('suppliers', SupplierController::class)->except(['show']);
            Route::resource('staff', StaffController::class)->except(['show']);
        });

        Route::get('/procurements', [ProcurementController::class, 'index'])->name('procurements.index');
        Route::get('/procurements/create', [ProcurementController::class, 'create'])->name('procurements.create');
        Route::post('/procurements', [ProcurementController::class, 'store'])->name('procurements.store');
        Route::get('/procurements/{procurement}', [ProcurementController::class, 'show'])->name('procurements.show');
        Route::get('/procurements/{procurement}/receive', [ProcurementController::class, 'receiveForm'])->name('procurements.receive.form');
        Route::post('/procurements/{procurement}/receive', [ProcurementController::class, 'receive'])->name('procurements.receive');

        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/movements', [InventoryController::class, 'movements'])->name('inventory.movements');
        Route::get('/inventory/{product}', [InventoryController::class, 'show'])->name('inventory.show');

        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
        Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
        Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');

        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/attendance/history', [AttendanceController::class, 'history'])->name('attendance.history');
        Route::get('/attendance/{attendance}', [AttendanceController::class, 'show'])->name('attendance.show');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/stock', [ReportController::class, 'stock'])->name('reports.stock');
        Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
        Route::get('/reports/stock/pdf', [ReportController::class, 'stockPdf'])->name('reports.stock.pdf');
        Route::get('/reports/sales/pdf', [ReportController::class, 'salesPdf'])->name('reports.sales.pdf');
        Route::get('/reports/attendance/pdf', [ReportController::class, 'attendancePdf'])->name('reports.attendance.pdf');
    });
});
