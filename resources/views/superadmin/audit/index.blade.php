<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <div class="grid gap-6 xl:grid-cols-2">
        <x-card title="Activity Audit Trail" description="Critical actions performed by users and admins.">
            <form method="GET" action="{{ route('superadmin.audit.index') }}" class="mb-4 grid gap-3 md:grid-cols-3">
                <x-text-input name="search" :value="request('search')" placeholder="Search action/description" />
                <x-text-input name="action" :value="request('action')" placeholder="Action key e.g. user.created" />
                <x-secondary-button type="submit">Filter</x-secondary-button>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                    <thead class="bg-[#F8FAFF] text-left text-[#4B5563]">
                        <tr>
                            <th class="px-4 py-3 font-medium">Action</th>
                            <th class="px-4 py-3 font-medium">Actor</th>
                            <th class="px-4 py-3 font-medium">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB] bg-white">
                        @forelse ($audits as $audit)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-slate-900">{{ $audit->action }}</p>
                                    <p class="text-xs text-[#6B7280]">{{ $audit->description }}</p>
                                </td>
                                <td class="px-4 py-3 text-[#4B5563]">{{ $audit->actor?->name ?? 'System' }}</td>
                                <td class="px-4 py-3 text-[#4B5563]">{{ $audit->created_at?->format('d M Y, H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-6 text-center text-[#4B5563]">No audit events yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $audits->links() }}</div>
        </x-card>

        <x-card title="Login Security Logs" description="Success and failed authentication events.">
            <form method="GET" action="{{ route('superadmin.audit.index') }}" class="mb-4 grid gap-3 md:grid-cols-3">
                <select name="status" class="rounded-xl border-[#D0D9E6] text-sm">
                    <option value="">All statuses</option>
                    <option value="success" @selected(request('status') === 'success')>Success</option>
                    <option value="failed" @selected(request('status') === 'failed')>Failed</option>
                </select>
                <x-text-input name="email" :value="request('email')" placeholder="Email filter" />
                <x-secondary-button type="submit">Filter</x-secondary-button>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                    <thead class="bg-[#F8FAFF] text-left text-[#4B5563]">
                        <tr>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium">Email</th>
                            <th class="px-4 py-3 font-medium">IP</th>
                            <th class="px-4 py-3 font-medium">Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB] bg-white">
                        @forelse ($loginActivities as $entry)
                            <tr>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $entry->status === 'success' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                        {{ strtoupper($entry->status) }}
                                    </span>
                                    <p class="mt-1 text-xs text-[#6B7280]">{{ $entry->context }}</p>
                                </td>
                                <td class="px-4 py-3 text-[#4B5563]">{{ $entry->email }}</td>
                                <td class="px-4 py-3 text-[#4B5563]">{{ $entry->ip_address }}</td>
                                <td class="px-4 py-3 text-[#4B5563]">{{ $entry->created_at?->format('d M Y, H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-[#4B5563]">No login activity found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $loginActivities->links() }}</div>
        </x-card>
    </div>
</x-app-layout>
