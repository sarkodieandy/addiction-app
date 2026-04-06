@php
    $user = auth()->user();
    $superAdmin = $user?->hasRole('Super Admin');
    $admin = $user?->hasAnyRole(['Super Admin', 'Admin', 'Accountant']);
    $teacher = $user?->hasRole('Teacher');
    $parent = $user?->hasRole('Parent');
    $student = $user?->hasRole('Student');
    $activeLinkClass = 'border border-[#4E8BFF] bg-[#1E6EF5] text-white shadow-[0_12px_28px_rgba(30,110,245,0.45)]';
    $inactiveLinkClass = 'border border-transparent text-[#A8B7D4] hover:border-[#21406E] hover:bg-[#0E2546] hover:text-white';
    $sectionLabelClass = 'px-3 text-xs font-semibold uppercase tracking-[0.2em] text-[#7C94BE]';
    $linkBaseClass = 'group flex items-center justify-between gap-3 rounded-2xl px-3 py-2.5 text-sm font-medium transition duration-200';
    $userAvatar = match ($user?->role) {
        'Teacher' => asset('images/graduate.png'),
        'Parent' => asset('images/graduate.png'),
        'Student' => asset('images/graduate.png'),
        default => asset('images/graduate.png'),
    };
@endphp

<aside class="sms-slide-in-left hidden border-r border-[#1D3A66] bg-[#07152D] bg-[radial-gradient(circle_at_top,#0E2A52_0%,#07152D_55%)] md:fixed md:inset-y-0 md:flex md:w-72 md:flex-col">
    <div class="border-b border-[#1D3A66] px-5 py-5">
        <a href="{{ route('dashboard') }}" class="mb-4 flex items-center gap-3 rounded-2xl border border-[#1D3A66] bg-[#0A1E3D] p-3" wire:navigate>
            <x-application-logo class="h-10 w-10 rounded-xl border border-[#2F4D7A] bg-white p-1.5" />
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-white">{{ config('app.name', 'SchoolHub') }}</p>
                <p class="truncate text-xs text-[#8FA5CC]">Management Suite</p>
            </div>
        </a>

        <div class="flex items-center gap-3 rounded-2xl border border-[#1D3A66] bg-[#0A1E3D] p-3">
            <div class="relative">
                <img src="{{ $userAvatar }}" alt="User avatar" class="h-12 w-12 rounded-full border border-[#2F4D7A] object-cover" />
                <span class="absolute -right-0.5 top-0 h-3 w-3 rounded-full border-2 border-[#0A1E3D] bg-[#4ADE80]"></span>
            </div>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold text-white">{{ $user?->name }}</p>
                <p class="truncate text-xs text-[#8FA5CC]">{{ $user?->role ?? 'User' }}</p>
            </div>
        </div>

        <div class="mt-4">
            <label for="sidebar-search" class="sr-only">Search navigation</label>
            <div class="flex items-center gap-2 rounded-2xl border border-[#1D3A66] bg-[#091A35] px-3 py-2.5">
                <svg class="h-4 w-4 text-[#6E87B2]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
                </svg>
                <input id="sidebar-search" data-sidebar-search type="text" placeholder="Search" class="w-full border-0 bg-transparent p-0 text-sm text-[#D6E1F5] placeholder:text-[#6E87B2] focus:outline-none focus:ring-0" />
            </div>
        </div>
    </div>

    <div class="flex-1 overflow-y-auto px-4 py-6">
        <nav class="space-y-8" data-sidebar-nav>
            @if ($superAdmin)
                <div class="space-y-1">
                    <p class="{{ $sectionLabelClass }}">Control Center</p>
                    <a href="{{ route('superadmin.dashboard') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('superadmin.dashboard') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 5.25h7.5v7.5h-7.5V5.25Zm9 0h6v4.5h-6V5.25Zm0 6h6v7.5h-6v-7.5Zm-9 3h7.5v4.5h-7.5v-4.5Z" />
                            </svg>
                            <span>Super Dashboard</span>
                        </span>
                    </a>
                    <a href="{{ route('superadmin.users.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('superadmin.users.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.25a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 19.5a5.25 5.25 0 0 1 10.5 0M3 6.75A2.25 2.25 0 0 1 5.25 4.5h13.5A2.25 2.25 0 0 1 21 6.75v10.5A2.25 2.25 0 0 1 18.75 19.5H15" />
                            </svg>
                            <span>Users</span>
                        </span>
                    </a>
                    <a href="{{ route('superadmin.access.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('superadmin.access.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75v-3m0 3a3 3 0 1 0 0 6m0-6a3 3 0 1 1 0 6m0 0v7.5m0-7.5a3 3 0 0 0-3 3m3-3a3 3 0 0 1 3 3m-9-3v-3m0 3a3 3 0 1 0 0 6m0-6a3 3 0 1 1 0 6m0 0v7.5m0-7.5a3 3 0 0 0-3 3m3-3a3 3 0 0 1 3 3" />
                            </svg>
                            <span>Access Matrix</span>
                        </span>
                    </a>
                    <a href="{{ route('superadmin.settings.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('superadmin.settings.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h3M9 12h6m-7.5 6h9M4.5 4.5h15A1.5 1.5 0 0 1 21 6v12a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18V6a1.5 1.5 0 0 1 1.5-1.5Z" />
                            </svg>
                            <span>Settings</span>
                        </span>
                    </a>
                    <a href="{{ route('superadmin.security.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('superadmin.security.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 5.25 6.75v5.625c0 3.894 2.665 7.313 6.438 8.321a1.125 1.125 0 0 0 .624 0c3.773-1.008 6.438-4.427 6.438-8.321V6.75L12 3.75Z" />
                            </svg>
                            <span>Security</span>
                        </span>
                    </a>
                    <a href="{{ route('superadmin.audit.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('superadmin.audit.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h16.5v15h-16.5v-15Zm3 3.75h10.5M6.75 12h6m-6 3.75h4.5" />
                            </svg>
                            <span>Audit Logs</span>
                        </span>
                    </a>
                    <a href="{{ route('superadmin.approvals.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('superadmin.approvals.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15l3.75-3.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <span>Approvals</span>
                        </span>
                    </a>
                    <a href="{{ route('superadmin.communications.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('superadmin.communications.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25H4.5a2.25 2.25 0 0 1-2.25-2.25V6.75M21.75 6.75A2.25 2.25 0 0 0 19.5 4.5H4.5A2.25 2.25 0 0 0 2.25 6.75m19.5 0-9.219 6.146a1.125 1.125 0 0 1-1.062 0L2.25 6.75" />
                            </svg>
                            <span>Communication</span>
                        </span>
                    </a>
                    <a href="{{ route('superadmin.integrations.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('superadmin.integrations.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3v2.25m4.5-2.25v2.25M4.5 9h15m-15 0A2.25 2.25 0 0 1 6.75 6.75h10.5A2.25 2.25 0 0 1 19.5 9v8.25a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 17.25V9Zm4.5 3h6m-6 3h6" />
                            </svg>
                            <span>Integrations</span>
                        </span>
                    </a>
                    <a href="{{ route('superadmin.backups.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('superadmin.backups.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75A2.25 2.25 0 0 1 6 4.5h12a2.25 2.25 0 0 1 2.25 2.25v10.5A2.25 2.25 0 0 1 18 19.5H6a2.25 2.25 0 0 1-2.25-2.25V6.75Zm4.5 6h7.5m-3.75-3.75v7.5" />
                            </svg>
                            <span>Backups</span>
                        </span>
                    </a>
                    <a href="{{ route('superadmin.data.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('superadmin.data.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5m-16.5 5.25h16.5m-16.5 5.25h16.5" />
                            </svg>
                            <span>Data Governance</span>
                        </span>
                    </a>
                </div>
            @endif

            <div class="space-y-1">
                <p class="{{ $sectionLabelClass }}">Overview</p>
                <a href="{{ route('dashboard') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('dashboard') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                    <span class="flex items-center gap-3">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5.25 9.75V21h13.5V9.75" />
                        </svg>
                        <span>Dashboard</span>
                    </span>
                </a>
                <a href="{{ route('search.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('search.index') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                    <span class="flex items-center gap-3">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m15.75 15.75-2.489-2.489m0 0A3.75 3.75 0 1 0 8.51 8.51a3.75 3.75 0 0 0 4.751 4.751Z" />
                        </svg>
                        <span>Search Center</span>
                    </span>
                </a>
            </div>

            @if ($admin)
                <div class="space-y-1">
                    <p class="{{ $sectionLabelClass }}">Administration</p>
                    <a href="{{ route('admin.students.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('admin.students.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14.25a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 19.5a5.25 5.25 0 0 1 10.5 0M3 6.75A2.25 2.25 0 0 1 5.25 4.5h13.5A2.25 2.25 0 0 1 21 6.75v10.5A2.25 2.25 0 0 1 18.75 19.5H15" />
                            </svg>
                            <span>Students</span>
                        </span>
                    </a>
                    <a href="{{ route('admin.classes.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('admin.classes.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 5.25h6.75V12H4.5V5.25Zm8.25 0h6.75V12h-6.75V5.25ZM4.5 13.5h6.75v5.25H4.5V13.5Zm8.25 0h6.75v5.25h-6.75V13.5Z" />
                            </svg>
                            <span>Classes</span>
                        </span>
                    </a>
                    <a href="{{ route('admin.subjects.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('admin.subjects.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h8.25A2.25 2.25 0 0 1 14.25 6.75v12.75A2.25 2.25 0 0 0 12 17.25H3.75V4.5Zm0 0h8.25A2.25 2.25 0 0 1 14.25 6.75V18M20.25 4.5H12A2.25 2.25 0 0 0 9.75 6.75v12.75A2.25 2.25 0 0 1 12 17.25h8.25V4.5Z" />
                            </svg>
                            <span>Subjects</span>
                        </span>
                    </a>
                    <a href="{{ route('admin.fees.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('admin.fees.*', 'admin.payments.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25A2.25 2.25 0 0 1 4.5 6h15A2.25 2.25 0 0 1 21.75 8.25v7.5A2.25 2.25 0 0 1 19.5 18h-15a2.25 2.25 0 0 1-2.25-2.25v-7.5Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12h3m7.5-4.5h-10.5m10.5 9h-10.5" />
                            </svg>
                            <span>Fees & Payments</span>
                        </span>
                        <span class="rounded-full bg-[#0D2B55] px-2 py-0.5 text-xs text-[#9FC1FF] {{ request()->routeIs('admin.fees.*', 'admin.payments.*') ? 'bg-white/20 text-white' : '' }}">32</span>
                    </a>
                    <a href="{{ route('admin.attendance.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('admin.attendance.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v2.25M15.75 3v2.25M3.75 8.25h16.5M4.5 5.25h15A.75.75 0 0 1 20.25 6v13.5a.75.75 0 0 1-.75.75h-15a.75.75 0 0 1-.75-.75V6a.75.75 0 0 1 .75-.75Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 14.25 1.5 1.5 4.5-4.5" />
                            </svg>
                            <span>Attendance</span>
                        </span>
                    </a>
                    <a href="{{ route('admin.exams.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('admin.exams.*', 'admin.results.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 3.75h6A2.25 2.25 0 0 1 17.25 6v12A2.25 2.25 0 0 1 15 20.25H9A2.25 2.25 0 0 1 6.75 18V6A2.25 2.25 0 0 1 9 3.75Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 8.25h4.5M9.75 12h4.5M9.75 15.75h2.25" />
                            </svg>
                            <span>Exams & Results</span>
                        </span>
                    </a>
                    <a href="{{ route('admin.announcements.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('admin.announcements.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 3.94a1.5 1.5 0 0 1 2.32 0l6.13 7.33A1.5 1.5 0 0 1 17.63 13.5H5.37a1.5 1.5 0 0 1-1.16-2.23l6.13-7.33Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 13.5v4.5m0 0H9.75m2.25 0h2.25" />
                            </svg>
                            <span>Announcements</span>
                        </span>
                    </a>
                </div>
            @endif

            @if ($teacher)
                <div class="space-y-1">
                    <p class="{{ $sectionLabelClass }}">Teacher Portal</p>
                    <a href="{{ route('teacher.dashboard') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('teacher.dashboard') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h7.5v7.5h-7.5V4.5Zm9 0h7.5v4.5h-7.5V4.5Zm0 6h7.5v9h-7.5v-9Zm-9 3h7.5v6h-7.5v-6Z" />
                            </svg>
                            <span>My Dashboard</span>
                        </span>
                    </a>
                    <a href="{{ route('teacher.attendance.create') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('teacher.attendance.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v2.25M15.75 3v2.25M3.75 8.25h16.5M4.5 5.25h15A.75.75 0 0 1 20.25 6v13.5a.75.75 0 0 1-.75.75h-15a.75.75 0 0 1-.75-.75V6a.75.75 0 0 1 .75-.75Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 14.25 1.5 1.5 4.5-4.5" />
                            </svg>
                            <span>Take Attendance</span>
                        </span>
                    </a>
                    <a href="{{ route('teacher.results.index') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('teacher.results.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75H8.25A2.25 2.25 0 0 0 6 6v12a2.25 2.25 0 0 0 2.25 2.25h8.25A2.25 2.25 0 0 0 18.75 18V6a2.25 2.25 0 0 0-2.25-2.25Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25h6M9 12h6M9 15.75h3.75" />
                            </svg>
                            <span>Enter Results</span>
                        </span>
                    </a>
                </div>
            @endif

            @if ($parent)
                <div class="space-y-1">
                    <p class="{{ $sectionLabelClass }}">Parent Portal</p>
                    <a href="{{ route('parent.dashboard') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('parent.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.75A3.75 3.75 0 0 0 14.25 15h-4.5A3.75 3.75 0 0 0 6 18.75M15 7.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 9.75a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0ZM21 18.75A3 3 0 0 0 18 15.9" />
                            </svg>
                            <span>My Children</span>
                        </span>
                    </a>
                </div>
            @endif

            @if ($student)
                <div class="space-y-1">
                    <p class="{{ $sectionLabelClass }}">Student Portal</p>
                    <a href="{{ route('student.dashboard') }}" class="{{ $linkBaseClass }} {{ request()->routeIs('student.*') ? $activeLinkClass : $inactiveLinkClass }}" wire:navigate>
                        <span class="flex items-center gap-3">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 6.75A2.25 2.25 0 0 1 6.75 4.5h10.5a2.25 2.25 0 0 1 2.25 2.25v10.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 17.25V6.75Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9.75h7.5M8.25 13.5h7.5" />
                            </svg>
                            <span>My Overview</span>
                        </span>
                    </a>
                </div>
            @endif
        </nav>

    </div>
</aside>
