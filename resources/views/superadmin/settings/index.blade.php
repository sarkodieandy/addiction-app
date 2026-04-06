<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <div class="space-y-6">
        @forelse ($settings as $group => $items)
            <x-card :title="\Illuminate\Support\Str::headline($group)" description="Edit and save system-level configuration values.">
                <form method="POST" action="{{ route('superadmin.settings.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="group" value="{{ $group }}">

                    @foreach ($items as $index => $item)
                        <div class="grid gap-3 rounded-xl border border-[#E5E7EB] bg-white p-3 md:grid-cols-6">
                            <input type="hidden" name="items[{{ $index }}][key]" value="{{ $item->key }}">
                            <input type="hidden" name="items[{{ $index }}][type]" value="{{ $item->type }}">
                            <input type="hidden" name="items[{{ $index }}][is_secret]" value="{{ $item->is_secret ? 1 : 0 }}">

                            <div class="md:col-span-2">
                                <p class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Key</p>
                                <p class="mt-1 text-sm font-medium text-slate-900">{{ $item->key }}</p>
                            </div>
                            <div class="md:col-span-4">
                                <x-input-label :value="'Value'" />
                                <textarea name="items[{{ $index }}][value]" rows="2" class="mt-1 block w-full rounded-xl border-[#D0D9E6] text-sm">{{ $item->is_secret ? '' : $item->value }}</textarea>
                                @if ($item->is_secret)
                                    <p class="mt-1 text-xs text-[#6B7280]">Secret values are masked. Enter a new value to replace.</p>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <x-primary-button type="submit">Save {{ \Illuminate\Support\Str::headline($group) }}</x-primary-button>
                </form>
            </x-card>
        @empty
            <x-card title="No Settings Found" description="Create your first configuration entry below.">
                <p class="text-sm text-[#4B5563]">No settings have been configured yet.</p>
            </x-card>
        @endforelse

        <x-card title="Add or Update Setting" description="Create a new setting or update by key.">
            <form method="POST" action="{{ route('superadmin.settings.store') }}" class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @csrf
                <div>
                    <x-input-label value="Group" />
                    <x-text-input name="group" class="mt-1 block w-full" placeholder="security" required />
                </div>
                <div>
                    <x-input-label value="Key" />
                    <input type="hidden" name="items[0][type]" value="string">
                    <input type="hidden" name="items[0][is_secret]" value="0">
                    <x-text-input name="items[0][key]" class="mt-1 block w-full" placeholder="force_password_reset_days" required />
                </div>
                <div class="xl:col-span-2">
                    <x-input-label value="Value" />
                    <x-text-input name="items[0][value]" class="mt-1 block w-full" placeholder="90" />
                </div>
                <div class="xl:col-span-4">
                    <x-primary-button type="submit">Save Setting</x-primary-button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>
