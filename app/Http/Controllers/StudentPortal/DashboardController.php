<?php

namespace App\Http\Controllers\StudentPortal;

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

        return view('parents.student-overview', [
            'summary' => $this->dashboardService->studentSummary($request->user(), $period),
            'period' => $period,
            'widgetOrder' => $this->experience->widgetOrder($request->user(), 'dashboard.student'),
            'savedViews' => $this->experience->savedViews($request->user(), 'dashboard.student'),
            'viewContext' => 'dashboard.student',
            'title' => 'Student Portal',
            'breadcrumbs' => ['Student', 'Dashboard'],
        ]);
    }

    protected function resolvePeriod(Request $request): string
    {
        $period = $request->string('period')->toString();

        return in_array($period, ['7d', '30d', '90d', 'term'], true) ? $period : '30d';
    }
}
