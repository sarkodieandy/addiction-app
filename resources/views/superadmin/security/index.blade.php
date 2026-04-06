<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    @php
        $securitySettings = collect($settings)->keyBy('key');
        $value = fn (string $key, string $fallback = '') => $securitySettings->get($key)?->value ?? $fallback;
    @endphp

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <x-card title="Failed Logins (24h)"><p class="text-3xl font-semibold text-rose-600">{{ number_format($securityStats['failed_logins_24h'] ?? 0) }}</p></x-card>
        <x-card title="Active Users"><p class="text-3xl font-semibold text-emerald-600">{{ number_format($securityStats['users_active'] ?? 0) }}</p></x-card>
        <x-card title="Suspended Users"><p class="text-3xl font-semibold text-amber-600">{{ number_format($securityStats['users_suspended'] ?? 0) }}</p></x-card>
        <x-card title="Active API Keys"><p class="text-3xl font-semibold text-[#1E3A8A]">{{ number_format($securityStats['api_keys_active'] ?? 0) }}</p></x-card>
    </div>

    <x-card title="Security Policies" description="Enforce global authentication and session policies.">
        <form method="POST" action="{{ route('superadmin.security.store') }}" class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @csrf
            <input type="hidden" name="group" value="security">

            <input type="hidden" name="items[0][key]" value="enforce_two_factor_for_super_admins">
            <input type="hidden" name="items[0][type]" value="boolean">
            <input type="hidden" name="items[0][is_secret]" value="0">
            <div>
                <x-input-label value="Enforce 2FA for Super Admins (true/false)" />
                <x-text-input name="items[0][value]" class="mt-1 block w-full" :value="$value('enforce_two_factor_for_super_admins', 'true')" />
            </div>

            <input type="hidden" name="items[1][key]" value="max_failed_attempts_per_ip">
            <input type="hidden" name="items[1][type]" value="number">
            <input type="hidden" name="items[1][is_secret]" value="0">
            <div>
                <x-input-label value="Max Failed Attempts per IP" />
                <x-text-input name="items[1][value]" class="mt-1 block w-full" :value="$value('max_failed_attempts_per_ip', '5')" />
            </div>

            <input type="hidden" name="items[2][key]" value="session_timeout_minutes">
            <input type="hidden" name="items[2][type]" value="number">
            <input type="hidden" name="items[2][is_secret]" value="0">
            <div>
                <x-input-label value="Session Timeout (minutes)" />
                <x-text-input name="items[2][value]" class="mt-1 block w-full" :value="$value('session_timeout_minutes', '120')" />
            </div>

            <input type="hidden" name="items[3][key]" value="force_password_reset_days">
            <input type="hidden" name="items[3][type]" value="number">
            <input type="hidden" name="items[3][is_secret]" value="0">
            <div>
                <x-input-label value="Force Password Reset (days)" />
                <x-text-input name="items[3][value]" class="mt-1 block w-full" :value="$value('force_password_reset_days', '90')" />
            </div>

            <div class="md:col-span-2 xl:col-span-4">
                <x-primary-button type="submit">Save Security Policies</x-primary-button>
            </div>
        </form>
    </x-card>

    <x-card title="Login Anomaly Alerts" description="IPs with repeated failed login attempts in the last 24 hours.">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                <thead class="bg-[#F8FAFF] text-left text-[#4B5563]">
                    <tr>
                        <th class="px-4 py-3 font-medium">IP Address</th>
                        <th class="px-4 py-3 font-medium">Failed Attempts</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB] bg-white">
                    @forelse ($securityAlerts as $alert)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $alert->ip_address }}</td>
                            <td class="px-4 py-3 text-rose-600">{{ $alert->failed_attempts }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-4 py-6 text-center text-[#4B5563]">No anomaly alerts available.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</x-app-layout>
