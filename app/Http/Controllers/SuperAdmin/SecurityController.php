<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\SaveSettingsRequest;
use App\Services\SuperAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SecurityController extends Controller
{
    public function __construct(
        protected SuperAdminService $superAdmin
    ) {
    }

    public function index(): View
    {
        $dashboard = $this->superAdmin->dashboardSummary();

        return view('superadmin.security.index', [
            'securityStats' => $dashboard['stats'],
            'securityAlerts' => $dashboard['security_alerts'],
            'settings' => $this->superAdmin->settingsByGroup()->get('security', collect()),
            'title' => 'Security Center',
            'breadcrumbs' => ['Super Admin', 'Security'],
        ]);
    }

    public function store(SaveSettingsRequest $request): RedirectResponse
    {
        $this->superAdmin->saveSettings('security', $request->validated('items', []), $request->user());

        return back()->with('status', 'Security policies updated.');
    }
}
