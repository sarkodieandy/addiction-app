<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForcePasswordResetRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ForcePasswordResetController extends Controller
{
    public function edit(): View
    {
        return view('auth.force-password-reset');
    }

    public function update(ForcePasswordResetRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->update([
            'password' => Hash::make($request->string('password')->value()),
            'must_change_password' => false,
        ]);

        return redirect()->to($user->dashboardRoute())->with('status', 'Password changed successfully.');
    }
}
