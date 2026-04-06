<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonationController extends Controller
{
    public function start(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();

        if (! $actor || ! $actor->hasRole('Super Admin')) {
            abort(403);
        }

        if ($user->id === $actor->id) {
            return back()->with('status', 'You are already signed in as this user.');
        }

        $request->session()->put('impersonator_id', $actor->id);
        Auth::login($user);
        $request->session()->put('session_version', $user->session_version);
        $request->session()->regenerate();

        ActivityLog::create([
            'actor_id' => $actor->id,
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'action' => 'impersonation.started',
            'description' => "Started impersonating {$user->email}.",
        ]);

        return redirect()->to($user->dashboardRoute())->with('status', "Now impersonating {$user->name}.");
    }

    public function stop(Request $request): RedirectResponse
    {
        $impersonatorId = (int) $request->session()->pull('impersonator_id');

        if (! $impersonatorId) {
            return redirect()->route('dashboard');
        }

        $impersonatedId = $request->user()?->id;
        $impersonator = User::find($impersonatorId);

        if (! $impersonator) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        Auth::login($impersonator);
        $request->session()->put('session_version', $impersonator->session_version);
        $request->session()->regenerate();

        ActivityLog::create([
            'actor_id' => $impersonator->id,
            'subject_type' => User::class,
            'subject_id' => $impersonatedId,
            'action' => 'impersonation.stopped',
            'description' => 'Stopped impersonation and returned to Super Admin.',
        ]);

        return redirect()->route('superadmin.dashboard')->with('status', 'Returned to Super Admin account.');
    }
}
