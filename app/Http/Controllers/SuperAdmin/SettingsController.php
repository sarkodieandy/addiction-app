<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\SaveSettingsRequest;
use App\Services\SuperAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(
        protected SuperAdminService $superAdmin
    ) {
    }

    public function index(): View
    {
        return view('superadmin.settings.index', [
            'settings' => $this->superAdmin->settingsByGroup(),
            'title' => 'System Settings',
            'breadcrumbs' => ['Super Admin', 'Settings'],
        ]);
    }

    public function store(SaveSettingsRequest $request): RedirectResponse
    {
        $this->superAdmin->saveSettings(
            $request->string('group')->toString(),
            $request->validated('items', []),
            $request->user()
        );

        return back()->with('status', 'Settings saved successfully.');
    }
}
