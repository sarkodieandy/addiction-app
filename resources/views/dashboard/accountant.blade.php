<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @endpush

    <div class="grid gap-4 rounded-2xl border border-[#E5E7EB] bg-white p-4 md:grid-cols-[1fr,auto] md:items-center">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <label for="period" class="text-sm font-medium text-slate-700">Period</label>
            <select id="period" name="period" class="rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm text-slate-700 focus:border-[#93C5FD] focus:outline-none focus:ring-2 focus:ring-[#BFDBFE]">
                @foreach ($summary['period_labels'] as $key => $label)
                    <option value="{{ $key }}" @selected(($period ?? '30d') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-[#2563EB] px-3 py-2 text-sm font-semibold text-white hover:bg-[#1D4ED8]">Apply</button>
        </form>

        <div class="flex flex-wrap items-center gap-2">
            <details class="relative">
                <summary class="list-none">
                    <span class="inline-flex cursor-pointer items-center rounded-xl border border-[#D1D5DB] bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-[#F8FAFC]">Saved Views</span>
                </summary>
                <div class="absolute right-0 z-20 mt-2 w-72 rounded-2xl border border-[#E5E7EB] bg-white p-3 shadow-[0_16px_40px_rgba(15,23,42,0.16)]">
                    <div class="max-h-56 space-y-2 overflow-y-auto pr-1">
                        @forelse ($savedViews as $savedView)
                            <div class="flex items-center justify-between rounded-lg border border-[#E5E7EB] px-2 py-1.5">
                                <a href="{{ route($savedView->route_name, $savedView->query ?? []) }}" class="truncate text-sm font-medium text-[#1D4ED8]">
                                    {{ $savedView->name }}
                                </a>
                                <form method="POST" action="{{ route('saved-views.destroy', $savedView) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600">Delete</button>
                                </form>
                            </div>
                        @empty
                            <p class="rounded-lg border border-dashed border-[#D1D5DB] px-3 py-5 text-center text-xs text-[#6B7280]">No saved views yet.</p>
                        @endforelse
                    </div>
                </div>
            </details>
            <form method="POST" action="{{ route('saved-views.store') }}" class="flex items-center gap-2">
                @csrf
                <input type="hidden" name="context" value="{{ $viewContext }}">
                <input type="hidden" name="route_name" value="{{ request()->route()->getName() }}">
                <input type="hidden" name="query" value="{{ json_encode(request()->query()) }}">
                <input name="name" type="text" required placeholder="Save current view" class="w-40 rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm text-slate-700 focus:border-[#93C5FD] focus:outline-none focus:ring-2 focus:ring-[#BFDBFE]">
                <button type="submit" class="rounded-xl border border-[#D1D5DB] bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-[#F8FAFC]">Save</button>
            </form>
        </div>
    </div>

    <div
        class="space-y-6"
        data-widget-board
        data-widget-scope="{{ $viewContext }}"
        data-widget-order='@json($widgetOrder ?? [])'
    >
        <section class="sms-reveal overflow-hidden rounded-2xl border border-[#BFDBFE] bg-[#EFF6FF]" data-widget="accountant-hero">
            <div class="grid gap-0 lg:grid-cols-[1.2fr,0.8fr]">
                <div class="space-y-4 p-6 lg:p-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#2563EB]">Finance Dashboard</p>
                    <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Track collections, debtors, and fee structures</h2>
                    <p class="max-w-2xl text-sm leading-7 text-[#4B5563]">
                        Manage daily finance operations with quick payment actions, class-level aging buckets, and reconciliation checks.
                    </p>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.payments.create') }}" class="rounded-xl bg-[#2563EB] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1D4ED8]" wire:navigate>Record Payment</a>
                        <a href="{{ route('admin.payments.index') }}" class="rounded-xl border border-[#BFDBFE] px-4 py-2 text-sm font-semibold text-[#1D4ED8] hover:bg-white" wire:navigate>Generate Receipt</a>
                        <a href="{{ route('admin.fees.index') }}" class="rounded-xl border border-[#BFDBFE] px-4 py-2 text-sm font-semibold text-[#1D4ED8] hover:bg-white" wire:navigate>Update Fee Structure</a>
                    </div>
                </div>
                <img
                    src="{{ asset('images/classroom-2.jpg') }}"
                    alt="School finance records"
                    class="h-52 w-full border-l border-[#BFDBFE] object-cover lg:h-full"
                />
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5" data-widget="accountant-stats">
            <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                <p class="text-sm text-[#4B5563]">Total Fees Expected</p>
                <p class="mt-2 text-2xl font-semibold text-[#1D4ED8]">GHS {{ number_format($summary['stats']['total_fees_expected'] ?? 0, 2) }}</p>
            </div>
            <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                <p class="text-sm text-[#4B5563]">Fees Collected</p>
                <p class="mt-2 text-2xl font-semibold text-[#1D4ED8]">GHS {{ number_format($summary['stats']['fees_collected'] ?? 0, 2) }}</p>
            </div>
            <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                <p class="text-sm text-[#4B5563]">Outstanding Balance</p>
                <p class="mt-2 text-2xl font-semibold text-[#1D4ED8]">GHS {{ number_format($summary['stats']['outstanding_balances'] ?? 0, 2) }}</p>
            </div>
            <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                <p class="text-sm text-[#4B5563]">Payments Today</p>
                <p class="mt-2 text-2xl font-semibold text-[#1D4ED8]">{{ $summary['stats']['payments_today_count'] ?? 0 }}</p>
                <p class="text-xs text-[#4B5563]">GHS {{ number_format($summary['stats']['payments_today_amount'] ?? 0, 2) }}</p>
            </div>
            <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                <p class="text-sm text-[#4B5563]">Debtors Count</p>
                <p class="mt-2 text-2xl font-semibold text-[#1D4ED8]">{{ $summary['stats']['debtors_count'] ?? 0 }}</p>
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-2" data-widget="accountant-kpis">
            @php($kpiMeta = [
                'fees_collected' => 'Fees Collected Growth',
                'total_fees_expected' => 'Expected Billing Growth',
            ])
            @foreach ($kpiMeta as $key => $label)
                @php($change = (float) ($summary['kpi_changes'][$key] ?? 0))
                <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-[#4B5563]">{{ $label }}</p>
                        <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $change >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $change >= 0 ? '+' : '' }}{{ number_format($change, 1) }}%
                        </span>
                    </div>
                    <div class="mt-3 flex items-end gap-1">
                        @forelse ($summary['kpi_trends'][$key] ?? [] as $point)
                            <span class="w-full rounded-t bg-[#BFDBFE]" style="height: {{ max(min((float) $point, 100), 4) }}px"></span>
                        @empty
                            <span class="text-xs text-[#6B7280]">No trend data.</span>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="accountant-charts">
            <x-card title="Daily Collections (Last 7 Days)" description="Tracks daily payment inflow.">
                <canvas id="accountant-collection-chart" height="130"></canvas>
            </x-card>

            <x-card title="Outstanding by Class" description="Class-by-class debt balance.">
                <canvas id="accountant-outstanding-chart" height="130"></canvas>
            </x-card>
        </section>

        <section class="grid gap-6 xl:grid-cols-3" data-widget="accountant-pipeline">
            <x-card title="Collections Pipeline">
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between"><span class="text-[#4B5563]">Expected</span><span class="font-semibold text-slate-900">GHS {{ number_format((float) $summary['collections_pipeline']['expected'], 2) }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-[#4B5563]">Collected</span><span class="font-semibold text-slate-900">GHS {{ number_format((float) $summary['collections_pipeline']['collected'], 2) }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-[#4B5563]">Outstanding</span><span class="font-semibold text-slate-900">GHS {{ number_format((float) $summary['collections_pipeline']['outstanding'], 2) }}</span></div>
                    <div class="mt-2 rounded-lg bg-[#EFF6FF] px-3 py-2 text-[#1D4ED8]">Collection rate: {{ number_format((float) $summary['collections_pipeline']['collection_rate'], 1) }}%</div>
                </div>
            </x-card>

            <x-card title="Aging Buckets">
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between"><span class="text-[#4B5563]">Current</span><span class="font-semibold text-slate-900">GHS {{ number_format((float) $summary['aging_buckets']['current'], 2) }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-[#4B5563]">1-30 days overdue</span><span class="font-semibold text-amber-700">GHS {{ number_format((float) $summary['aging_buckets']['overdue_1_30'], 2) }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-[#4B5563]">31-60 days overdue</span><span class="font-semibold text-orange-700">GHS {{ number_format((float) $summary['aging_buckets']['overdue_31_60'], 2) }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-[#4B5563]">61+ days overdue</span><span class="font-semibold text-rose-700">GHS {{ number_format((float) $summary['aging_buckets']['overdue_61_plus'], 2) }}</span></div>
                </div>
            </x-card>

            <x-card title="Reconciliation Flags">
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between"><span class="text-[#4B5563]">Duplicate refs</span><span class="font-semibold text-slate-900">{{ $summary['reconciliation']['duplicate_references']->count() }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-[#4B5563]">Missing refs</span><span class="font-semibold text-slate-900">{{ $summary['reconciliation']['missing_reference_count'] }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-[#4B5563]">Potential reversals</span><span class="font-semibold text-slate-900">{{ $summary['reconciliation']['potential_reversals']->count() }}</span></div>
                    <div class="flex items-center justify-between"><span class="text-[#4B5563]">Bill mismatches</span><span class="font-semibold text-slate-900">{{ $summary['reconciliation']['bill_mismatches']->count() }}</span></div>
                </div>
            </x-card>
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="accountant-tables">
            <x-card title="Recent Payments" description="Most recent payment records.">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                        <thead class="bg-[#EFF6FF] text-left text-[#4B5563]">
                            <tr>
                                <th class="px-4 py-3 font-medium">Student</th>
                                <th class="px-4 py-3 font-medium">Class</th>
                                <th class="px-4 py-3 font-medium">Amount</th>
                                <th class="px-4 py-3 font-medium">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E7EB] bg-white">
                            @forelse ($summary['recent_payments'] as $payment)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $payment->student?->user?->name }}</td>
                                    <td class="px-4 py-3 text-[#4B5563]">{{ $payment->student?->schoolClass?->name }}</td>
                                    <td class="px-4 py-3 font-medium text-[#1D4ED8]">GHS {{ number_format((float) $payment->amount, 2) }}</td>
                                    <td class="px-4 py-3 text-[#4B5563]">{{ optional($payment->paid_at)->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-6 text-center text-[#4B5563]">No payments recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>

            <x-card title="Debtors List" description="Students with pending balances.">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                        <thead class="bg-[#EFF6FF] text-left text-[#4B5563]">
                            <tr>
                                <th class="px-4 py-3 font-medium">Student</th>
                                <th class="px-4 py-3 font-medium">Class</th>
                                <th class="px-4 py-3 font-medium">Balance</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E7EB] bg-white">
                            @forelse ($summary['debtors'] as $debtor)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $debtor->student?->user?->name }}</td>
                                    <td class="px-4 py-3 text-[#4B5563]">{{ $debtor->student?->schoolClass?->name }}</td>
                                    <td class="px-4 py-3 font-medium text-[#1D4ED8]">GHS {{ number_format((float) $debtor->balance, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-4 py-6 text-center text-[#4B5563]">No debtors list available.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </section>

        <section data-widget="accountant-fees">
            <x-card title="Fee Structures" description="Configured fee templates by class and term.">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                        <thead class="bg-[#EFF6FF] text-left text-[#4B5563]">
                            <tr>
                                <th class="px-4 py-3 font-medium">Class</th>
                                <th class="px-4 py-3 font-medium">Fee</th>
                                <th class="px-4 py-3 font-medium">Term</th>
                                <th class="px-4 py-3 font-medium">Year</th>
                                <th class="px-4 py-3 font-medium">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E7EB] bg-white">
                            @forelse ($summary['fee_structures'] as $fee)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $fee->schoolClass?->name }}</td>
                                    <td class="px-4 py-3 text-[#4B5563]">{{ $fee->name }}</td>
                                    <td class="px-4 py-3 text-[#4B5563]">{{ $fee->term }}</td>
                                    <td class="px-4 py-3 text-[#4B5563]">{{ $fee->year }}</td>
                                    <td class="px-4 py-3 font-medium text-[#1D4ED8]">GHS {{ number_format((float) $fee->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-6 text-center text-[#4B5563]">No fee structures configured.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </section>
    </div>

    @push('scripts')
        <script>
            const collectionChart = document.getElementById('accountant-collection-chart');
            if (collectionChart) {
                new Chart(collectionChart, {
                    type: 'line',
                    data: {
                        labels: @json($summary['weekly_collections']->pluck('label')),
                        datasets: [{
                            label: 'Daily Collections',
                            data: @json($summary['weekly_collections']->pluck('total')),
                            borderColor: '#2563EB',
                            backgroundColor: 'rgba(37,99,235,0.08)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.35,
                        }],
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { color: '#E5E7EB' } },
                            y: { beginAtZero: true, grid: { color: '#E5E7EB' } },
                        },
                    },
                });
            }

            const outstandingChart = document.getElementById('accountant-outstanding-chart');
            if (outstandingChart) {
                new Chart(outstandingChart, {
                    type: 'bar',
                    data: {
                        labels: @json($summary['outstanding_by_class']->pluck('class')),
                        datasets: [{
                            label: 'Outstanding',
                            data: @json($summary['outstanding_by_class']->pluck('balance')),
                            borderColor: '#1D4ED8',
                            backgroundColor: 'rgba(29,78,216,0.22)',
                            borderWidth: 1.5,
                        }],
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { color: '#E5E7EB' } },
                            y: { beginAtZero: true, grid: { color: '#E5E7EB' } },
                        },
                    },
                });
            }
        </script>
    @endpush
</x-app-layout>
