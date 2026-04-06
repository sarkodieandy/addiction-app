<?php

use App\Http\Controllers\Auth\ForcePasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardPreferenceController;
use App\Http\Controllers\SavedTableViewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SuperAdmin\ImpersonationController;
use App\Http\Controllers\UserNotificationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('dashboard', DashboardController::class)
    ->middleware(['auth', 'user.active', 'session.version', 'password.changed'])
    ->name('dashboard');

Route::get('force-password-reset', [ForcePasswordResetController::class, 'edit'])
    ->middleware('auth')
    ->name('password.force.edit');

Route::put('force-password-reset', [ForcePasswordResetController::class, 'update'])
    ->middleware('auth')
    ->name('password.force.update');

Route::view('profile', 'profile')
    ->middleware(['auth', 'user.active', 'session.version'])
    ->name('profile');

Route::post('impersonation/stop', [ImpersonationController::class, 'stop'])
    ->middleware(['auth', 'session.version'])
    ->name('superadmin.impersonation.stop');

Route::middleware(['auth', 'user.active', 'session.version'])->group(function () {
    Route::get('search', SearchController::class)->name('search.index');

    Route::post('dashboard/preferences/widgets', [DashboardPreferenceController::class, 'storeWidgetOrder'])
        ->name('dashboard.preferences.widgets');

    Route::post('saved-views', [SavedTableViewController::class, 'store'])->name('saved-views.store');
    Route::delete('saved-views/{savedTableView}', [SavedTableViewController::class, 'destroy'])->name('saved-views.destroy');

    Route::post('notifications/read-all', [UserNotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('notifications/{userNotification}/read', [UserNotificationController::class, 'markRead'])->name('notifications.read');
});

require __DIR__.'/auth.php';
