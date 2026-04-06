<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    @php
        $currentUser = auth()->user();
        $canManageStudents = $currentUser?->hasAnyRole(['Super Admin', 'Admin', 'Accountant']);
        $canManageAcademics = $currentUser?->hasAnyRole(['Super Admin', 'Admin', 'Accountant']);
        $canManageUsers = $currentUser?->hasRole('Super Admin');
        $totalMatches = collect($results)->sum(fn ($group) => $group->count());
    @endphp

    <x-card title="Global Search" description="Search across records, academics, payments, users, and announcements.">
        <form method="GET" action="{{ route('search.index') }}" class="grid gap-3 md:grid-cols-[1fr,auto]">
            <x-text-input
                name="q"
                :value="$query"
                placeholder="Search students, classes, subjects, payments, announcements..."
                autocomplete="off"
                autofocus
            />
            <x-primary-button class="justify-center">Search</x-primary-button>
        </form>

        @if ($query === '')
            <p class="mt-6 text-sm text-[#4B5563]">Type a keyword to start searching.</p>
        @else
            <div class="mt-6 flex flex-wrap items-center gap-2 text-xs">
                <span class="rounded-full bg-[#EFF6FF] px-2.5 py-1 font-medium text-[#1D4ED8]">Query: {{ $query }}</span>
                <span class="rounded-full bg-slate-100 px-2.5 py-1 font-medium text-slate-700">Matches: {{ $totalMatches }}</span>
            </div>
        @endif
    </x-card>

    @if ($query !== '')
        <div class="grid gap-6 xl:grid-cols-2">
            <x-card title="Students" description="Admission, profile, and class records.">
                <div class="space-y-2">
                    @forelse ($results['students'] as $student)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white p-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $student->user?->name }}</p>
                                <p class="truncate text-xs text-[#4B5563]">{{ $student->admission_no }} • {{ $student->schoolClass?->name ?? 'No class' }}</p>
                            </div>
                            @if ($canManageStudents)
                                <a href="{{ route('admin.students.show', $student) }}" class="rounded-lg border border-[#D1D5DB] px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-[#F8FAFC]" wire:navigate>Open</a>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No student match.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card title="Classes & Subjects" description="Teaching structure and curriculum records.">
                <div class="space-y-4">
                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Classes</p>
                        <div class="space-y-2">
                            @forelse ($results['classes'] as $class)
                                <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white p-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ $class->name }}</p>
                                        <p class="truncate text-xs text-[#4B5563]">{{ $class->level ?? 'Level not set' }} • {{ $class->students_count }} students</p>
                                    </div>
                                    @if ($canManageAcademics)
                                        <a href="{{ route('admin.classes.index', ['search' => $class->name]) }}" class="rounded-lg border border-[#D1D5DB] px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-[#F8FAFC]" wire:navigate>Open</a>
                                    @endif
                                </div>
                            @empty
                                <p class="text-sm text-[#4B5563]">No class match.</p>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#6B7280]">Subjects</p>
                        <div class="space-y-2">
                            @forelse ($results['subjects'] as $subject)
                                <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white p-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-slate-900">{{ $subject->name }}</p>
                                        <p class="truncate text-xs text-[#4B5563]">{{ $subject->schoolClass?->name ?? 'Unassigned class' }} • {{ $subject->teacher?->user?->name ?? 'No teacher' }}</p>
                                    </div>
                                    @if ($canManageAcademics)
                                        <a href="{{ route('admin.subjects.index', ['class_id' => $subject->class_id]) }}" class="rounded-lg border border-[#D1D5DB] px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-[#F8FAFC]" wire:navigate>Open</a>
                                    @endif
                                </div>
                            @empty
                                <p class="text-sm text-[#4B5563]">No subject match.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </x-card>

            <x-card title="Payments" description="Recent fee collection records matching your query.">
                <div class="space-y-2">
                    @forelse ($results['payments'] as $payment)
                        <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white p-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $payment->student?->user?->name ?? 'Unknown student' }}</p>
                                <p class="truncate text-xs text-[#4B5563]">{{ $payment->reference ?: 'No reference' }} • {{ number_format((float) $payment->amount, 2) }}</p>
                            </div>
                            @if ($canManageStudents)
                                <a href="{{ route('admin.payments.index', ['search' => $payment->reference]) }}" class="rounded-lg border border-[#D1D5DB] px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-[#F8FAFC]" wire:navigate>Open</a>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No payment match.</p>
                    @endforelse
                </div>
            </x-card>

            <x-card title="Announcements" description="School communication updates.">
                <div class="space-y-2">
                    @forelse ($results['announcements'] as $announcement)
                        <div class="rounded-xl border border-[#E5E7EB] bg-white p-3">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-sm font-semibold text-slate-900">{{ $announcement->title }}</p>
                                <span class="rounded-full bg-slate-100 px-2 py-1 text-[11px] font-medium uppercase text-slate-600">{{ $announcement->audience }}</span>
                            </div>
                            <p class="mt-1 text-xs text-[#4B5563]">{{ \Illuminate\Support\Str::limit($announcement->body, 120) }}</p>
                            @if ($canManageAcademics)
                                <a href="{{ route('admin.announcements.index') }}" class="mt-2 inline-flex rounded-lg border border-[#D1D5DB] px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-[#F8FAFC]" wire:navigate>Open Announcements</a>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-[#4B5563]">No announcement match.</p>
                    @endforelse
                </div>
            </x-card>

            @if ($canManageUsers)
                <x-card title="Users" description="Platform users by role and account metadata.">
                    <div class="space-y-2">
                        @forelse ($results['users'] as $account)
                            <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white p-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $account->name }}</p>
                                    <p class="truncate text-xs text-[#4B5563]">{{ $account->email }} • {{ $account->role }}</p>
                                </div>
                                <a href="{{ route('superadmin.users.index', ['search' => $account->email]) }}" class="rounded-lg border border-[#D1D5DB] px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-[#F8FAFC]" wire:navigate>Open</a>
                            </div>
                        @empty
                            <p class="text-sm text-[#4B5563]">No user match.</p>
                        @endforelse
                    </div>
                </x-card>
            @endif

            @if ($canManageUsers)
                <x-card title="Teachers" description="Teaching staff records and profiles.">
                    <div class="space-y-2">
                        @forelse ($results['teachers'] as $teacher)
                            <div class="flex items-center justify-between rounded-xl border border-[#E5E7EB] bg-white p-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $teacher->user?->name }}</p>
                                    <p class="truncate text-xs text-[#4B5563]">{{ $teacher->staff_id ?: 'No staff ID' }} • {{ $teacher->specialization ?: 'General' }}</p>
                                </div>
                                <a href="{{ route('superadmin.users.index', ['role' => 'Teacher', 'search' => $teacher->user?->email]) }}" class="rounded-lg border border-[#D1D5DB] px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-[#F8FAFC]" wire:navigate>Open</a>
                            </div>
                        @empty
                            <p class="text-sm text-[#4B5563]">No teacher match.</p>
                        @endforelse
                    </div>
                </x-card>
            @endif
        </div>
    @endif
</x-app-layout>
