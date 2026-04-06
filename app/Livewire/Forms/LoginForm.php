<?php

namespace App\Livewire\Forms;

use App\Models\LoginActivity;
use App\Models\SystemSetting;
use App\Models\TwoFactorChallenge;
use App\Support\SchoolRoles;
use App\Notifications\TwoFactorCodeNotification;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Spatie\Permission\Models\Role;

class LoginForm extends Form
{
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    #[Validate('boolean')]
    public bool $remember = false;

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): bool
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only(['email', 'password']), $this->remember)) {
            LoginActivity::create([
                'email' => $this->email,
                'ip_address' => request()->ip(),
                'user_agent' => substr((string) request()->userAgent(), 0, 500),
                'status' => 'failed',
                'context' => 'invalid-credentials',
            ]);

            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'form.email' => trans('auth.failed'),
            ]);
        }

        $user = Auth::user();

        if (! $user->roles()->exists() && is_string($user->role) && in_array($user->role, SchoolRoles::all(), true)) {
            Role::findOrCreate($user->role, 'web');
            $user->syncRoles([$user->role]);
        }

        if (($user->is_active === false) || $user->suspended_at) {
            Auth::logout();
            RateLimiter::hit($this->throttleKey());

            LoginActivity::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => request()->ip(),
                'user_agent' => substr((string) request()->userAgent(), 0, 500),
                'status' => 'failed',
                'context' => 'suspended-account',
            ]);

            throw ValidationException::withMessages([
                'form.email' => 'This account has been suspended. Contact the Super Admin.',
            ]);
        }

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => request()->ip(),
        ])->save();

        LoginActivity::create([
            'user_id' => $user->id,
            'email' => $user->email,
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 500),
            'status' => 'success',
            'context' => 'credentials-accepted',
        ]);

        $enforceForSuperAdmin = filter_var(
            (string) SystemSetting::query()
                ->where('group', 'security')
                ->where('key', 'enforce_two_factor_for_super_admins')
                ->value('value'),
            FILTER_VALIDATE_BOOL
        );

        if ($user->two_factor_required || ($enforceForSuperAdmin && $user->hasRole('Super Admin'))) {
            $code = (string) random_int(100000, 999999);

            TwoFactorChallenge::create([
                'user_id' => $user->id,
                'code_hash' => hash('sha256', $code),
                'expires_at' => now()->addMinutes(10),
            ]);

            $user->notify(new TwoFactorCodeNotification($code));

            session()->put('two_factor.user_id', $user->id);
            session()->put('two_factor.remember', $this->remember);

            if (app()->environment('local')) {
                session()->put('two_factor_debug_code', $code);
            }

            Auth::logout();
            RateLimiter::clear($this->throttleKey());

            return true;
        }

        session()->put('session_version', $user->session_version);
        RateLimiter::clear($this->throttleKey());

        return false;
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'form.email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}
