<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSessionVersionIsCurrent
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $sessionVersion = (int) $request->session()->get('session_version', 0);

        if ($sessionVersion === 0) {
            $request->session()->put('session_version', (int) $user->session_version);

            return $next($request);
        }

        if ($sessionVersion !== (int) $user->session_version) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('status', 'Session expired. Please sign in again.');
        }

        return $next($request);
    }
}
