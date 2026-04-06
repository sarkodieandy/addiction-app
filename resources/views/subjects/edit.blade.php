<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Edit Subject">
        <form method="POST" action="{{ route('admin.subjects.update', $subject) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('subjects.form')
            <div class="flex justify-end"><x-primary-button>Save changes</x-primary-button></div>
        </form>
    </x-card>
</x-app-layout>
