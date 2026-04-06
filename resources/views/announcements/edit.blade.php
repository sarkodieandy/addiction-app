<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Edit Announcement">
        <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('announcements.form')
            <div class="flex justify-end"><x-primary-button>Save changes</x-primary-button></div>
        </form>
    </x-card>
</x-app-layout>
