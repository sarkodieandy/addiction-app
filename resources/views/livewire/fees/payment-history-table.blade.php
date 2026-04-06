<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-slate-500">
            <tr>
                <th class="px-4 py-3">Student</th>
                <th class="px-4 py-3">Method</th>
                <th class="px-4 py-3">Amount</th>
                <th class="px-4 py-3">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach ($payments as $payment)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $payment->student?->user?->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ strtoupper($payment->method) }}</td>
                    <td class="px-4 py-3 text-slate-900">GHS {{ number_format($payment->amount, 2) }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ optional($payment->paid_at)->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
