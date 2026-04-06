<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\UpdateRolePermissionMatrixRequest;
use App\Services\SuperAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class AccessController extends Controller
{
    public function __construct(
        protected SuperAdminService $superAdmin
    ) {
    }

    public function index(): View
    {
        return view('superadmin.access.index', [
            'roles' => $this->superAdmin->rolesWithPermissions(),
            'permissions' => $this->superAdmin->permissions(),
            'title' => 'Role & Permission Matrix',
            'breadcrumbs' => ['Super Admin', 'Access Matrix'],
        ]);
    }

    public function updateRole(UpdateRolePermissionMatrixRequest $request, Role $role): RedirectResponse
    {
        $this->superAdmin->syncRolePermissions($role, $request->validated('permissions', []), $request->user());

        return back()->with('status', "Permissions updated for {$role->name}.");
    }
}
