<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\GateController;
use App\Http\Controllers\PlateRecognitionController;
use App\Http\Controllers\AccessLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\WifiPortalController;

/*
|--------------------------------------------------------------------------
| SmartGate Web Routes
|--------------------------------------------------------------------------
*/

// Root redirect
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentication Routes (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetCode'])->name('password.email');

    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset.form');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Logout Route (Authenticated - Always accessible even if password change is pending)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected SmartGate Administrative Routes
// Enforces 'auth', 'must.change.password', 'terms.accepted', and 'prevent.back.history'
Route::middleware(['auth', 'must.change.password', 'terms.accepted', 'prevent.back.history'])->group(function () {

    // First-Login Password Change Interface
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'updatePassword'])->name('password.change.update');

    // First-Time / Versioned Terms and Conditions Acceptance Gate
    Route::get('/terms/accept', [TermsController::class, 'showAcceptance'])->name('terms.accept.show');
    Route::post('/terms/accept', [TermsController::class, 'accept'])->name('terms.accept.store');

    // Dashboard Terms and Conditions Section
    Route::get('/terms-and-conditions', [TermsController::class, 'index'])->name('terms.index');

    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/live-feed', [DashboardController::class, 'liveFeedApi'])->name('dashboard.live-feed');

    // 2. Vehicle Management (CRUD)
    Route::resource('vehicles', VehicleController::class)->except(['show']);
    Route::post('/vehicles/{vehicle}/toggle-status', [VehicleController::class, 'toggleStatus'])->name('vehicles.toggle-status');

    // 3. Gate Management & Hardware Controls
    Route::resource('gates', GateController::class)->except(['show']);
    Route::post('/gates/{gate}/open', [GateController::class, 'open'])->name('gates.open');
    Route::post('/gates/{gate}/close', [GateController::class, 'close'])->name('gates.close');
    Route::post('/gates/{gate}/toggle-status', [GateController::class, 'toggleStatus'])->name('gates.toggle-status');

    // 4. AI Number Plate Recognition & Access Decision
    Route::get('/recognition', [PlateRecognitionController::class, 'index'])->name('recognition.index');
    Route::post('/recognition/process', [PlateRecognitionController::class, 'process'])->name('recognition.process');

    // 5. Access Logs
    Route::get('/access-logs', [AccessLogController::class, 'index'])->name('logs.index');
    Route::get('/access-logs/{accessLog}', [AccessLogController::class, 'show'])->name('logs.show');
    Route::post('/access-logs/{accessLog}/notes', [AccessLogController::class, 'updateNotes'])->name('logs.notes');

    // 6. Reports & Analytics
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
    Route::get('/reports/print', [ReportController::class, 'printReport'])->name('reports.print');
});

// Preserve Wifi Portal routes if previously used
if (class_exists(WifiPortalController::class)) {
    Route::get('/wifi/login', [WifiPortalController::class, 'showLogin'])->name('wifi.login');
    Route::post('/wifi/login', [WifiPortalController::class, 'processLogin'])->name('wifi.authenticate');
    Route::get('/wifi/success', [WifiPortalController::class, 'showSuccess'])->name('wifi.success');
}
