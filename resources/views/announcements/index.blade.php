<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Announcements" description="Communicate updates to the school community.">
        <x-slot name="actions">
            <a href="{{ route('admin.announcements.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white" wire:navigate>Create announcement</a>
        </x-slot>

        <div class="space-y-4">
            @forelse ($announcements as $announcement)
                <div class="rounded-2xl border border-slate-200 p-5">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $announcement->title }}</p>
                            <p class="text-xs text-slate-500">{{ strtoupper($announcement->audience) }} • {{ optional($announcement->published_at)->format('d M Y H:i') }}</p>
                        </div>
                        <a href="{{ route('admin.announcements.edit', $announcement) }}" class="text-sm text-slate-700" wire:navigate>Edit</a>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $announcement->body }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">No announcements published yet.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $announcements->links() }}</div>
    </x-card>
</x-app-layout>
