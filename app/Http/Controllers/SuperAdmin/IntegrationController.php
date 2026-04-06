<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\CreateApiKeyRequest;
use App\Http\Requests\SuperAdmin\SaveSettingsRequest;
use App\Models\ApiKey;
use App\Services\SuperAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IntegrationController extends Controller
{
    public function __construct(
        protected SuperAdminService $superAdmin
    ) {
    }

    public function index(): View
    {
        return view('superadmin.integrations.index', [
            'apiKeys' => $this->superAdmin->apiKeysPaginated(),
            'settings' => $this->superAdmin->settingsByGroup()->get('integrations', collect()),
            'title' => 'Integrations & API Keys',
            'breadcrumbs' => ['Super Admin', 'Integrations'],
        ]);
    }

    public function storeApiKey(CreateApiKeyRequest $request): RedirectResponse
    {
        $abilities = collect(explode(',', $request->string('abilities')->toString()))
            ->map(fn (string $ability) => trim($ability))
            ->filter()
            ->values()
            ->all();

        $apiKeyData = $this->superAdmin->createApiKey([
            'name' => $request->string('name')->toString(),
            'abilities' => $abilities,
            'expires_at' => $request->input('expires_at'),
        ], $request->user());

        return back()
            ->with('status', 'API key created successfully.')
            ->with('new_api_key', $apiKeyData['plain_text']);
    }

    public function revokeApiKey(ApiKey $apiKey): RedirectResponse
    {
        $this->superAdmin->revokeApiKey($apiKey, auth()->user());

        return back()->with('status', 'API key revoked.');
    }

    public function saveIntegrationSettings(SaveSettingsRequest $request): RedirectResponse
    {
        $this->superAdmin->saveSettings('integrations', $request->validated('items', []), $request->user());

        return back()->with('status', 'Integration settings updated.');
    }
}
