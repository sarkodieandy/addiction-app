@props(['title' => null, 'breadcrumbs' => []])

@php
    $currentUser = auth()->user();
    $avatar = match ($currentUser?->role) {
        'Teacher' => asset('images/graduate.png'),
        'Parent' => asset('images/graduate.png'),
        'Student' => asset('images/graduate.png'),
        default => asset('images/graduate.png'),
    };

    $notifications = $currentUser?->userNotifications()->latest()->take(8)->get() ?? collect();
    $unreadCount = $currentUser?->userNotifications()->whereNull('read_at')->count() ?? 0;
    $isImpersonating = session()->has('impersonator_id');

    $quickLinks = collect([
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Search Center', 'url' => route('search.index')],
    ]);
    $quickActions = collect();

    if ($currentUser?->hasAnyRole(['Super Admin', 'Admin', 'Accountant'])) {
        $quickLinks = $quickLinks->merge([
            ['label' => 'Students', 'url' => route('admin.students.index')],
            ['label' => 'Classes', 'url' => route('admin.classes.index')],
            ['label' => 'Subjects', 'url' => route('admin.subjects.index')],
            ['label' => 'Payments', 'url' => route('admin.payments.index')],
            ['label' => 'Announcements', 'url' => route('admin.announcements.index')],
            ['label' => 'Attendance', 'url' => route('admin.attendance.index')],
            ['label' => 'Exams', 'url' => route('admin.exams.index')],
        ]);

        $quickActions = $quickActions->merge([
            ['label' => 'Add Student', 'url' => route('admin.students.create')],
            ['label' => 'Create Class', 'url' => route('admin.classes.create')],
            ['label' => 'Create Subject', 'url' => route('admin.subjects.create')],
            ['label' => 'Record Payment', 'url' => route('admin.payments.create')],
            ['label' => 'Publish Announcement', 'url' => route('admin.announcements.create')],
        ]);
    }

    if ($currentUser?->hasRole('Teacher')) {
        $quickLinks = $quickLinks->merge([
            ['label' => 'Teacher Dashboard', 'url' => route('teacher.dashboard')],
            ['label' => 'Take Attendance', 'url' => route('teacher.attendance.create')],
            ['label' => 'Enter Results', 'url' => route('teacher.results.create')],
        ]);

        $quickActions = $quickActions->merge([
            ['label' => 'Take Attendance', 'url' => route('teacher.attendance.create')],
            ['label' => 'Enter Results', 'url' => route('teacher.results.create')],
        ]);
    }

    if ($currentUser?->hasRole('Parent')) {
        $quickLinks = $quickLinks->merge([
            ['label' => 'Parent Dashboard', 'url' => route('parent.dashboard')],
        ]);

        $quickActions = $quickActions->merge([
            ['label' => 'Open Parent Dashboard', 'url' => route('parent.dashboard')],
        ]);
    }

    if ($currentUser?->hasRole('Student')) {
        $quickLinks = $quickLinks->merge([
            ['label' => 'Student Dashboard', 'url' => route('student.dashboard')],
        ]);

        $quickActions = $quickActions->merge([
            ['label' => 'Open Student Dashboard', 'url' => route('student.dashboard')],
        ]);
    }

    if ($currentUser?->hasRole('Super Admin')) {
        $quickLinks = $quickLinks->merge([
            ['label' => 'User Lifecycle', 'url' => route('superadmin.users.index')],
            ['label' => 'Security Center', 'url' => route('superadmin.security.index')],
            ['label' => 'Audit Logs', 'url' => route('superadmin.audit.index')],
            ['label' => 'Backups', 'url' => route('superadmin.backups.index')],
        ]);

        $quickActions = $quickActions->merge([
            ['label' => 'Create User', 'url' => route('superadmin.users.index')],
            ['label' => 'Open Security Center', 'url' => route('superadmin.security.index')],
            ['label' => 'Run Approval Workflow', 'url' => route('superadmin.approvals.index')],
            ['label' => 'Open Communications', 'url' => route('superadmin.communications.index')],
        ]);
    }

    $quickLinks = $quickLinks->unique('url')->values();
    $quickActions = $quickActions->unique('url')->values();
@endphp

<header class="sms-slide-down sticky top-0 z-20 border-b border-[#D6E3F5] bg-white/95 backdrop-blur">
    <div class="flex flex-col gap-4 px-4 py-4 sm:px-6 lg:px-8">
        <details class="rounded-xl border border-[#BFDBFE] bg-[#EFF6FF] p-3 md:hidden">
            <summary class="cursor-pointer text-sm font-medium text-[#1D4ED8]">Navigation</summary>
            <div class="mt-3 grid gap-2 text-sm">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-[#1D4ED8] hover:bg-white" wire:navigate>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9.75V21h13.5V9.75" />
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('search.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-[#1D4ED8] hover:bg-white" wire:navigate>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 15.75-2.489-2.489m0 0A3.75 3.75 0 1 0 8.51 8.51a3.75 3.75 0 0 0 4.751 4.751Z" />
                    </svg>
                    <span>Search Center</span>
                </a>
                @hasanyrole('Super Admin|Admin|Accountant')
                    <a href="{{ route('admin.students.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-[#1D4ED8] hover:bg-white" wire:navigate>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.25a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 19.5a5.25 5.25 0 0 1 10.5 0" />
                        </svg>
                        <span>Students</span>
                    </a>
                    <a href="{{ route('admin.fees.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-[#1D4ED8] hover:bg-white" wire:navigate>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25A2.25 2.25 0 0 1 4.5 6h15A2.25 2.25 0 0 1 21.75 8.25v7.5A2.25 2.25 0 0 1 19.5 18h-15a2.25 2.25 0 0 1-2.25-2.25v-7.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12h3" />
                        </svg>
                        <span>Fees</span>
                    </a>
                @endhasanyrole
                @role('Super Admin')
                    <a href="{{ route('superadmin.dashboard') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-[#1D4ED8] hover:bg-white" wire:navigate>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h7.5v7.5h-7.5V4.5Zm9 0h7.5v4.5h-7.5V4.5Zm0 6h7.5v9h-7.5v-9Zm-9 3h7.5v6h-7.5v-6Z" />
                        </svg>
                        <span>Super Admin</span>
                    </a>
                @endrole
                @role('Teacher')
                    <a href="{{ route('teacher.attendance.create') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-[#1D4ED8] hover:bg-white" wire:navigate>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v2.25M15.75 3v2.25M3.75 8.25h16.5M4.5 5.25h15A.75.75 0 0 1 20.25 6v13.5a.75.75 0 0 1-.75.75h-15a.75.75 0 0 1-.75-.75V6a.75.75 0 0 1 .75-.75Z" />
                        </svg>
                        <span>Attendance</span>
                    </a>
                @endrole
            </div>
        </details>

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="space-y-1">
                @if (count($breadcrumbs))
                    <nav class="flex items-center gap-2 text-sm text-[#4B5563]">
                        @foreach ($breadcrumbs as $crumb)
                            <span>{{ $crumb }}</span>
                            @if (! $loop->last)
                                <span>/</span>
                            @endif
                        @endforeach
                    </nav>
                @endif

                @if ($title)
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">{{ $title }}</h1>
                @endif

                @if (trim((string) $slot))
                    <div class="text-sm text-[#4B5563]">{{ $slot }}</div>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-3 rounded-2xl border border-[#E2E8F0] bg-white px-3 py-2 shadow-[0_8px_24px_rgba(15,23,42,0.07)]">
                <button
                    type="button"
                    class="inline-flex items-center gap-2 rounded-xl border border-[#D0D9E6] bg-white px-3 py-2 text-sm font-semibold text-[#1E293B] shadow-[0_4px_14px_rgba(15,23,42,0.08)] transition hover:border-[#93C5FD] hover:bg-[#F8FAFC] hover:shadow-[0_8px_18px_rgba(37,99,235,0.12)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#93C5FD] focus-visible:ring-offset-2 focus-visible:ring-offset-white"
                    data-command-open
                >
                    <svg class="h-4 w-4 text-[#2563EB]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 15.75-2.489-2.489m0 0A3.75 3.75 0 1 0 8.51 8.51a3.75 3.75 0 0 0 4.751 4.751Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 7.5h3m-1.5-1.5v3" />
                    </svg>
                    <span>Quick Find</span>
                    <span class="rounded-md border border-[#E2E8F0] bg-[#F8FAFC] px-1.5 py-0.5 text-xs text-[#4B5563]">⌘K</span>
                </button>

                @if ($quickActions->isNotEmpty())
                    <details class="relative">
                        <summary class="list-none">
                            <span class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#D0D9E6] bg-white px-3 py-2 text-sm font-semibold text-[#1E293B] shadow-[0_4px_14px_rgba(15,23,42,0.08)] transition hover:border-[#93C5FD] hover:bg-[#F8FAFC] hover:shadow-[0_8px_18px_rgba(37,99,235,0.12)]">
                                <svg class="h-4 w-4 text-[#2563EB]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                <span>Quick Actions</span>
                            </span>
                        </summary>
                        <div class="absolute right-0 z-30 mt-2 w-64 rounded-2xl border border-[#E2E8F0] bg-white p-2 shadow-[0_16px_40px_rgba(15,23,42,0.16)]">
                            @foreach ($quickActions as $action)
                                <a
                                    href="{{ $action['url'] }}"
                                    class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-[#EFF6FF] hover:text-[#1D4ED8]"
                                    wire:navigate
                                >
                                    {{ $action['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </details>
                @endif

                <details class="relative">
                    <summary class="list-none">
                        <span class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-[#D0D9E6] bg-white px-3 py-2 text-sm font-semibold text-[#1E293B] shadow-[0_4px_14px_rgba(15,23,42,0.08)] transition hover:border-[#93C5FD] hover:bg-[#F8FAFC] hover:shadow-[0_8px_18px_rgba(37,99,235,0.12)]">
                            <svg class="h-4 w-4 text-[#2563EB]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 1-2.857.168 23.848 23.848 0 0 1-2.857-.168m5.714 0a3 3 0 1 1-5.714 0m5.714 0a8.967 8.967 0 0 0 1.285-4.582V9.75a4.5 4.5 0 1 0-9 0v2.75a8.967 8.967 0 0 0 1.285 4.582" />
                            </svg>
                            <span>Alerts</span>
                            @if ($unreadCount > 0)
                                <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-[#2563EB] px-1.5 text-xs font-bold text-white">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
                            @endif
                        </span>
                    </summary>
                    <div class="absolute right-0 z-30 mt-2 w-[22rem] rounded-2xl border border-[#E2E8F0] bg-white p-3 shadow-[0_16px_40px_rgba(15,23,42,0.16)]">
                        <div class="mb-3 flex items-center justify-between">
                            <p class="text-sm font-semibold text-slate-900">Notifications</p>
                            <form method="POST" action="{{ route('notifications.read-all') }}">
                                @csrf
                                <button type="submit" class="rounded-lg border border-[#D0D9E6] px-2 py-1 text-xs font-semibold text-[#1E293B] hover:bg-[#F8FAFC]">Mark all read</button>
                            </form>
                        </div>
                        <div class="max-h-80 space-y-2 overflow-y-auto pr-1">
                            @forelse ($notifications as $notification)
                                <div class="rounded-xl border {{ $notification->read_at ? 'border-[#E5E7EB] bg-white' : 'border-[#BFDBFE] bg-[#EFF6FF]' }} p-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">{{ $notification->title }}</p>
                                            @if ($notification->body)
                                                <p class="mt-1 text-xs text-[#4B5563]">{{ \Illuminate\Support\Str::limit($notification->body, 120) }}</p>
                                            @endif
                                            <p class="mt-1 text-[11px] text-[#6B7280]">{{ $notification->created_at?->diffForHumans() }}</p>
                                        </div>
                                        @if (! $notification->read_at)
                                            <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                                @csrf
                                                <button type="submit" class="rounded-md border border-[#D0D9E6] px-2 py-1 text-[11px] font-semibold text-[#1E293B] hover:bg-white">Read</button>
                                            </form>
                                        @endif
                                    </div>
                                    @if ($notification->url)
                                        <a href="{{ $notification->url }}" class="mt-2 inline-flex text-xs font-semibold text-[#2563EB]" wire:navigate>Open</a>
                                    @endif
                                </div>
                            @empty
                                <p class="rounded-xl border border-dashed border-[#D1D5DB] px-3 py-6 text-center text-xs text-[#6B7280]">No notifications yet.</p>
                            @endforelse
                        </div>
                    </div>
                </details>

                <div class="hidden text-right md:block">
                    <p class="text-sm font-medium text-slate-900">{{ $currentUser?->name }}</p>
                    <p class="text-xs text-[#4B5563]">{{ $currentUser?->role }}</p>
                </div>

                <img src="{{ $avatar }}" alt="Profile photo" class="h-10 w-10 rounded-full border border-[#BFDBFE] object-cover" />

                <a href="{{ route('profile') }}" class="inline-flex items-center gap-2 rounded-xl border border-[#D0D9E6] bg-white px-3 py-2 text-sm font-semibold text-[#1E293B] shadow-[0_4px_14px_rgba(15,23,42,0.08)] transition hover:border-[#93C5FD] hover:bg-[#F8FAFC] hover:shadow-[0_8px_18px_rgba(37,99,235,0.12)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#93C5FD] focus-visible:ring-offset-2 focus-visible:ring-offset-white" wire:navigate>
                    <svg class="h-4 w-4 text-[#2563EB]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.923 17.923 0 0 1 12 21.75a17.923 17.923 0 0 1-7.5-1.632Z" />
                    </svg>
                    <span>Profile</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-[#1D4ED8] bg-[#2563EB] px-3 py-2 text-sm font-semibold text-white shadow-[0_8px_18px_rgba(37,99,235,0.28)] transition hover:bg-[#1D4ED8] hover:shadow-[0_12px_24px_rgba(29,78,216,0.34)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#93C5FD] focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-7.5a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 6 21h7.5a2.25 2.25 0 0 0 2.25-2.25V15M9 12h12m0 0-3-3m3 3-3 3" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        @if ($isImpersonating)
            <div class="flex items-center justify-between rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                <p>You are currently impersonating this account.</p>
                <form method="POST" action="{{ route('superadmin.impersonation.stop') }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-amber-600">Return to Super Admin</button>
                </form>
            </div>
        @endif
    </div>

    <div class="sms-command-palette fixed inset-0 z-40 hidden items-start justify-center bg-slate-900/55 p-4 pt-[10vh]" data-command-palette>
        <div class="w-full max-w-2xl rounded-2xl border border-[#D1D5DB] bg-white shadow-[0_24px_60px_rgba(15,23,42,0.25)]">
            <div class="border-b border-[#E5E7EB] p-3">
                <input
                    type="text"
                    placeholder="Type to search pages..."
                    class="w-full rounded-xl border border-[#D1D5DB] bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-[#6B7280] focus:border-[#93C5FD] focus:outline-none focus:ring-2 focus:ring-[#BFDBFE]"
                    data-command-search
                />
            </div>
            <div class="max-h-[24rem] space-y-1 overflow-y-auto p-2" data-command-list>
                @foreach ($quickLinks as $quickLink)
                    <a
                        href="{{ $quickLink['url'] }}"
                        class="block rounded-xl px-3 py-2 text-sm font-medium text-slate-700 hover:bg-[#EFF6FF] hover:text-[#1D4ED8]"
                        data-command-item
                        data-command-label="{{ strtolower($quickLink['label']) }}"
                        wire:navigate
                    >
                        {{ $quickLink['label'] }}
                    </a>
                @endforeach
            </div>
            <div class="border-t border-[#E5E7EB] px-3 py-2 text-xs text-[#6B7280]">Press Esc to close</div>
        </div>
    </div>
</header>
