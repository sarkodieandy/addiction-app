<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Services\DashboardExperienceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService,
        protected DashboardExperienceService $experience
    ) {
    }

    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->roles()->exists()) {
            return redirect()->to($user->dashboardRoute());
        }

        return view('dashboard.home', [
            'title' => 'Dashboard',
            'breadcrumbs' => ['Dashboard'],
        ]);
    }

    public function admin(Request $request): View
    {
        $period = $this->resolvePeriod($request);

        if ($request->user()->hasRole('Accountant') && ! $request->user()->hasAnyRole(['Super Admin', 'Admin'])) {
            return view('dashboard.accountant', [
                'summary' => $this->dashboardService->accountantSummary($period),
                'period' => $period,
                'widgetOrder' => $this->experience->widgetOrder($request->user(), 'dashboard.accountant'),
                'savedViews' => $this->experience->savedViews($request->user(), 'dashboard.accountant'),
                'viewContext' => 'dashboard.accountant',
                'title' => 'Accountant Dashboard',
                'breadcrumbs' => ['Finance', 'Dashboard'],
            ]);
        }

        return view('dashboard.index', [
            'summary' => $this->dashboardService->adminSummary($period),
            'period' => $period,
            'widgetOrder' => $this->experience->widgetOrder($request->user(), 'dashboard.admin'),
            'savedViews' => $this->experience->savedViews($request->user(), 'dashboard.admin'),
            'viewContext' => 'dashboard.admin',
            'title' => 'Admin Dashboard',
            'breadcrumbs' => ['Dashboard'],
        ]);
    }

    protected function resolvePeriod(Request $request): string
    {
        $period = $request->string('period')->toString();

        return in_array($period, ['7d', '30d', '90d', 'term'], true) ? $period : '30d';
    }
}
