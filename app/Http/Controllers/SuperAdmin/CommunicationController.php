<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\CreateCommunicationRequest;
use App\Models\SchoolClass;
use App\Services\SuperAdminService;
use App\Support\SchoolRoles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunicationController extends Controller
{
    public function __construct(
        protected SuperAdminService $superAdmin
    ) {
    }

    public function index(Request $request): View
    {
        return view('superadmin.communications.index', [
            'messages' => $this->superAdmin->communicationsPaginated($request->only('status', 'channel')),
            'roles' => SchoolRoles::all(),
            'classes' => SchoolClass::query()->orderBy('name')->get(),
            'title' => 'Communication Hub',
            'breadcrumbs' => ['Super Admin', 'Communication'],
        ]);
    }

    public function store(CreateCommunicationRequest $request): RedirectResponse
    {
        $this->superAdmin->createAndSendCommunication($request->validated(), $request->user());

        return back()->with('status', 'Communication sent successfully.');
    }
}
