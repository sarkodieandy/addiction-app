<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'SchoolHub') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/graduate.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/graduate.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="relative bg-[#F8FAFC] font-sans text-slate-900 antialiased">
        <div class="pointer-events-none fixed inset-0 -z-10" aria-hidden="true">
            <img src="{{ asset('images/classroom-3.jpg') }}" alt="" class="h-full w-full object-cover opacity-[0.16]" />
            <div class="absolute inset-0 bg-white/86"></div>
        </div>

        <div class="min-h-screen">
            <header class="border-b border-[#E5E7EB] bg-white">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <x-application-logo class="h-10 w-10" />
                        <div>
                            <p class="text-sm font-semibold text-slate-900">SchoolHub</p>
                            <p class="text-xs text-[#4B5563]">School Management Platform</p>
                        </div>
                    </a>

                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-xl bg-[#2563EB] px-4 py-2 text-sm font-medium text-white hover:bg-[#1D4ED8]" wire:navigate>Open Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-xl border border-[#D1D5DB] bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-[#F8FAFC]" wire:navigate>Sign In</a>
                        @endauth
                    </div>
                </div>
            </header>

            <main class="sms-page-enter mx-auto max-w-7xl space-y-14 px-4 py-10 sm:px-6 lg:px-8">
                <section class="sms-reveal grid gap-6 rounded-3xl border border-[#E5E7EB] bg-[#F1F5F9] p-4 lg:grid-cols-[1.02fr,0.98fr] lg:p-6">
                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-6 lg:p-8">
                        <div class="space-y-6">
                            <p class="inline-flex rounded-full border border-[#BFDBFE] bg-[#EFF6FF] px-3 py-1 text-xs font-semibold uppercase tracking-[0.16em] text-[#1D4ED8]">
                                Built For Real School Operations
                            </p>
                            <h1 class="max-w-xl text-4xl font-semibold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                                Manage students, classes, finance, attendance, and results in one system.
                            </h1>
                            <p class="max-w-xl text-base leading-8 text-[#4B5563]">
                                SchoolHub gives admins, teachers, parents, and students clear role-based dashboards with structured workflows and reliable reporting.
                            </p>

                            <div class="flex flex-wrap items-center gap-3">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white shadow-[0_8px_18px_rgba(37,99,235,0.28)] hover:bg-[#1D4ED8]" wire:navigate>Go to Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="rounded-xl border border-[#D1D5DB] bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-[#F8FAFC]" wire:navigate>Login</a>
                                @endauth
                            </div>
                            @guest
                                <p class="text-xs text-[#6B7280]">Accounts are created by the Super Admin.</p>
                            @endguest

                            <div class="grid gap-3 sm:grid-cols-3">
                                <div class="rounded-2xl border border-[#E5E7EB] bg-[#F8FAFC] p-4">
                                    <p class="text-xs uppercase tracking-wide text-[#6B7280]">Student Records</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-900">Admissions to alumni</p>
                                </div>
                                <div class="rounded-2xl border border-[#E5E7EB] bg-[#F8FAFC] p-4">
                                    <p class="text-xs uppercase tracking-wide text-[#6B7280]">Fees & Billing</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-900">Accurate collections</p>
                                </div>
                                <div class="rounded-2xl border border-[#E5E7EB] bg-[#F8FAFC] p-4">
                                    <p class="text-xs uppercase tracking-wide text-[#6B7280]">Report Cards</p>
                                    <p class="mt-1 text-sm font-semibold text-slate-900">PDF-ready results</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-[#E5E7EB] bg-white p-2">
                        <div class="sms-slideshow relative min-h-[400px] overflow-hidden rounded-xl border border-[#BFDBFE]" data-slideshow data-interval="4300">
                            <article class="sms-slide is-active" data-slide>
                                <img src="{{ asset('images/classroom-1.jpg') }}" alt="Classroom interior" class="h-full w-full object-cover" />
                                <div class="absolute inset-0 bg-slate-900/10"></div>
                                <div class="absolute bottom-0 left-0 right-0 border-t border-[#BFDBFE] bg-white/95 p-4">
                                    <p class="text-sm font-semibold text-[#1D4ED8]">Admissions & Student Lifecycle</p>
                                    <p class="mt-1 text-xs text-[#4B5563]">From enrollment to promotions with full profile visibility.</p>
                                </div>
                            </article>

                            <article class="sms-slide" data-slide>
                                <img src="{{ asset('images/classroom-2.jpg') }}" alt="Classroom setup" class="h-full w-full object-cover" />
                                <div class="absolute inset-0 bg-slate-900/10"></div>
                                <div class="absolute bottom-0 left-0 right-0 border-t border-[#BFDBFE] bg-white/95 p-4">
                                    <p class="text-sm font-semibold text-[#1D4ED8]">Attendance & Lesson Flow</p>
                                    <p class="mt-1 text-xs text-[#4B5563]">Daily classroom tracking with teacher-first workflow.</p>
                                </div>
                            </article>

                            <article class="sms-slide" data-slide>
                                <img src="{{ asset('images/classroom-3.jpg') }}" alt="Students in class" class="h-full w-full object-cover" />
                                <div class="absolute inset-0 bg-slate-900/10"></div>
                                <div class="absolute bottom-0 left-0 right-0 border-t border-[#BFDBFE] bg-white/95 p-4">
                                    <p class="text-sm font-semibold text-[#1D4ED8]">Results, Fees & Parent Updates</p>
                                    <p class="mt-1 text-xs text-[#4B5563]">Clear academic and finance communication for families.</p>
                                </div>
                            </article>

                            <div class="absolute right-4 top-4 rounded-lg border border-white/70 bg-white/90 px-3 py-1 text-xs font-medium text-[#1D4ED8]">
                                Live System Preview
                            </div>

                            <div class="absolute bottom-4 right-4 z-20 flex items-center gap-2">
                                <button type="button" class="sms-slide-dot is-active" data-slide-dot aria-label="Go to slide 1"></button>
                                <button type="button" class="sms-slide-dot" data-slide-dot aria-label="Go to slide 2"></button>
                                <button type="button" class="sms-slide-dot" data-slide-dot aria-label="Go to slide 3"></button>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="sms-reveal space-y-6">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <h2 class="text-2xl font-semibold text-slate-900">Core Features</h2>
                        <p class="text-sm text-[#4B5563]">Everything needed for daily school workflows</p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                        <div class="sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                            <p class="text-sm font-semibold text-[#1D4ED8]">Student Management</p>
                            <p class="mt-2 text-sm leading-6 text-[#4B5563]">Admissions, guardian details, medical records, and promotions.</p>
                        </div>
                        <div class="sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                            <p class="text-sm font-semibold text-[#1D4ED8]">Class & Subject Setup</p>
                            <p class="mt-2 text-sm leading-6 text-[#4B5563]">Class structures, subject assignment, and teacher allocation.</p>
                        </div>
                        <div class="sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                            <p class="text-sm font-semibold text-[#1D4ED8]">Finance Module</p>
                            <p class="mt-2 text-sm leading-6 text-[#4B5563]">Billing, payment records, debtor tracking, and receipt generation.</p>
                        </div>
                        <div class="sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                            <p class="text-sm font-semibold text-[#1D4ED8]">Exams & Reports</p>
                            <p class="mt-2 text-sm leading-6 text-[#4B5563]">CA + exam entry, grading, and downloadable report cards.</p>
                        </div>
                    </div>
                </section>

                <section class="sms-reveal space-y-6">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <h2 class="text-2xl font-semibold text-slate-900">Role Portals</h2>
                        <p class="text-sm text-[#4B5563]">Purpose-built views for each stakeholder</p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                        <div class="sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                            <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.5h16.5v15H3.75zM7.5 9h9m-9 3h6"/></svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-900">Admin</p>
                            <p class="mt-1 text-sm text-[#4B5563]">School-wide oversight, analytics, and operations control.</p>
                        </div>
                        <div class="sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                            <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 6.75h15v10.5h-15zM8.25 10.5h7.5m-7.5 3h4.5"/></svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-900">Teacher</p>
                            <p class="mt-1 text-sm text-[#4B5563]">Attendance, result entry, timetable, and class monitoring.</p>
                        </div>
                        <div class="sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                            <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.75A3.75 3.75 0 0014.25 15h-4.5A3.75 3.75 0 006 18.75M15 7.5a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-900">Parent</p>
                            <p class="mt-1 text-sm text-[#4B5563]">Track fees, attendance, results, and school announcements.</p>
                        </div>
                        <div class="sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
                            <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#EFF6FF] text-[#1D4ED8]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 6.75A2.25 2.25 0 016.75 4.5h10.5A2.25 2.25 0 0119.5 6.75v10.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 17.25zM8.25 9.75h7.5m-7.5 3h7.5"/></svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-900">Student</p>
                            <p class="mt-1 text-sm text-[#4B5563]">Timetable, academic progress, and exam performance view.</p>
                        </div>
                    </div>
                </section>

                <section class="sms-reveal rounded-3xl border border-[#D1D5DB] bg-white p-6 lg:p-8">
                    <div class="grid gap-6 lg:grid-cols-[1fr,auto] lg:items-center">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#1D4ED8]">Ready to launch</p>
                            <h3 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">Start your school with a clean, production-ready system.</h3>
                            <p class="mt-2 max-w-2xl text-sm leading-7 text-[#4B5563]">Deploy locally, onboard your team, and manage your full school lifecycle from a single dashboard.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            @auth
                                <a href="{{ route('dashboard') }}" class="rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white hover:bg-[#1D4ED8]" wire:navigate>Open Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="rounded-xl border border-[#D1D5DB] bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-[#F8FAFC]" wire:navigate>Sign In</a>
                            @endauth
                        </div>
                    </div>
                </section>
            </main>

            <footer class="border-t border-[#E5E7EB] bg-white">
                <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-6 text-sm text-[#4B5563] sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                    <p>© {{ now()->year }} SchoolHub. All rights reserved.</p>
                    <div class="flex items-center gap-4">
                        <span>Accra, Ghana</span>
                        <span>support@schoolhub.test</span>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
