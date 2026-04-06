<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    @php($student = $summary['student'])

    <div class="grid gap-4 rounded-2xl border border-[#E5E7EB] bg-white p-4 md:grid-cols-[1fr,auto] md:items-center">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <label for="period" class="text-sm font-medium text-slate-700">Period</label>
            <select id="period" name="period" class="rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm text-slate-700 focus:border-[#93C5FD] focus:outline-none focus:ring-2 focus:ring-[#BFDBFE]">
                @foreach ($summary['period_labels'] as $key => $label)
                    <option value="{{ $key }}" @selected(($period ?? '30d') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-[#C2410C] px-3 py-2 text-sm font-semibold text-white hover:bg-[#9A3412]">Apply</button>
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
                                <a href="{{ route($savedView->route_name, $savedView->query ?? []) }}" class="truncate text-sm font-medium text-[#C2410C]">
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
        <section class="sms-reveal overflow-hidden rounded-2xl border border-[#FED7AA] bg-[#FFF7ED]" data-widget="student-hero">
            <div class="grid gap-0 lg:grid-cols-[1.2fr,0.8fr]">
                <div class="space-y-4 p-6 lg:p-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#C2410C]">Student Dashboard</p>
                    <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Focus on your classes, exams, and performance</h2>
                    <p class="text-sm leading-7 text-[#4B5563]">
                        See your timetable, recent results, upcoming exams, and school notices in one student-friendly space.
                    </p>
                    @if ($summary['upcoming_exams']->isNotEmpty())
                        <a href="{{ route('student.reports.report-card', $summary['upcoming_exams']->first()) }}" class="inline-flex rounded-xl bg-[#C2410C] px-4 py-2 text-sm font-semibold text-white hover:bg-[#9A3412]">
                            Download Report Card
                        </a>
                    @endif
                </div>
                <img
                    src="{{ asset('images/classroom-3.jpg') }}"
                    alt="Student learning"
                    class="h-52 w-full border-l border-[#FED7AA] object-cover lg:h-full"
                />
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5" data-widget="student-stats">
            <x-card title="My Class">
                <p class="text-2xl font-semibold text-[#C2410C]">{{ $student?->schoolClass?->name ?? 'N/A' }}</p>
            </x-card>
            <x-card title="My Subjects">
                <p class="text-3xl font-semibold text-[#C2410C]">{{ $summary['subjects']->count() }}</p>
            </x-card>
            <x-card title="Attendance %">
                <p class="text-3xl font-semibold text-[#C2410C]">{{ number_format((float) ($summary['attendance_percentage'] ?? 0), 1) }}%</p>
            </x-card>
            <x-card title="Recent Result Avg">
                <p class="text-3xl font-semibold text-[#C2410C]">{{ number_format((float) ($summary['result_average'] ?? 0), 1) }}</p>
            </x-card>
            <x-card title="Upcoming Exams">
                <p class="text-3xl font-semibold text-[#C2410C]">{{ $summary['upcoming_exams']->count() }}</p>
            </x-card>
        </section>

        <section class="grid gap-4 md:grid-cols-2" data-widget="student-kpis">
            @php($kpiMeta = [
                'attendance_percentage' => 'Attendance Momentum',
                'result_average' => 'Result Momentum',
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
                            <span class="w-full rounded-t bg-[#FDBA74]" style="height: {{ max(min((float) $point, 100), 4) }}px"></span>
                        @empty
                            <span class="text-xs text-[#6B7280]">No trend data.</span>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="student-main">
            <x-card title="Full Timetable" description="Your class schedule by day.">
                <div class="space-y-3">
                    @forelse ($summary['timetable'] as $entry)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $entry->subject?->name }}</p>
                                <p class="text-xs text-[#4B5563]">{{ $entry->day_of_week }} • Room {{ $entry->room ?: 'TBA' }}</p>
                            </div>
                            <span class="text-xs font-medium text-[#C2410C]">{{ $entry->starts_at }} - {{ $entry->ends_at }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No timetable entries yet.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card title="Upcoming Exams" description="Scheduled exams for your class.">
                <div class="space-y-3">
                    @forelse ($summary['upcoming_exams'] as $exam)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $exam->name }} • {{ $exam->term }} {{ $exam->year }}</p>
                                <p class="text-xs text-[#4B5563]">Starts: {{ optional($exam->starts_at)->format('d M Y') ?: 'TBA' }}</p>
                            </div>
                            <a href="{{ route('student.reports.report-card', $exam) }}" class="rounded-lg border border-[#FED7AA] px-2 py-1 text-xs font-medium text-[#C2410C]">PDF</a>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No upcoming exams available.</p>
                    @endforelse
                </div>
            </x-card>
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="student-goals-planner">
            <x-card title="Goal Tracker" description="Set and monitor your academic targets.">
                <form method="POST" action="{{ route('student.goals.upsert') }}" class="space-y-3">
                    @csrf
                    <div class="grid gap-3 md:grid-cols-2">
                        <div>
                            <label for="term" class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Term</label>
                            <input id="term" name="term" value="{{ old('term', $summary['active_goal']?->term) }}" class="mt-1 w-full rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm focus:border-[#FDBA74] focus:outline-none focus:ring-2 focus:ring-[#FFEDD5]">
                        </div>
                        <div>
                            <label for="year" class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Year</label>
                            <input id="year" name="year" value="{{ old('year', $summary['active_goal']?->year) }}" class="mt-1 w-full rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm focus:border-[#FDBA74] focus:outline-none focus:ring-2 focus:ring-[#FFEDD5]">
                        </div>
                    </div>
                    <div class="grid gap-3 md:grid-cols-2">
                        <div>
                            <label for="target_average" class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Target Average</label>
                            <input id="target_average" name="target_average" type="number" min="0" max="100" step="0.01" value="{{ old('target_average', $summary['active_goal']?->target_average) }}" class="mt-1 w-full rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm focus:border-[#FDBA74] focus:outline-none focus:ring-2 focus:ring-[#FFEDD5]">
                        </div>
                        <div>
                            <label for="target_attendance" class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Target Attendance %</label>
                            <input id="target_attendance" name="target_attendance" type="number" min="0" max="100" step="0.01" value="{{ old('target_attendance', $summary['active_goal']?->target_attendance) }}" class="mt-1 w-full rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm focus:border-[#FDBA74] focus:outline-none focus:ring-2 focus:ring-[#FFEDD5]">
                        </div>
                    </div>
                    <div>
                        <label for="target_grade" class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Target Grade</label>
                        <input id="target_grade" name="target_grade" value="{{ old('target_grade', $summary['active_goal']?->target_grade) }}" class="mt-1 w-full rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm focus:border-[#FDBA74] focus:outline-none focus:ring-2 focus:ring-[#FFEDD5]">
                    </div>
                    <div>
                        <label for="notes" class="text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Notes</label>
                        <textarea id="notes" name="notes" rows="3" class="mt-1 w-full rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm focus:border-[#FDBA74] focus:outline-none focus:ring-2 focus:ring-[#FFEDD5]">{{ old('notes', $summary['active_goal']?->notes) }}</textarea>
                    </div>
                    <button type="submit" class="rounded-xl bg-[#C2410C] px-4 py-2 text-sm font-semibold text-white hover:bg-[#9A3412]">Update Goal</button>
                </form>

                @if ($summary['goal_progress'])
                    <div class="mt-5 space-y-3 rounded-xl border border-[#E5E7EB] bg-[#FFF7ED] p-3">
                        <div>
                            <div class="mb-1 flex items-center justify-between text-xs text-[#6B7280]">
                                <span>Average Progress</span>
                                <span>{{ number_format((float) $summary['goal_progress']->average_progress, 1) }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-[#FED7AA]">
                                <div class="h-2 rounded-full bg-[#C2410C]" style="width: {{ min(max((float) $summary['goal_progress']->average_progress, 0), 100) }}%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="mb-1 flex items-center justify-between text-xs text-[#6B7280]">
                                <span>Attendance Progress</span>
                                <span>{{ number_format((float) $summary['goal_progress']->attendance_progress, 1) }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-[#FED7AA]">
                                <div class="h-2 rounded-full bg-[#C2410C]" style="width: {{ min(max((float) $summary['goal_progress']->attendance_progress, 0), 100) }}%"></div>
                            </div>
                        </div>
                    </div>
                @endif
            </x-card>

            <x-card title="Study Planner" description="Track tasks and exam prep items.">
                <form method="POST" action="{{ route('student.planner.store') }}" class="grid gap-3 md:grid-cols-2">
                    @csrf
                    <input name="title" required placeholder="Task title" class="rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm focus:border-[#FDBA74] focus:outline-none focus:ring-2 focus:ring-[#FFEDD5]">
                    <input name="due_date" type="date" class="rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm focus:border-[#FDBA74] focus:outline-none focus:ring-2 focus:ring-[#FFEDD5]">
                    <select name="type" class="rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm focus:border-[#FDBA74] focus:outline-none focus:ring-2 focus:ring-[#FFEDD5]">
                        <option value="task">Task</option>
                        <option value="assignment">Assignment</option>
                        <option value="exam_prep">Exam Prep</option>
                    </select>
                    <input name="notes" placeholder="Notes (optional)" class="rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm focus:border-[#FDBA74] focus:outline-none focus:ring-2 focus:ring-[#FFEDD5]">
                    <button type="submit" class="md:col-span-2 rounded-xl bg-[#C2410C] px-4 py-2 text-sm font-semibold text-white hover:bg-[#9A3412]">Add Planner Item</button>
                </form>

                <div class="mt-4 flex gap-2 text-xs">
                    <span class="rounded-full bg-slate-100 px-2 py-1 text-slate-700">Pending: {{ $summary['planner_summary']['pending'] }}</span>
                    <span class="rounded-full bg-amber-100 px-2 py-1 text-amber-700">In Progress: {{ $summary['planner_summary']['in_progress'] }}</span>
                    <span class="rounded-full bg-emerald-100 px-2 py-1 text-emerald-700">Done: {{ $summary['planner_summary']['done'] }}</span>
                </div>

                <div class="mt-4 space-y-2">
                    @forelse ($summary['planner_items'] as $item)
                        <div class="rounded-xl border border-[#E5E7EB] p-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-sm font-semibold text-slate-900">{{ $item->title }}</p>
                                <p class="text-xs text-[#6B7280]">{{ $item->due_date?->format('d M Y') ?? 'No due date' }}</p>
                            </div>
                            <p class="mt-1 text-xs text-[#6B7280]">{{ ucfirst(str_replace('_', ' ', $item->type)) }}</p>
                            <div class="mt-2 flex flex-wrap items-center gap-2">
                                <form method="POST" action="{{ route('student.planner.update', $item) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="pending">
                                    <button class="rounded-lg border border-[#D1D5DB] px-2 py-1 text-xs {{ $item->status === 'pending' ? 'bg-slate-100 font-semibold text-slate-700' : 'text-slate-600' }}">Pending</button>
                                </form>
                                <form method="POST" action="{{ route('student.planner.update', $item) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="in_progress">
                                    <button class="rounded-lg border border-[#D1D5DB] px-2 py-1 text-xs {{ $item->status === 'in_progress' ? 'bg-amber-100 font-semibold text-amber-700' : 'text-slate-600' }}">In Progress</button>
                                </form>
                                <form method="POST" action="{{ route('student.planner.update', $item) }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="done">
                                    <button class="rounded-lg border border-[#D1D5DB] px-2 py-1 text-xs {{ $item->status === 'done' ? 'bg-emerald-100 font-semibold text-emerald-700' : 'text-slate-600' }}">Done</button>
                                </form>
                                <form method="POST" action="{{ route('student.planner.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-lg border border-rose-200 bg-rose-50 px-2 py-1 text-xs font-semibold text-rose-700">Delete</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No planner items yet.</p>
                    @endforelse
                </div>
            </x-card>
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="student-secondary">
            <x-card title="CA / Exam Results" description="Latest published scores and grades.">
                <div class="space-y-3">
                    @forelse ($summary['recent_results'] as $result)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $result->subject?->name }}</p>
                                <p class="text-xs text-[#4B5563]">{{ $result->exam?->name }} • Grade {{ $result->grade }}</p>
                            </div>
                            <p class="text-sm font-semibold text-[#C2410C]">{{ number_format((float) $result->total, 1) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No results recorded yet.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card title="Assignments / Notices" description="Recent school communications for students.">
                <div class="space-y-3">
                    @forelse ($summary['announcements'] as $announcement)
                        <div class="rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <p class="text-sm font-medium text-slate-900">{{ $announcement->title }}</p>
                            <p class="mt-1 text-sm text-[#4B5563]">{{ \Illuminate\Support\Str::limit($announcement->body, 105) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No announcements posted.</p>
                    @endforelse
                </div>
            </x-card>
        </section>
    </div>
</x-app-layout>
