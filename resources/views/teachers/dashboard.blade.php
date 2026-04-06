<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <div class="grid gap-4 rounded-2xl border border-[#E5E7EB] bg-white p-4 md:grid-cols-[1fr,auto] md:items-center">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <label for="period" class="text-sm font-medium text-slate-700">Period</label>
            <select id="period" name="period" class="rounded-xl border border-[#D1D5DB] px-3 py-2 text-sm text-slate-700 focus:border-[#93C5FD] focus:outline-none focus:ring-2 focus:ring-[#BFDBFE]">
                @foreach ($summary['period_labels'] as $key => $label)
                    <option value="{{ $key }}" @selected(($period ?? '30d') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-[#0891B2] px-3 py-2 text-sm font-semibold text-white hover:bg-[#0E7490]">Apply</button>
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
                                <a href="{{ route($savedView->route_name, $savedView->query ?? []) }}" class="truncate text-sm font-medium text-[#0E7490]">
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
        <section class="sms-reveal overflow-hidden rounded-2xl border border-[#A5F3FC] bg-[#ECFEFF]" data-widget="teacher-hero">
            <div class="grid gap-0 lg:grid-cols-[1.2fr,0.8fr]">
                <div class="space-y-4 p-6 lg:p-8">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#0891B2]">Teacher Dashboard</p>
                    <h2 class="text-2xl font-semibold tracking-tight text-slate-900">Manage class teaching, attendance, and exam marks</h2>
                    <p class="text-sm leading-7 text-[#4B5563]">
                        Work through today’s class schedule, attendance, and score entry from one focused workspace.
                    </p>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('teacher.attendance.create') }}" class="rounded-xl bg-[#0891B2] px-4 py-2 text-sm font-semibold text-white hover:bg-[#0E7490]" wire:navigate>Take Attendance</a>
                        <a href="{{ route('teacher.results.create') }}" class="rounded-xl border border-[#A5F3FC] bg-white px-4 py-2 text-sm font-semibold text-[#0E7490] hover:bg-[#CFFAFE]" wire:navigate>Enter Marks</a>
                        <a href="{{ route('teacher.results.index') }}" class="rounded-xl border border-[#A5F3FC] bg-white px-4 py-2 text-sm font-semibold text-[#0E7490] hover:bg-[#CFFAFE]" wire:navigate>View Results</a>
                    </div>
                </div>
                <img
                    src="{{ asset('images/classroom-3.jpg') }}"
                    alt="Teacher in class"
                    class="h-52 w-full border-l border-[#A5F3FC] object-cover lg:h-full"
                />
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5" data-widget="teacher-stats">
            <x-card title="My Classes">
                <p class="text-3xl font-semibold text-[#0E7490]">{{ $summary['classes']->count() }}</p>
            </x-card>
            <x-card title="My Subjects">
                <p class="text-3xl font-semibold text-[#0E7490]">{{ $summary['subjects']->count() }}</p>
            </x-card>
            <x-card title="Students Assigned">
                <p class="text-3xl font-semibold text-[#0E7490]">{{ $summary['students_assigned'] }}</p>
            </x-card>
            <x-card title="Attendance Today">
                <p class="text-3xl font-semibold text-[#0E7490]">{{ $summary['today_attendance'] }}</p>
            </x-card>
            <x-card title="Pending Results">
                <p class="text-3xl font-semibold text-[#0E7490]">{{ $summary['pending_results'] }}</p>
            </x-card>
        </section>

        <section class="grid gap-4 md:grid-cols-2" data-widget="teacher-kpis">
            @php($kpiMeta = [
                'today_attendance' => 'Attendance Movement',
                'pending_results' => 'Results Entry Movement',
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
                            <span class="w-full rounded-t bg-[#A5F3FC]" style="height: {{ max(min((float) $point, 100), 4) }}px"></span>
                        @empty
                            <span class="text-xs text-[#6B7280]">No trend data.</span>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="teacher-main">
            <x-card title="Upcoming Lessons" description="Today’s timetable entries.">
                <div class="space-y-3">
                    @forelse ($summary['today_lessons'] as $entry)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $entry->subject?->name }} • {{ $entry->schoolClass?->name }}</p>
                                <p class="text-xs text-[#4B5563]">{{ $entry->room ?: 'Room not set' }}</p>
                            </div>
                            <span class="text-xs font-medium text-[#0E7490]">{{ $entry->starts_at }} - {{ $entry->ends_at }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No lessons scheduled for today.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card title="Assigned Exams" description="Exam cycles tied to your classes.">
                <div class="space-y-3">
                    @forelse ($summary['assigned_exams'] as $exam)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-slate-900">{{ $exam->name }} • {{ $exam->term }} {{ $exam->year }}</p>
                                <p class="text-xs text-[#4B5563]">{{ $exam->schoolClass?->name }}</p>
                            </div>
                            <span class="text-xs text-[#0E7490]">{{ optional($exam->starts_at)->format('d M Y') ?: 'TBA' }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No assigned exams found.</p>
                    @endforelse
                </div>
            </x-card>
        </section>

        <section class="grid gap-6 xl:grid-cols-3" data-widget="teacher-premium">
            <x-card title="Grading Progress" description="Completion level by subject.">
                <div class="space-y-3">
                    @forelse ($summary['grading_progress'] as $progress)
                        <div class="rounded-xl border border-[#E5E7EB] p-3">
                            <div class="mb-2 flex items-center justify-between">
                                <p class="text-sm font-semibold text-slate-900">{{ $progress->subject_name }}</p>
                                <span class="text-xs font-semibold text-[#0E7490]">{{ number_format((float) $progress->completion, 1) }}%</span>
                            </div>
                            <p class="text-xs text-[#6B7280]">{{ $progress->class_name }} • {{ $progress->entered }}/{{ $progress->expected }}</p>
                            <div class="mt-2 h-2 rounded-full bg-[#E5E7EB]">
                                <div class="h-2 rounded-full bg-[#0891B2]" style="width: {{ min(max((float) $progress->completion, 0), 100) }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No grading tracker data available yet.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card title="Attendance Shortcuts" description="Latest attendance snapshots by class.">
                <div class="space-y-3">
                    @forelse ($summary['attendance_shortcuts'] as $entry)
                        <div class="rounded-xl border border-[#E5E7EB] p-3">
                            <p class="text-sm font-semibold text-slate-900">{{ $entry->class_name }}</p>
                            <p class="text-xs text-[#6B7280]">{{ $entry->date ?: 'No attendance taken yet' }}</p>
                            <div class="mt-2 flex gap-2 text-xs">
                                <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-emerald-700">P {{ $entry->present }}</span>
                                <span class="rounded-full bg-rose-100 px-2 py-0.5 text-rose-700">A {{ $entry->absent }}</span>
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-amber-700">L {{ $entry->late }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No attendance snapshots found.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card title="Frequent Absentees" description="Students absent most within selected period.">
                <div class="space-y-3">
                    @forelse ($summary['frequent_absentees'] as $entry)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] px-3 py-2">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $entry->student?->user?->name }}</p>
                                <p class="text-xs text-[#6B7280]">{{ $entry->schoolClass?->name }}</p>
                            </div>
                            <span class="rounded-full bg-rose-100 px-2 py-0.5 text-xs font-semibold text-rose-700">{{ $entry->absent_total }} absences</span>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No absentee alerts for this period.</p>
                    @endforelse
                </div>
            </x-card>
        </section>

        <section class="grid gap-6 xl:grid-cols-2" data-widget="teacher-secondary">
            <x-card title="My Classes" description="Class ownership and student volume.">
                <div class="space-y-3">
                    @forelse ($summary['classes'] as $class)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <div>
                                <p class="font-medium text-slate-900">{{ $class->name }}</p>
                                <p class="text-xs text-[#4B5563]">{{ $class->level }}</p>
                            </div>
                            <span class="text-sm font-medium text-[#0E7490]">{{ $class->students_count }} students</span>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No classes assigned.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card title="Recent Notices" description="Latest teacher-facing announcements.">
                <div class="space-y-3">
                    @forelse ($summary['announcements'] as $announcement)
                        <div class="rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <p class="text-sm font-medium text-slate-900">{{ $announcement->title }}</p>
                            <p class="mt-1 text-sm text-[#4B5563]">{{ \Illuminate\Support\Str::limit($announcement->body, 95) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No notices posted.</p>
                    @endforelse
                </div>
            </x-card>
        </section>

        <section data-widget="teacher-activity">
            <x-card title="Recent Activities" description="Your latest system activity logs.">
                <div class="space-y-3">
                    @forelse ($summary['recent_activities'] as $activity)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white px-4 py-3">
                            <p class="text-sm font-medium text-slate-900">{{ $activity->description }}</p>
                            <span class="text-xs text-[#4B5563]">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No recent activities yet.</p>
                    @endforelse
                </div>
            </x-card>
        </section>
    </div>
</x-app-layout>
