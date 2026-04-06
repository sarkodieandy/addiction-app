<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginActivity;
use App\Models\TwoFactorChallenge;
use App\Models\User;
use App\Notifications\TwoFactorCodeNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('two_factor.user_id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge', [
            'debugCode' => $request->session()->get('two_factor_debug_code'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $userId = (int) $request->session()->get('two_factor.user_id');
        $remember = (bool) $request->session()->get('two_factor.remember', false);
        $user = User::find($userId);

        if (! $user) {
            return redirect()->route('login')->with('status', 'Two-factor session expired. Please sign in again.');
        }

        $challenge = TwoFactorChallenge::query()
            ->where('user_id', $user->id)
            ->whereNull('verified_at')
            ->where('expires_at', '>=', now())
            ->latest()
            ->first();

        if (! $challenge || ! hash_equals($challenge->code_hash, hash('sha256', $validated['code']))) {
            LoginActivity::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
                'status' => 'failed',
                'context' => 'two-factor-invalid',
            ]);

            return back()->withErrors(['code' => 'Invalid or expired verification code.']);
        }

        $challenge->forceFill(['verified_at' => now()])->save();

        Auth::login($user, $remember);
        $request->session()->forget(['two_factor.user_id', 'two_factor.remember', 'two_factor_debug_code']);
        $request->session()->regenerate();
        $request->session()->put('session_version', $user->session_version);

        return redirect()->intended(route('dashboard'));
    }

    public function resend(Request $request): RedirectResponse
    {
        $userId = (int) $request->session()->get('two_factor.user_id');
        $user = User::find($userId);

        if (! $user) {
            return redirect()->route('login')->with('status', 'Two-factor session expired. Please sign in again.');
        }

        $code = (string) random_int(100000, 999999);

        TwoFactorChallenge::create([
            'user_id' => $user->id,
            'code_hash' => hash('sha256', $code),
            'expires_at' => now()->addMinutes(10),
        ]);

        $user->notify(new TwoFactorCodeNotification($code));

        if (app()->environment('local')) {
            $request->session()->put('two_factor_debug_code', $code);
        }

        return back()->with('status', 'A new verification code has been sent.');
    }
}
