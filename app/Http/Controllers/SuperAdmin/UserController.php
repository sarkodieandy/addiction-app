<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\UserLifecycleRequest;
use App\Models\User;
use App\Services\SuperAdminService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct(
        protected SuperAdminService $superAdmin
    ) {
    }

    public function index(Request $request): View
    {
        return view('superadmin.users.index', [
            'users' => $this->superAdmin->usersPaginated($request->only('search', 'role', 'status')),
            'roles' => Role::query()->orderBy('name')->get(),
            'title' => 'User Lifecycle',
            'breadcrumbs' => ['Super Admin', 'Users'],
        ]);
    }

    public function store(UserLifecycleRequest $request): RedirectResponse
    {
        $this->superAdmin->createUser($request->validated(), $request->user());

        return back()->with('status', 'User created successfully.');
    }

    public function update(UserLifecycleRequest $request, User $user): RedirectResponse
    {
        $this->superAdmin->updateUser($user, $request->validated(), $request->user());

        return back()->with('status', 'User updated successfully.');
    }

    public function suspend(Request $request, User $user): RedirectResponse
    {
        $this->superAdmin->suspendUser($user, $request->user(), $request->string('reason')->toString());

        return back()->with('status', "User {$user->name} suspended.");
    }

    public function activate(Request $request, User $user): RedirectResponse
    {
        $this->superAdmin->activateUser($user, $request->user());

        return back()->with('status', "User {$user->name} activated.");
    }

    public function forcePasswordReset(Request $request, User $user): RedirectResponse
    {
        $this->superAdmin->forcePasswordReset($user, $request->user());

        return back()->with('status', "Password reset has been forced for {$user->name}.");
    }

    public function revokeSessions(Request $request, User $user): RedirectResponse
    {
        $this->superAdmin->revokeSessions($user, $request->user());

        return back()->with('status', "All sessions revoked for {$user->name}.");
    }
}
