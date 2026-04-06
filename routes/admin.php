<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\FeeController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StudentImportController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'user.active', 'session.version', 'password.changed', 'role:Super Admin|Admin|Accountant'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        Route::resource('students', StudentController::class);
        Route::get('student-import', [StudentImportController::class, 'create'])->name('students.import.create');
        Route::post('student-import', [StudentImportController::class, 'store'])->name('students.import.store');
        Route::post('students/{student}/promote', [StudentController::class, 'promote'])->name('students.promote');

        Route::resource('classes', SchoolClassController::class)->parameters(['classes' => 'schoolClass']);
        Route::resource('subjects', SubjectController::class)->except(['show']);
        Route::put('subjects/{subject}/assign-teacher', [SubjectController::class, 'assignTeacher'])->name('subjects.assign-teacher');

        Route::resource('fees', FeeController::class)->except(['show', 'destroy']);
        Route::get('fee-bills', [FeeController::class, 'bills'])->name('fees.bills');

        Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store']);
        Route::get('debtors', [PaymentController::class, 'debtors'])->name('payments.debtors');

        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('attendance/reports', [AttendanceController::class, 'reports'])->name('attendance.reports');
        Route::get('attendance/export', [AttendanceController::class, 'export'])->name('attendance.export');

        Route::resource('exams', ExamController::class)->except(['show', 'destroy']);
        Route::get('results', [ResultController::class, 'index'])->name('results.index');
        Route::get('results/create', [ResultController::class, 'create'])->name('results.create');
        Route::post('results', [ResultController::class, 'store'])->name('results.store');
        Route::put('results/{result}', [ResultController::class, 'update'])->name('results.update');

        Route::resource('announcements', AnnouncementController::class)->except(['show', 'destroy']);

        Route::get('receipts/{payment}', [ReportController::class, 'receipt'])->name('reports.receipt');
        Route::get('report-cards/{student}/{exam}', [ReportController::class, 'reportCard'])->name('reports.report-card');
    });
