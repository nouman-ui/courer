<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\ShipmentController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. PUBLIC ROUTES (Accessible by everyone: Guests, Customers, & Admins)
// =========================================================================
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Route::get('/dashboard', function () {
//     $branches = DB::table('branches')->get();
//     $shipments = DB::table('shipments')->get();

//     return view('dashboard.index', [
//         'branches' => $branches,
//         'shipments' => $shipments
//     ]);
// });


// Google Authentication Routes
Route::get('auth/google', [SocialLoginController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [SocialLoginController::class, 'handleGoogleCallback']);

// Tracking Panel (Must remain public so your customers can track packages)
Route::get('/track', [ShipmentController::class, 'trackForm'])->name('shipments.track_form');
Route::post('/track', [ShipmentController::class, 'track'])->name('shipments.track');
Route::get('/track/search', [ShipmentController::class, 'track'])->name('public.track.search');
Route::get('/track/status', [ShipmentController::class, 'track'])->name('shipments.track_status');

// 2. GUEST AUTH ROUTES (Users must NOT be logged in to see these)
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
});

// 3. AUTHENTICATED ROUTES (Users MUST be logged in to see these)
Route::middleware(['auth'])->group(function () {

    // General Session & Dashboard
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shipment Creation & Basic Management
    Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create');
    Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');

    // Shipment Actions (Viewing details & downloading receipts/labels)
    Route::get('/shipments/{id}', [ShipmentController::class, 'show'])->name('shipments.show');
    Route::get('/shipments/{id}/waybill', [ShipmentController::class, 'downloadWaybill'])->name('shipments.waybill');

    // Profile / Account Settings Modules
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::patch('/shipments/{id}/status', [ShipmentController::class, 'updateStatus'])->name('shipments.updateStatus');

    // =====================================================================
    // 4. ADMIN ONLY CONTROL PANEL (Restricted operational controls)
    // =====================================================================
    Route::middleware(['admin'])->group(function () {

        // Agent Management Modules
        Route::get('/agents', [AgentController::class, 'index'])->name('agents.index');
        Route::post('/agents', [AgentController::class, 'store'])->name('agents.store');

        // Branch/Hub Management Modules
        Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
        Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');

        // Business Intelligence Analytics & Reports
        Route::get('/reports/download', [ReportController::class, 'download'])->name('reports.download');

        // Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
});
