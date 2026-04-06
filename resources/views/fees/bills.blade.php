<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Fee Bills" description="Student billing generated from fee structures.">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Billed</th>
                        <th class="px-4 py-3">Balance</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($bills as $bill)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $bill->student?->user?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $bill->fee?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">GHS {{ number_format($bill->billed_amount, 2) }}</td>
                            <td class="px-4 py-3 text-slate-900">GHS {{ number_format($bill->balance, 2) }}</td>
                            <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-600">{{ ucfirst($bill->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No fee bills available.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $bills->links() }}</div>
    </x-card>
</x-app-layout>
