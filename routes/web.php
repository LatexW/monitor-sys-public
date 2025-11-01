<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\InactivityController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserManagementController as AdminUserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/dashboard', [\App\Http\Controllers\ItemController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Inactivity endpoints (authenticated users)
    Route::post('/api/inactivity/heartbeat', [InactivityController::class, 'heartbeat'])->name('inactivity.heartbeat');
    Route::post('/api/inactivity/check', [InactivityController::class, 'check'])->name('inactivity.check');
    Route::get('/api/inactivity/settings', [InactivityController::class, 'settings'])->name('inactivity.settings');

    // Items CRUD for users
    Route::resource('items', \App\Http\Controllers\ItemController::class)->only(['index','create','store','edit','update','destroy'])
        ->names([
            'index' => 'items.index',
            'create' => 'items.create',
            'store' => 'items.store',
            'edit' => 'items.edit',
            'update' => 'items.update',
            'destroy' => 'items.destroy',
        ]);
});

require __DIR__.'/auth.php';

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Activity Logs
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/activity-logs/export', [ActivityLogController::class, 'export'])->name('activity-logs.export');
    
    // User Management
    Route::resource('users', AdminUserManagementController::class);
    
    // Reports
    Route::get('/reports', [\App\Http\Controllers\Admin\ReportsController::class, 'index'])->name('reports.index');
    Route::get('/reports/activity', [\App\Http\Controllers\Admin\ReportsController::class, 'activityReport'])->name('reports.activity');
    Route::get('/reports/penalty', [\App\Http\Controllers\Admin\ReportsController::class, 'penaltyReport'])->name('reports.penalty');
    Route::get('/reports/idle-session', [\App\Http\Controllers\Admin\ReportsController::class, 'idleSessionReport'])->name('reports.idle-session');

    // User Files
    Route::prefix('users/{user}')->group(function () {
        Route::get('/files', [\App\Http\Controllers\Admin\FileController::class, 'index'])->name('users.files.index');
        Route::post('/files', [\App\Http\Controllers\Admin\FileController::class, 'store'])->name('users.files.store');
        Route::get('/files/{file}/download', [\App\Http\Controllers\Admin\FileController::class, 'download'])->name('users.files.download');
        Route::delete('/files/{file}', [\App\Http\Controllers\Admin\FileController::class, 'destroy'])->name('users.files.destroy');
    });

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::get('/settings/{setting}/edit', [\App\Http\Controllers\Admin\SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings/{setting}', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
});
