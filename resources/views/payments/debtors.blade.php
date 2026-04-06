<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Debtors List" description="Students with outstanding balances.">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Balance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($debtors as $debtor)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $debtor->student?->user?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $debtor->fee?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $debtor->student?->schoolClass?->name }}</td>
                            <td class="px-4 py-3 text-slate-900">GHS {{ number_format($debtor->balance, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">No debtors found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</x-app-layout>
