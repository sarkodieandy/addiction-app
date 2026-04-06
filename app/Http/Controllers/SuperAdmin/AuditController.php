<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\SuperAdminService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditController extends Controller
{
    public function __construct(
        protected SuperAdminService $superAdmin
    ) {
    }

    public function index(Request $request): View
    {
        return view('superadmin.audit.index', [
            'audits' => $this->superAdmin->auditLogsPaginated($request->only('search', 'action', 'actor_id')),
            'loginActivities' => $this->superAdmin->loginActivitiesPaginated($request->only('status', 'email', 'ip_address')),
            'title' => 'Audit & Security Logs',
            'breadcrumbs' => ['Super Admin', 'Audit Logs'],
        ]);
    }
}
