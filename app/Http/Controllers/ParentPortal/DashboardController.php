<?php

namespace App\Http\Controllers\ParentPortal;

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

        return view('parents.dashboard', [
            'summary' => $this->dashboardService->parentSummary($request->user(), $period),
            'period' => $period,
            'widgetOrder' => $this->experience->widgetOrder($request->user(), 'dashboard.parent'),
            'savedViews' => $this->experience->savedViews($request->user(), 'dashboard.parent'),
            'viewContext' => 'dashboard.parent',
            'title' => 'Parent Portal',
            'breadcrumbs' => ['Parent', 'Dashboard'],
        ]);
    }

    protected function resolvePeriod(Request $request): string
    {
        $period = $request->string('period')->toString();

        return in_array($period, ['7d', '30d', '90d', 'term'], true) ? $period : '30d';
    }
}
