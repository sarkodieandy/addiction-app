<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    @php
        $integrationSettings = collect($settings)->keyBy('key');
        $settingValue = fn (string $key, string $fallback = '') => $integrationSettings->get($key)?->value ?? $fallback;
    @endphp

    <x-card title="Integration Settings" description="Configure external providers and webhook/security credentials.">
        <form method="POST" action="{{ route('superadmin.integrations.settings.store') }}" class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @csrf
            <input type="hidden" name="group" value="integrations">

            <input type="hidden" name="items[0][key]" value="momo_provider">
            <input type="hidden" name="items[0][type]" value="string">
            <input type="hidden" name="items[0][is_secret]" value="0">
            <div>
                <x-input-label value="MoMo Provider" />
                <x-text-input name="items[0][value]" class="mt-1 block w-full" :value="$settingValue('momo_provider', 'MTN')" />
            </div>

            <input type="hidden" name="items[1][key]" value="momo_api_key">
            <input type="hidden" name="items[1][type]" value="string">
            <input type="hidden" name="items[1][is_secret]" value="1">
            <div>
                <x-input-label value="MoMo API Key" />
                <x-text-input name="items[1][value]" class="mt-1 block w-full" placeholder="Enter new key to update" />
            </div>

            <input type="hidden" name="items[2][key]" value="momo_webhook_secret">
            <input type="hidden" name="items[2][type]" value="string">
            <input type="hidden" name="items[2][is_secret]" value="1">
            <div>
                <x-input-label value="MoMo Webhook Secret" />
                <x-text-input name="items[2][value]" class="mt-1 block w-full" placeholder="Enter new secret to update" />
            </div>

            <input type="hidden" name="items[3][key]" value="sms_sender_id">
            <input type="hidden" name="items[3][type]" value="string">
            <input type="hidden" name="items[3][is_secret]" value="0">
            <div>
                <x-input-label value="SMS Sender ID" />
                <x-text-input name="items[3][value]" class="mt-1 block w-full" :value="$settingValue('sms_sender_id', 'SchoolHub')" />
            </div>

            <input type="hidden" name="items[4][key]" value="api_base_url">
            <input type="hidden" name="items[4][type]" value="string">
            <input type="hidden" name="items[4][is_secret]" value="0">
            <div>
                <x-input-label value="API Base URL" />
                <x-text-input name="items[4][value]" class="mt-1 block w-full" :value="$settingValue('api_base_url', url('/api'))" />
            </div>

            <div class="flex items-end xl:col-span-3">
                <x-primary-button type="submit">Save Integration Settings</x-primary-button>
            </div>
        </form>
    </x-card>

    <div class="grid gap-6 xl:grid-cols-2">
        <x-card title="Create API Key" description="Generate API keys for external systems. Key is shown once.">
            @if (session('new_api_key'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    New API key: <span class="font-semibold">{{ session('new_api_key') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('superadmin.integrations.api-keys.store') }}" class="space-y-4">
                @csrf
                <div>
                    <x-input-label value="Key Name" />
                    <x-text-input name="name" class="mt-1 block w-full" placeholder="Fee Gateway Sync" required />
                </div>
                <div>
                    <x-input-label value="Abilities (comma separated)" />
                    <x-text-input name="abilities" class="mt-1 block w-full" placeholder="fees:read,fees:write,reports:read" />
                </div>
                <div>
                    <x-input-label value="Expires At (optional)" />
                    <x-text-input name="expires_at" type="datetime-local" class="mt-1 block w-full" />
                </div>
                <x-primary-button type="submit">Generate API Key</x-primary-button>
            </form>
        </x-card>

        <x-card title="API Key Registry" description="Revoke keys when compromised or no longer needed.">
            <div class="space-y-3">
                @forelse ($apiKeys as $apiKey)
                    <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $apiKey->name }}</p>
                            <p class="text-xs text-[#6B7280]">
                                Prefix: {{ $apiKey->token_prefix }}
                                • {{ $apiKey->revoked_at ? 'Revoked' : 'Active' }}
                                • Expires: {{ optional($apiKey->expires_at)?->format('d M Y') ?? 'Never' }}
                            </p>
                        </div>
                        @if (! $apiKey->revoked_at)
                            <form method="POST" action="{{ route('superadmin.integrations.api-keys.revoke', $apiKey) }}">
                                @csrf
                                <x-danger-button type="submit">Revoke</x-danger-button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-[#4B5563]">No API keys created yet.</p>
                @endforelse
            </div>

            <div class="mt-4">{{ $apiKeys->links() }}</div>
        </x-card>
    </div>
</x-app-layout>
