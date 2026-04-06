<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <div class="grid gap-6 lg:grid-cols-3">
        <x-card title="Welcome" description="Your account is active and ready to use.">
            <p class="text-sm leading-6 text-slate-600">
                Your dashboard adapts to your assigned role. If this account has not been mapped to a school role yet,
                an administrator can assign the correct permissions from the admin portal.
            </p>
        </x-card>

        <x-card title="Profile" description="Keep your account details current.">
            <div class="space-y-2 text-sm text-slate-600">
                <p><span class="font-medium text-slate-900">Name:</span> {{ auth()->user()->name }}</p>
                <p><span class="font-medium text-slate-900">Email:</span> {{ auth()->user()->email }}</p>
                <p><span class="font-medium text-slate-900">Phone:</span> {{ auth()->user()->phone ?: 'Not set' }}</p>
            </div>

            <div class="mt-4">
                <a href="{{ route('profile') }}" class="inline-flex items-center rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50" wire:navigate>
                    Update profile
                </a>
            </div>
        </x-card>

        <x-card title="Next Step" description="Complete setup for this account.">
            <p class="text-sm leading-6 text-slate-600">
                Assign a role to unlock the full school management workflow for administration, teaching, parents, or students.
            </p>
        </x-card>
    </div>
</x-app-layout>
