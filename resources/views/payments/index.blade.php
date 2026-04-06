<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Payment History" description="Track all recorded payments and open receipts.">
        <x-slot name="actions">
            <div class="flex gap-3">
                <a href="{{ route('admin.payments.debtors') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-700" wire:navigate>Debtors</a>
                <a href="{{ route('admin.payments.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white" wire:navigate>Record payment</a>
            </div>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Method</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $payment->student?->user?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ strtoupper($payment->method) }}</td>
                            <td class="px-4 py-3 text-slate-900">GHS {{ number_format($payment->amount, 2) }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ optional($payment->paid_at)->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-right"><a href="{{ route('admin.reports.receipt', $payment) }}">Receipt</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No payments recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $payments->links() }}</div>
    </x-card>
</x-app-layout>
