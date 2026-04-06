<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Create Approval Request" description="Use approvals for sensitive actions such as result publishing or fee waivers.">
        <form method="POST" action="{{ route('superadmin.approvals.store') }}" class="grid gap-4 md:grid-cols-2">
            @csrf
            <div>
                <x-input-label value="Type" />
                <x-text-input name="type" class="mt-1 block w-full" placeholder="results.publish" required />
            </div>
            <div>
                <x-input-label value="Notes" />
                <x-text-input name="notes" class="mt-1 block w-full" placeholder="Reason for approval request" />
            </div>
            <div class="md:col-span-2">
                <x-input-label value="Payload (JSON optional)" />
                <textarea name="payload" rows="3" class="mt-1 block w-full rounded-xl border-[#D0D9E6] text-sm" placeholder='{"exam_id":1,"class_id":2}'></textarea>
            </div>
            <div class="md:col-span-2">
                <x-primary-button type="submit">Create Approval Request</x-primary-button>
            </div>
        </form>
    </x-card>

    <x-card title="Approval Queue" description="Approve or reject pending workflow requests.">
        <form method="GET" action="{{ route('superadmin.approvals.index') }}" class="mb-4 grid gap-3 md:grid-cols-3">
            <select name="status" class="rounded-xl border-[#D0D9E6] text-sm">
                <option value="">All statuses</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
            </select>
            <x-text-input name="type" :value="request('type')" placeholder="Type filter" />
            <x-secondary-button type="submit">Filter</x-secondary-button>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                <thead class="bg-[#F8FAFF] text-left text-[#4B5563]">
                    <tr>
                        <th class="px-4 py-3 font-medium">Reference</th>
                        <th class="px-4 py-3 font-medium">Type</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium">Requested By</th>
                        <th class="px-4 py-3 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB] bg-white">
                    @forelse ($approvals as $approval)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $approval->reference }}</p>
                                <p class="text-xs text-[#6B7280]">{{ $approval->requested_at?->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-4 py-3 text-[#4B5563]">{{ $approval->type }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold
                                    {{ $approval->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                    {{ $approval->status === 'rejected' ? 'bg-rose-100 text-rose-700' : '' }}
                                    {{ $approval->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}">
                                    {{ strtoupper($approval->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-[#4B5563]">{{ $approval->requester?->name }}</td>
                            <td class="px-4 py-3">
                                @if ($approval->status === 'pending')
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('superadmin.approvals.approve', $approval) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('superadmin.approvals.reject', $approval) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">Reject</button>
                                        </form>
                                    </div>
                                @else
                                    <p class="text-xs text-[#6B7280]">Processed by {{ $approval->approver?->name ?? 'N/A' }}</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-[#4B5563]">No approval requests found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $approvals->links() }}</div>
    </x-card>
</x-app-layout>
