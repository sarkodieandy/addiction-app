<?php

use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Teacher\DashboardController;
use App\Http\Controllers\Teacher\ResultController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'user.active', 'session.version', 'password.changed', 'role:Teacher'])
    ->prefix('teacher')
    ->as('teacher.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('attendance/take', [AttendanceController::class, 'create'])->name('attendance.create');
        Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('results', [ResultController::class, 'index'])->name('results.index');
        Route::get('results/create', [ResultController::class, 'create'])->name('results.create');
        Route::post('results', [ResultController::class, 'store'])->name('results.store');
    });
