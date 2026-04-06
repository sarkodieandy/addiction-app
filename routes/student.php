<?php

use App\Http\Controllers\StudentPortal\DashboardController;
use App\Http\Controllers\StudentPortal\GoalController;
use App\Http\Controllers\StudentPortal\PlannerController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'user.active', 'session.version', 'password.changed', 'role:Student'])
    ->prefix('student')
    ->as('student.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('report-cards/{exam}', [ReportController::class, 'studentReportCard'])->name('reports.report-card');
        Route::post('goals', [GoalController::class, 'upsert'])->name('goals.upsert');
        Route::post('planner', [PlannerController::class, 'store'])->name('planner.store');
        Route::put('planner/{plannerItem}', [PlannerController::class, 'update'])->name('planner.update');
        Route::delete('planner/{plannerItem}', [PlannerController::class, 'destroy'])->name('planner.destroy');
    });
