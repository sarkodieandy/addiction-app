<?php

use App\Services\AttendanceService;
use App\Services\DashboardService;
use App\Services\FinanceService;
use App\Services\ResultService;
use App\Services\StudentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth.basic')->prefix('v1')->group(function () {
    Route::get('dashboard/summary', function (Request $request, DashboardService $dashboardService) {
        $user = $request->user();

        return response()->json(
            $user->hasRole('Teacher')
                ? $dashboardService->teacherSummary($user)
                : ($user->hasRole('Parent')
                    ? $dashboardService->parentSummary($user)
                    : ($user->hasRole('Student')
                        ? $dashboardService->studentSummary($user)
                        : $dashboardService->adminSummary()))
        );
    });

    Route::get('students', fn (Request $request, StudentService $studentService) => response()->json($studentService->paginate($request->all(), 50)));
    Route::get('payments', fn (Request $request, FinanceService $financeService) => response()->json($financeService->paymentsPaginated($request->all(), 50)));
    Route::get('attendance-summary', fn (Request $request, AttendanceService $attendanceService) => response()->json($attendanceService->summary($request->string('date')->value())));
    Route::get('report-cards/{student}/{exam}', fn (\App\Models\Student $student, \App\Models\Exam $exam, ResultService $resultService) => response()->json($resultService->reportCard($student, $exam)));
});
