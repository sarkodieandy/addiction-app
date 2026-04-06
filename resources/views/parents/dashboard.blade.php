<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    @php
        $primaryStudent = $summary['students']->first();
        $primaryAttendance = $primaryStudent ? ($summary['attendance_by_student'][$primaryStudent->id] ?? ['rate' => 0]) : ['rate' => 0];
        $primaryResult = $primaryStudent
            ? $summary['latest_result_summary']->firstWhere('student_id', $primaryStudent->id)
            : null;
        $firstTeacher = $summary['contact_teachers']->first();
    @endphp

    <div class="grid gap-4 rounded-2xl border border-[#E5E7EB] bg-white p-4 md:grid-cols-[1fr,auto] md:items-center">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <label for="period" class="text-sm font-medium text-slate-700">Period</label>
            <select id="period" name="period" class="rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm text-slate-700 focus:border-[#93C5FD] focus:outline-none focus:ring-2 focus:ring-[#BFDBFE]">
                @foreach ($summary['period_labels'] as $key => $label)
                    <option value="{{ $key }}" @selected(($period ?? '30d') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-[#4F46E5] px-3 py-2 text-sm font-semibold text-white hover:bg-[#4338CA]">Apply</button>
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
                                <a href="{{ route($savedView->route_name, $savedView->query ?? []) }}" class="truncate text-sm font-medium text-[#4338CA]">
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
        <section class="sms-reveal rounded-2xl border border-[#C7D2FE] bg-[#EEF2FF] p-6 lg:p-8" data-widget="parent-hero">
            <div class="space-y-4">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#4F46E5]">Parent Dashboard</p>
                <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Track your child’s attendance, fees, and results</h2>
                <p class="text-sm leading-7 text-[#4B5563]">
                    See academic progress in one place and access report cards, fee history, and school notices quickly.
                </p>
                <div class="flex flex-wrap items-center gap-2">
                    @if ($primaryStudent && $primaryResult)
                        <a href="{{ route('parent.reports.report-card', [$primaryStudent, $primaryResult->exam_id]) }}" class="rounded-xl bg-[#4F46E5] px-4 py-2 text-sm font-semibold text-white hover:bg-[#4338CA]">Print Report Card</a>
                    @endif
                    @if ($firstTeacher?->user?->email)
                        <a href="mailto:{{ $firstTeacher->user?->email }}" class="rounded-xl border border-[#C7D2FE] bg-white px-4 py-2 text-sm font-semibold text-[#4338CA] hover:bg-[#EEF2FF]">Contact Class Teacher</a>
                    @endif
                </div>
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4" data-widget="parent-stats">
            <x-card title="Children Linked">
                <p class="text-3xl font-semibold text-[#4338CA]">{{ $summary['students']->count() }}</p>
            </x-card>
            <x-card title="Fee Balance">
                <p class="text-2xl font-semibold text-[#4338CA]">GHS {{ number_format($summary['fee_balance'], 2) }}</p>
            </x-card>
            <x-card title="Attendance (Term)">
                <p class="text-3xl font-semibold text-[#4338CA]">{{ number_format((float) ($primaryAttendance['rate'] ?? 0), 1) }}%</p>
            </x-card>
            <x-card title="Latest Result Avg">
                <p class="text-3xl font-semibold text-[#4338CA]">{{ number_format((float) ($primaryResult->average_total ?? 0), 1) }}</p>
            </x-card>
        </section>

        <section class="grid gap-4 md:grid-cols-1" data-widget="parent-kpis">
            @php($change = (float) ($summary['kpi_changes']['fee_balance'] ?? 0))
            <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[#4B5563]">Fees Payment Movement</p>
                    <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $change >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                        {{ $change >= 0 ? '+' : '' }}{{ number_format($change, 1) }}%
                    </span>
                </div>
                <div class="mt-3 flex items-end gap-1">
                    @forelse ($summary['kpi_trends']['fee_balance'] ?? [] as $point)
                        <span class="w-full rounded-t bg-[#C7D2FE]" style="height: {{ max(min((float) $point, 100), 4) }}px"></span>
                    @empty
                        <span class="text-xs text-[#6B7280]">No trend data.</span>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="parent-profile-results">
            <x-card title="Child Profile" description="Class and teacher information.">
                <div class="space-y-3">
                    @forelse ($summary['students'] as $student)
                        @php($teacher = $student->schoolClass?->classTeacher?->user)
                        <div class="rounded-xl border border-[#E5E7EB] bg-white p-4">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $student->user?->name }}</p>
                                <p class="text-xs text-[#4B5563]">{{ $student->schoolClass?->name }} • {{ $student->admission_no }}</p>
                            </div>
                            <div class="mt-3 text-xs text-[#4B5563]">
                                <p>Class Teacher: {{ $teacher?->name ?? 'Not assigned' }}</p>
                                <p>Teacher Email: {{ $teacher?->email ?? 'Not available' }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No students linked to this parent account.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card title="Latest Result Summary" description="Most recent exam insight by child.">
                <div class="space-y-3">
                    @forelse ($summary['latest_result_summary'] as $entry)
                        @php($student = $summary['students']->firstWhere('id', $entry->student_id))
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $student?->user?->name }}</p>
                                <p class="text-xs text-[#4B5563]">{{ $entry->exam_name ?? 'Latest Exam' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-[#4338CA]">{{ number_format((float) $entry->average_total, 1) }}</p>
                                <a href="{{ route('parent.reports.report-card', [$student, $entry->exam_id]) }}" class="text-xs text-[#4338CA]">Download PDF</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No published results available yet.</p>
                    @endforelse
                </div>
            </x-card>
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="parent-premium">
            <x-card title="Progress vs Class Average" description="Compare child average to class performance.">
                <div class="space-y-3">
                    @forelse ($summary['progress_vs_class'] as $entry)
                        <div class="rounded-xl border border-[#E5E7EB] p-3">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold text-slate-900">{{ $entry->student_name }} • {{ $entry->class_name }}</p>
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $entry->difference >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $entry->difference >= 0 ? '+' : '' }}{{ number_format((float) $entry->difference, 1) }}
                                </span>
                            </div>
                            <div class="mt-2 text-xs text-[#6B7280]">Student: {{ number_format((float) $entry->student_average, 1) }} | Class: {{ number_format((float) $entry->class_average, 1) }}</div>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No class comparison data yet.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card title="Fee Timeline & Reminders" description="Open bills and due status.">
                <div class="space-y-3">
                    @forelse ($summary['fee_timeline'] as $timeline)
                        @php($statusClass = match($timeline->status) {
                            'overdue' => 'bg-rose-100 text-rose-700',
                            'due-soon' => 'bg-amber-100 text-amber-700',
                            'upcoming' => 'bg-sky-100 text-sky-700',
                            default => 'bg-slate-100 text-slate-700',
                        })
                        <div class="rounded-xl border border-[#E5E7EB] p-3">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold text-slate-900">{{ $timeline->student_name }} • {{ $timeline->fee_name }}</p>
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $statusClass }}">{{ strtoupper($timeline->status) }}</span>
                            </div>
                            <p class="mt-1 text-xs text-[#6B7280]">Due {{ $timeline->due_date ?? 'Not set' }} • Balance GHS {{ number_format((float) $timeline->balance, 2) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No pending fee bills.</p>
                    @endforelse
                </div>
            </x-card>
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="parent-finance-announcements">
            <x-card title="Fee History" description="Recent payment records for linked children.">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                        <thead class="bg-[#EEF2FF] text-left text-[#4B5563]">
                            <tr>
                                <th class="px-4 py-3 font-medium">Child</th>
                                <th class="px-4 py-3 font-medium">Fee</th>
                                <th class="px-4 py-3 font-medium">Amount</th>
                                <th class="px-4 py-3 font-medium">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5E7EB] bg-white">
                            @forelse ($summary['recent_payments'] as $payment)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-900">{{ $payment->student?->user?->name }}</td>
                                    <td class="px-4 py-3 text-[#4B5563]">{{ $payment->feeBill?->fee?->name ?? 'School Fee' }}</td>
                                    <td class="px-4 py-3 font-medium text-[#4338CA]">GHS {{ number_format((float) $payment->amount, 2) }}</td>
                                    <td class="px-4 py-3 text-[#4B5563]">{{ optional($payment->paid_at)->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 py-6 text-center text-[#4B5563]">No fee payments found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>

            <x-card title="Announcements & Homework" description="Latest notices relevant to parents.">
                <div class="space-y-3">
                    @forelse ($summary['announcements'] as $announcement)
                        <div class="rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <p class="text-sm font-medium text-slate-900">{{ $announcement->title }}</p>
                            <p class="mt-1 text-sm text-[#4B5563]">{{ \Illuminate\Support\Str::limit($announcement->body, 120) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No announcements yet.</p>
                    @endforelse
                </div>
            </x-card>
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="parent-contact">
            <x-card title="Contact Class Teacher" description="Send a message request to a teacher.">
                <form method="POST" action="{{ route('parent.contact-requests.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]" for="student_id">Student</label>
                        <select id="student_id" name="student_id" class="mt-1 w-full rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm text-slate-700 focus:border-[#93C5FD] focus:outline-none focus:ring-2 focus:ring-[#BFDBFE]" required>
                            <option value="">Select student</option>
                            @foreach ($summary['students'] as $student)
                                <option value="{{ $student->id }}">{{ $student->user?->name }} ({{ $student->schoolClass?->name }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]" for="teacher_id">Teacher (optional)</label>
                        <select id="teacher_id" name="teacher_id" class="mt-1 w-full rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm text-slate-700 focus:border-[#93C5FD] focus:outline-none focus:ring-2 focus:ring-[#BFDBFE]">
                            <option value="">Use class teacher</option>
                            @foreach ($summary['contact_teachers'] as $teacherProfile)
                                <option value="{{ $teacherProfile->id }}">{{ $teacherProfile->user?->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]" for="subject">Subject</label>
                        <input id="subject" name="subject" required class="mt-1 w-full rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm text-slate-700 focus:border-[#93C5FD] focus:outline-none focus:ring-2 focus:ring-[#BFDBFE]" placeholder="Discuss attendance pattern">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" required class="mt-1 w-full rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm text-slate-700 focus:border-[#93C5FD] focus:outline-none focus:ring-2 focus:ring-[#BFDBFE]" placeholder="Write your message to the class teacher"></textarea>
                    </div>
                    <button type="submit" class="rounded-xl bg-[#4F46E5] px-4 py-2 text-sm font-semibold text-white hover:bg-[#4338CA]">Send Message</button>
                </form>
            </x-card>

            <x-card title="Contact History" description="Recent parent communication requests.">
                <div class="space-y-3">
                    @forelse ($summary['contact_history'] as $history)
                        @php($statusClass = match($history->status) {
                            'open' => 'bg-amber-100 text-amber-700',
                            'resolved' => 'bg-emerald-100 text-emerald-700',
                            default => 'bg-slate-100 text-slate-700',
                        })
                        <div class="rounded-xl border border-[#E5E7EB] p-3">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold text-slate-900">{{ $history->subject }}</p>
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $statusClass }}">{{ strtoupper($history->status) }}</span>
                            </div>
                            <p class="mt-1 text-xs text-[#6B7280]">{{ $history->student?->user?->name }} • {{ $history->teacher?->user?->name ?? 'Class Teacher' }}</p>
                            <p class="mt-2 text-sm text-[#4B5563]">{{ \Illuminate\Support\Str::limit($history->message, 110) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No contact requests yet.</p>
                    @endforelse
                </div>
            </x-card>
        </section>

        <section data-widget="parent-payments">
            <x-card title="Digital Payment" description="Mobile money payment can be enabled later for direct fee settlement.">
                <div class="rounded-xl border border-dashed border-[#C7D2FE] bg-white px-4 py-4 text-sm text-[#4B5563]">
                    MoMo checkout integration placeholder: configure provider credentials and webhook flow when you are ready.
                </div>
            </x-card>
        </section>
    </div>
</x-app-layout>
