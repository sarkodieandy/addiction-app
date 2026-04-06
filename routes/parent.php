<?php

use App\Http\Controllers\ParentPortal\DashboardController;
use App\Http\Controllers\ParentPortal\ContactRequestController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'user.active', 'session.version', 'password.changed', 'role:Parent'])
    ->prefix('parent')
    ->as('parent.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('report-cards/{student}/{exam}', [ReportController::class, 'parentReportCard'])->name('reports.report-card');
        Route::post('contact-requests', [ContactRequestController::class, 'store'])->name('contact-requests.store');
    });
