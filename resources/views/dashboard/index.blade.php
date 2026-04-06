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
        <section class="sms-reveal overflow-hidden rounded-2xl border border-[#BFDBFE] bg-[#EFF6FF]" data-widget="admin-hero">
            <div class="grid gap-0 lg:grid-cols-[1.2fr,0.8fr]">
                <div class="space-y-4 p-6 lg:p-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#2563EB]">Admin Dashboard</p>
                    <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Complete school operations at a glance</h2>
                    <p class="max-w-2xl text-sm leading-7 text-[#4B5563]">
                        Monitor admissions, finance, attendance, and academic milestones while handling quick operational actions.
                    </p>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.students.create') }}" class="rounded-xl bg-[#2563EB] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1D4ED8]" wire:navigate>Add Student</a>
                        <a href="{{ route('admin.classes.create') }}" class="rounded-xl border border-[#BFDBFE] px-4 py-2 text-sm font-semibold text-[#1D4ED8] hover:bg-white" wire:navigate>Create Class</a>
                        <a href="{{ route('admin.payments.create') }}" class="rounded-xl border border-[#BFDBFE] px-4 py-2 text-sm font-semibold text-[#1D4ED8] hover:bg-white" wire:navigate>Record Payment</a>
                        <a href="{{ route('admin.announcements.create') }}" class="rounded-xl border border-[#BFDBFE] px-4 py-2 text-sm font-semibold text-[#1D4ED8] hover:bg-white" wire:navigate>Send Announcement</a>
                    </div>
                </div>
                <img
                    src="{{ asset('images/classroom-1.jpg') }}"
                    alt="School management planning"
                    class="h-52 w-full border-l border-[#BFDBFE] object-cover lg:h-full"
                />
            </div>
        </section>

        <section data-widget="admin-stats">
            @livewire('dashboard.stats-overview', ['stats' => $summary['stats']])
        </section>

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4" data-widget="admin-kpis">
            @php($kpiMeta = [
                'students' => 'New student intake trend',
                'teachers' => 'Teacher additions trend',
                'fees_collected' => 'Collection momentum',
                'attendance_today' => 'Present records momentum',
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

        <section class="grid gap-6 xl:grid-cols-3" data-widget="admin-charts">
            <x-card title="Monthly Fee Collection" description="Collection trend for the last 6 months.">
                <canvas id="fees-chart" height="130"></canvas>
            </x-card>

            <x-card title="Enrollment Trend" description="Students added over the last 6 months.">
                <canvas id="enrollment-chart" height="130"></canvas>
            </x-card>

            <x-card title="Attendance Trend" description="Monthly present rate for marked attendance.">
                <canvas id="attendance-chart" height="130"></canvas>
            </x-card>
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="admin-risk">
            <x-card title="Risk Radar" description="Priority issues requiring intervention.">
                <div class="space-y-4">
                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Chronic Absentees</p>
                        <div class="space-y-2">
                            @forelse ($summary['risk_radar']['chronic_absentees'] as $entry)
                                <div class="flex items-center justify-between rounded-lg border border-[#E5E7EB] px-3 py-2">
                                    <p class="text-sm text-slate-700">{{ $entry->student?->user?->name }} • {{ $entry->schoolClass?->name }}</p>
                                    <span class="rounded-full bg-rose-100 px-2 py-0.5 text-xs font-semibold text-rose-700">{{ $entry->absent_total }} absences</span>
                                </div>
                            @empty
                                <p class="text-sm text-[#6B7280]">No chronic absentee pattern detected.</p>
                            @endforelse
                        </div>
                    </div>
                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Pending Approvals</p>
                        <div class="space-y-2">
                            @forelse ($summary['risk_radar']['pending_approvals'] as $approval)
                                <div class="rounded-lg border border-[#E5E7EB] px-3 py-2">
                                    <p class="text-sm font-semibold text-slate-800">{{ $approval->reference }}</p>
                                    <p class="text-xs text-[#6B7280]">{{ $approval->requester?->name }} • {{ $approval->type }}</p>
                                </div>
                            @empty
                                <p class="text-sm text-[#6B7280]">No pending approvals.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card title="Class Performance Heatmap" description="Average subject scores by class.">
                <div class="space-y-4">
                    @forelse ($summary['class_performance_heatmap'] as $row)
                        <div>
                            <p class="mb-2 text-sm font-semibold text-slate-900">{{ $row->class_name }}</p>
                            <div class="grid grid-cols-2 gap-2">
                                @foreach ($row->subjects as $subjectCell)
                                    @php($bandClass = match($subjectCell->band) {
                                        'excellent' => 'bg-emerald-100 text-emerald-700',
                                        'good' => 'bg-sky-100 text-sky-700',
                                        'average' => 'bg-amber-100 text-amber-700',
                                        'critical' => 'bg-rose-100 text-rose-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    })
                                    <div class="rounded-lg border border-[#E5E7EB] px-2 py-2 text-xs">
                                        <p class="truncate font-medium text-slate-800">{{ $subjectCell->subject_name }}</p>
                                        <p class="mt-1 inline-flex rounded-full px-2 py-0.5 font-semibold {{ $bandClass }}">
                                            {{ number_format((float) $subjectCell->average, 1) }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-[#6B7280]">No subject performance data available yet.</p>
                    @endforelse
                </div>
            </x-card>
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="admin-finance-tables">
            <x-card title="Recent Payments" description="Latest fee transactions received.">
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

            <x-card title="Top Debtors" description="Students with highest outstanding balances.">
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
                                <tr><td colspan="3" class="px-4 py-6 text-center text-[#4B5563]">No outstanding balances.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="admin-ops">
            <x-card title="New Students This Week" description="Recently onboarded students.">
                <div class="space-y-3">
                    @forelse ($summary['new_students_week'] as $student)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $student->user?->name }}</p>
                                <p class="text-xs text-[#4B5563]">{{ $student->schoolClass?->name }} • {{ $student->admission_no }}</p>
                            </div>
                            <span class="text-xs text-[#4B5563]">{{ $student->created_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No new students this week.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card title="Upcoming Exams" description="Scheduled assessments ahead.">
                <div class="space-y-3">
                    @forelse ($summary['upcoming_exams'] as $exam)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $exam->name }} • {{ $exam->term }} {{ $exam->year }}</p>
                                <p class="text-xs text-[#4B5563]">{{ $exam->schoolClass?->name ?? 'Class not assigned' }}</p>
                            </div>
                            <span class="text-xs font-medium text-[#1D4ED8]">{{ optional($exam->starts_at)->format('d M Y') ?: 'TBA' }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No upcoming exams available.</p>
                    @endforelse
                </div>
            </x-card>
        </section>

        <section data-widget="admin-activity">
            <x-card title="Latest Activities" description="Recent system actions and logs.">
                <div class="space-y-3">
                    @forelse ($summary['activities'] as $activity)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $activity->description }}</p>
                                <p class="text-xs text-[#4B5563]">{{ $activity->actor?->name ?? 'System' }}</p>
                            </div>
                            <span class="text-xs text-[#4B5563]">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No activity logged yet.</p>
                    @endforelse
                </div>
            </x-card>
        </section>
    </div>

    @push('scripts')
        <script>
            const chartGridColor = '#E5E7EB';

            const makeLineChart = (id, labels, data, label, color) => {
                const canvas = document.getElementById(id);

                if (!canvas) {
                    return;
                }

                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [{
                            label,
                            data,
                            borderColor: color,
                            backgroundColor: 'rgba(37,99,235,0.08)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.35,
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { color: chartGridColor } },
                            y: { beginAtZero: true, grid: { color: chartGridColor } }
                        }
                    }
                });
            };

            makeLineChart(
                'fees-chart',
                @json($summary['collection_trend']->pluck('label')),
                @json($summary['collection_trend']->pluck('total')),
                'Fees Collected',
                '#2563EB'
            );

            makeLineChart(
                'enrollment-chart',
                @json($summary['enrollment_trend']->pluck('label')),
                @json($summary['enrollment_trend']->pluck('total')),
                'Enrollments',
                '#3B82F6'
            );

            makeLineChart(
                'attendance-chart',
                @json($summary['attendance_trend']->pluck('label')),
                @json($summary['attendance_trend']->pluck('present_rate')),
                'Attendance %',
                '#1D4ED8'
            );
        </script>
    @endpush
</x-app-layout>
