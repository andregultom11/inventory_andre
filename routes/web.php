<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

// ==================== PUBLIC ROUTES (LUPA PASSWORD SEDERHANA) ====================
Route::middleware('guest')->group(function () {
    // Form lupa password custom
    Route::get('/simple-forgot-password', function () {
        return view('auth.simple-forgot-password');
    })->name('simple.password.request');
    
    // Proses reset password custom
    Route::post('/simple-reset-password', function (Request $request) {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'new_password' => 'required|min:8|confirmed',
        ]);

        // Cari user by email
        $user = \App\Models\User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan dalam sistem!')->withInput();
        }

        // Update password user
        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
    })->name('simple.password.update');
});

// ==================== AUTHENTICATED ROUTES (SEMUA USER LOGIN) ====================
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // ==================== ITEMS ROUTES ====================
    Route::resource('items', ItemController::class)->except(['edit', 'update', 'destroy']);
    Route::post('items/{item}/adjust-stock', [ItemController::class, 'adjustStock'])->name('items.adjust-stock');
    
    // ==================== CATEGORIES ROUTES ====================
    Route::resource('categories', CategoryController::class)->except(['edit', 'update', 'destroy']);
    
    // ==================== REPORTS ROUTES ====================
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock');
    Route::get('reports/transactions', [ReportController::class, 'transactionReport'])->name('reports.transactions');
});

// ==================== SUPER ADMIN ONLY ROUTES ====================
Route::middleware(['auth'])->group(function () {
    // Items management (only super admin)
    Route::get('items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
    Route::put('items/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
    
    // Categories management (only super admin)
    Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

// ==================== ADMIN & SUPER ADMIN ROUTES (USER MANAGEMENT) ====================
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::prefix('user-management')->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])->name('admin.user-management.index');
        Route::get('/{id}/reset-password', [UserManagementController::class, 'showResetForm'])->name('admin.user-management.reset-form');
        Route::post('/{id}/reset-password', [UserManagementController::class, 'resetPassword'])->name('admin.user-management.reset-password');
    });
});

require __DIR__.'/auth.php';