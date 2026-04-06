<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <x-card title="Total Users"><p class="text-3xl font-semibold text-[#1E3A8A]">{{ number_format($summary['stats']['users_total']) }}</p></x-card>
        <x-card title="Active Users"><p class="text-3xl font-semibold text-emerald-600">{{ number_format($summary['stats']['users_active']) }}</p></x-card>
        <x-card title="Suspended Users"><p class="text-3xl font-semibold text-rose-600">{{ number_format($summary['stats']['users_suspended']) }}</p></x-card>
        <x-card title="Pending Approvals"><p class="text-3xl font-semibold text-amber-600">{{ number_format($summary['stats']['pending_approvals']) }}</p></x-card>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        <x-card title="Core Modules" description="School-wide data volume at a glance.">
            <div class="space-y-2 text-sm text-[#4B5563]">
                <div class="flex items-center justify-between"><span>Students</span><span class="font-semibold text-slate-900">{{ number_format($summary['module_counts']['students']) }}</span></div>
                <div class="flex items-center justify-between"><span>Teachers</span><span class="font-semibold text-slate-900">{{ number_format($summary['module_counts']['teachers']) }}</span></div>
                <div class="flex items-center justify-between"><span>Parents</span><span class="font-semibold text-slate-900">{{ number_format($summary['module_counts']['parents']) }}</span></div>
                <div class="flex items-center justify-between"><span>Classes</span><span class="font-semibold text-slate-900">{{ number_format($summary['module_counts']['classes']) }}</span></div>
                <div class="flex items-center justify-between"><span>Payments</span><span class="font-semibold text-slate-900">{{ number_format($summary['module_counts']['payments']) }}</span></div>
                <div class="flex items-center justify-between"><span>Results</span><span class="font-semibold text-slate-900">{{ number_format($summary['module_counts']['results']) }}</span></div>
            </div>
        </x-card>

        <x-card title="Security Signals" description="Failed logins and active API credentials.">
            <div class="space-y-2 text-sm text-[#4B5563]">
                <div class="flex items-center justify-between"><span>Failed Logins (24h)</span><span class="font-semibold text-rose-600">{{ number_format($summary['stats']['failed_logins_24h']) }}</span></div>
                <div class="flex items-center justify-between"><span>Active API Keys</span><span class="font-semibold text-slate-900">{{ number_format($summary['stats']['api_keys_active']) }}</span></div>
                <div class="flex items-center justify-between"><span>Completed Backups</span><span class="font-semibold text-slate-900">{{ number_format($summary['stats']['backups_completed']) }}</span></div>
                <div class="mt-4 grid gap-2">
                    <a href="{{ route('superadmin.security.index') }}" class="rounded-lg border border-[#BFDBFE] bg-[#EFF6FF] px-3 py-2 text-center text-sm font-semibold text-[#1D4ED8]" wire:navigate>Open Security Center</a>
                    <a href="{{ route('superadmin.audit.index') }}" class="rounded-lg border border-[#E5E7EB] bg-white px-3 py-2 text-center text-sm font-semibold text-slate-700" wire:navigate>View Audit Logs</a>
                </div>
            </div>
        </x-card>

        <x-card title="Quick Control" description="Fast access to critical Super Admin workflows.">
            <div class="grid gap-2">
                <a href="{{ route('superadmin.users.index') }}" class="rounded-lg border border-[#E5E7EB] bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:border-[#93C5FD]" wire:navigate>User Lifecycle</a>
                <a href="{{ route('superadmin.access.index') }}" class="rounded-lg border border-[#E5E7EB] bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:border-[#93C5FD]" wire:navigate>Role & Permission Matrix</a>
                <a href="{{ route('superadmin.approvals.index') }}" class="rounded-lg border border-[#E5E7EB] bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:border-[#93C5FD]" wire:navigate>Approval Workflows</a>
                <a href="{{ route('superadmin.backups.index') }}" class="rounded-lg border border-[#E5E7EB] bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:border-[#93C5FD]" wire:navigate>Backups & Recovery</a>
                <a href="{{ route('superadmin.integrations.index') }}" class="rounded-lg border border-[#E5E7EB] bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:border-[#93C5FD]" wire:navigate>Integrations & API Keys</a>
            </div>
        </x-card>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        <x-card title="Suspicious Login IPs" description="IP addresses with 5+ failed attempts in 24 hours.">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                    <thead class="bg-[#F8FAFF] text-left text-[#4B5563]">
                        <tr>
                            <th class="px-4 py-3 font-medium">IP Address</th>
                            <th class="px-4 py-3 font-medium">Failed Attempts</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB] bg-white">
                        @forelse ($summary['security_alerts'] as $alert)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $alert->ip_address }}</td>
                                <td class="px-4 py-3 text-rose-600">{{ $alert->failed_attempts }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-4 py-6 text-center text-[#4B5563]">No anomaly alerts detected.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        <x-card title="Recent Audit Activity" description="Latest sensitive operations across the platform.">
            <div class="space-y-3">
                @forelse ($summary['recent_audits'] as $audit)
                    <div class="rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                        <p class="text-sm font-semibold text-slate-900">{{ $audit->action }}</p>
                        <p class="text-sm text-[#4B5563]">{{ $audit->description ?? 'No description provided.' }}</p>
                        <p class="mt-1 text-xs text-[#6B7280]">{{ $audit->actor?->name ?? 'System' }} • {{ $audit->created_at?->format('d M Y, H:i') }}</p>
                    </div>
                @empty
                    <p class="text-sm text-[#4B5563]">No activity logs yet.</p>
                @endforelse
            </div>
        </x-card>
    </div>
</x-app-layout>
