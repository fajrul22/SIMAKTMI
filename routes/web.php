<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Scanner;
use App\Http\Controllers\Employee;
use App\Http\Controllers\Monitoring;
use App\Http\Controllers\Foodcourt;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\ScannerMiddleware;
use App\Http\Middleware\EmployeeMiddleware;
use App\Http\Middleware\FoodcourtMiddleware;
use Illuminate\Support\Facades\Route;

// ─── Auth ─────────────────────────────────────────────────────────────────────
Route::get('/',      [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
Route::post('/login',[AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// ─── Monitoring Center (public – no auth required for control room screen) ────
Route::prefix('monitoring')->name('monitoring.')->group(function () {
    Route::get('/',           [Monitoring\DashboardController::class, 'index'])->name('index');
    Route::get('/dashboard',  [Monitoring\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/manpower',   [Monitoring\DashboardController::class, 'manpower'])->name('manpower');
    Route::get('/foodcourt',  [Monitoring\DashboardController::class, 'foodcourt'])->name('foodcourt');
    Route::get('/gate',       [Monitoring\DashboardController::class, 'gate'])->name('gate');
    Route::get('/visitor',    [Monitoring\DashboardController::class, 'visitor'])->name('visitor');
    Route::get('/api/stats',  [Monitoring\DashboardController::class, 'stats'])->name('api.stats');
});

// ─── Web Admin ────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware([AdminMiddleware::class])->group(function () {
    Route::get('/dashboard',  [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/portal',     [Admin\PortalController::class, 'index'])->name('portal');

    Route::get('employees/template', [Admin\EmployeeController::class, 'template'])->name('employees.template');
    Route::post('employees/import', [Admin\EmployeeController::class, 'import'])->name('employees.import');
    Route::resource('employees',   Admin\EmployeeController::class);
    Route::resource('departments', Admin\DepartmentController::class);
    Route::resource('positions',   Admin\PositionController::class);
    Route::resource('vendors',     Admin\VendorController::class);
    Route::resource('sites',       Admin\SiteController::class);
    Route::resource('foodcourts',  Admin\FoodcourtController::class);
    Route::resource('gates',       Admin\GateController::class);
    Route::resource('visitors',    Admin\VisitorController::class);
    Route::resource('users',       Admin\UserController::class);
    Route::resource('roles',       Admin\RoleController::class);

    // Monitoring
    Route::prefix('monitoring')->name('monitoring.')->group(function () {
        Route::get('/manpower',    [Admin\MonitoringController::class, 'manpower'])->name('manpower');
        Route::get('/foodcourt',   [Admin\MonitoringController::class, 'foodcourt'])->name('foodcourt');
        Route::get('/gate',        [Admin\MonitoringController::class, 'gate'])->name('gate');
        Route::get('/visitor',     [Admin\MonitoringController::class, 'visitor'])->name('visitor');
        Route::get('/no-activity', [Admin\MonitoringController::class, 'noActivity'])->name('no-activity');
    });

    // Reports
    Route::prefix('report')->name('report.')->group(function () {
        Route::get('/daily',     [Admin\ReportController::class, 'daily'])->name('daily');
        Route::get('/monthly',   [Admin\ReportController::class, 'monthly'])->name('monthly');
        Route::get('/foodcourt', [Admin\ReportController::class, 'foodcourt'])->name('foodcourt');
        Route::get('/gate',      [Admin\ReportController::class, 'gate'])->name('gate');
        Route::get('/visitor',   [Admin\ReportController::class, 'visitor'])->name('visitor');
        Route::get('/export-excel/{type}', [Admin\ReportController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export-pdf/{type}',   [Admin\ReportController::class, 'exportPdf'])->name('export.pdf');
    });

    // Settings
    Route::prefix('setting')->name('setting.')->group(function () {
        Route::get('/jam-makan',   [Admin\SettingController::class, 'jamMakan'])->name('jam-makan');
        Route::post('/jam-makan',  [Admin\SettingController::class, 'updateJamMakan'])->name('jam-makan.update');
        Route::get('/jam-scan',    [Admin\SettingController::class, 'jamScan'])->name('jam-scan');
        Route::post('/jam-scan',   [Admin\SettingController::class, 'updateJamScan'])->name('jam-scan.update');
        Route::get('/backup',      [Admin\SettingController::class, 'backup'])->name('backup');
        Route::post('/backup',     [Admin\SettingController::class, 'runBackup'])->name('backup.run');
        Route::get('/backup/{file}/download', [Admin\SettingController::class, 'downloadBackup'])->name('backup.download');
        Route::get('/notification',[Admin\SettingController::class, 'notification'])->name('notification');
        Route::get('/audit-log',   [Admin\SettingController::class, 'auditLog'])->name('audit-log');
    });
});

// ─── Web Kantin / Foodcourt ───────────────────────────────────────────────────
Route::prefix('foodcourt')->name('foodcourt.')->middleware([FoodcourtMiddleware::class])->group(function () {
    Route::get('/',           [Foodcourt\DashboardController::class, 'index'])->name('index');
    Route::get('/dashboard',  [Foodcourt\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/scan',       [Foodcourt\DashboardController::class, 'scan'])->name('scan');
    Route::post('/process',   [Scanner\ScanController::class, 'process'])->name('process');
    Route::get('/offline-data', [Scanner\ScanController::class, 'offlineData'])->name('offline-data');
    Route::post('/sync',      [Scanner\ScanController::class, 'sync'])->name('sync');
});

// ─── Web Scanner (Security Gate) ──────────────────────────────────────────────
Route::prefix('scanner')->name('scanner.')->middleware([ScannerMiddleware::class])->group(function () {
    Route::get('/dashboard',  [Scanner\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/foodcourt',  function() { return redirect()->route('foodcourt.scan'); })->name('foodcourt');
    Route::get('/gate-in',    [Scanner\ScanController::class, 'gateIn'])->name('gate-in');
    Route::get('/gate-out',   [Scanner\ScanController::class, 'gateOut'])->name('gate-out');
    Route::get('/visitor',    [Scanner\ScanController::class, 'visitor'])->name('visitor');
    Route::post('/process',   [Scanner\ScanController::class, 'process'])->name('process');
    Route::post('/visitor/store', [Scanner\ScanController::class, 'storeVisitor'])->name('visitor.store');
    
    // Offline Mode Routes
    Route::get('/offline-data', [Scanner\ScanController::class, 'offlineData'])->name('offline-data');
    Route::post('/sync', [Scanner\ScanController::class, 'sync'])->name('sync');
});

// ─── Web/App Karyawan ─────────────────────────────────────────────────────────
Route::prefix('employee')->name('employee.')->middleware([EmployeeMiddleware::class])->group(function () {
    Route::get('/dashboard',         [Employee\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/qr-code',           [Employee\DashboardController::class, 'qrCode'])->name('qr-code');
    Route::get('/profile',           [Employee\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile',           [Employee\ProfileController::class, 'update'])->name('profile.update');

    Route::get('/history/scan',      [Employee\HistoryController::class, 'scan'])->name('history.scan');
    Route::get('/history/makan',     [Employee\HistoryController::class, 'makan'])->name('history.makan');
    Route::get('/history/gate-out',  [Employee\HistoryController::class, 'gateOut'])->name('history.gate-out');
    Route::get('/notifications',     [Employee\DashboardController::class, 'notifications'])->name('notifications');
    Route::get('/announcements',     [Employee\DashboardController::class, 'announcements'])->name('announcements');
});
