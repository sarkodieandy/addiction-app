<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Create Announcement">
        <form method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-6">
            @csrf
            @include('announcements.form', ['announcement' => new \App\Models\Announcement()])
            <div class="flex justify-end"><x-primary-button>Publish announcement</x-primary-button></div>
        </form>
    </x-card>
</x-app-layout>
