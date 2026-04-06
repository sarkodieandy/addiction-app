<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SchoolHub') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/graduate.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/graduate.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F3F4F6] font-sans text-slate-900 antialiased">
        <div class="grid min-h-screen lg:grid-cols-[1.1fr,0.9fr]">
            <div class="hidden border-r border-[#E5E7EB] bg-white lg:flex lg:flex-col lg:justify-between lg:p-12">
                <div class="space-y-8">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-slate-900" wire:navigate>
                        <x-application-logo class="h-10 w-10" />
                        <span class="text-lg font-semibold">SchoolHub</span>
                    </a>

                    <div class="max-w-md space-y-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#4B5563]">School Management</p>
                        <h1 class="text-4xl font-semibold tracking-tight text-slate-900">Run admissions, fees, attendance, exams, and parent updates from one dashboard.</h1>
                        <p class="text-base leading-7 text-[#4B5563]">Built for a clean, practical school workflow with role-based access for admins, teachers, parents, accountants, and students.</p>
                    </div>

                    <img
                        src="{{ asset('images/classroom-3.jpg') }}"
                        alt="Students in classroom"
                        class="h-60 w-full rounded-2xl border border-[#BFDBFE] object-cover"
                    />
                </div>

                <div class="rounded-2xl border border-[#BFDBFE] bg-[#EFF6FF] p-6">
                    <p class="text-sm font-medium text-[#1D4ED8]">Included modules</p>
                    <div class="mt-4 grid grid-cols-2 gap-3 text-sm text-[#4B5563]">
                        <div class="rounded-xl border border-[#BFDBFE] bg-white px-3 py-2">Students</div>
                        <div class="rounded-xl border border-[#BFDBFE] bg-white px-3 py-2">Fees</div>
                        <div class="rounded-xl border border-[#BFDBFE] bg-white px-3 py-2">Attendance</div>
                        <div class="rounded-xl border border-[#BFDBFE] bg-white px-3 py-2">Results</div>
                        <div class="rounded-xl border border-[#BFDBFE] bg-white px-3 py-2">Parent Portal</div>
                        <div class="rounded-xl border border-[#BFDBFE] bg-white px-3 py-2">PDF Reports</div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
                <div class="w-full max-w-md rounded-2xl border border-[#E5E7EB] bg-white p-8 shadow-sm">
                    <div class="mb-6 flex items-center gap-3 lg:hidden">
                        <x-application-logo class="h-10 w-10" />
                        <div>
                            <p class="text-sm font-semibold text-slate-900">SchoolHub</p>
                            <p class="text-xs text-[#4B5563]">Management System</p>
                        </div>
                    </div>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
