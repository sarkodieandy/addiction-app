<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ ($title ?? null) ? "{$title} | ".config('app.name', 'SchoolHub') : config('app.name', 'SchoolHub') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('images/graduate.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/graduate.png') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="bg-[#F8FAFC] font-sans text-slate-900 antialiased">
        @auth
            <div class="hidden" aria-hidden="true">
                <livewire:layout.navigation />
            </div>
        @endauth

        <div class="min-h-screen md:flex">
            <x-sidebar />

            <div class="flex min-h-screen flex-1 flex-col md:pl-72">
                <x-topbar :title="$title ?? null" :breadcrumbs="$breadcrumbs ?? []">
                    @isset($header)
                        {{ $header }}
                    @endisset
                </x-topbar>

                <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                    <div class="sms-page-enter mx-auto max-w-[1400px] space-y-6 pb-8">
                        @if (session('status'))
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                                {{ session('status') }}
                            </div>
                        @endif

                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
