<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Create Subject">
        <form method="POST" action="{{ route('admin.subjects.store') }}" class="space-y-6">
            @csrf
            @include('subjects.form', ['subject' => new \App\Models\Subject()])
            <div class="flex justify-end"><x-primary-button>Create subject</x-primary-button></div>
        </form>
    </x-card>
</x-app-layout>
