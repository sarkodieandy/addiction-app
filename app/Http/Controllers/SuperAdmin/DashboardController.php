<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\SuperAdminService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected SuperAdminService $superAdmin
    ) {
    }

    public function index(): View
    {
        return view('superadmin.dashboard', [
            'summary' => $this->superAdmin->dashboardSummary(),
            'title' => 'Super Admin Control Center',
            'breadcrumbs' => ['Super Admin', 'Dashboard'],
        ]);
    }
}
