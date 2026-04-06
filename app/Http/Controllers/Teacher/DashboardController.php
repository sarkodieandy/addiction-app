<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use App\Services\DashboardExperienceService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService,
        protected DashboardExperienceService $experience
    ) {
    }

    public function index(Request $request): View
    {
        $period = $this->resolvePeriod($request);

        return view('teachers.dashboard', [
            'summary' => $this->dashboardService->teacherSummary($request->user(), $period),
            'period' => $period,
            'widgetOrder' => $this->experience->widgetOrder($request->user(), 'dashboard.teacher'),
            'savedViews' => $this->experience->savedViews($request->user(), 'dashboard.teacher'),
            'viewContext' => 'dashboard.teacher',
            'title' => 'Teacher Dashboard',
            'breadcrumbs' => ['Teacher', 'Dashboard'],
        ]);
    }

    protected function resolvePeriod(Request $request): string
    {
        $period = $request->string('period')->toString();

        return in_array($period, ['7d', '30d', '90d', 'term'], true) ? $period : '30d';
    }
}
