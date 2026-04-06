<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Create Class">
        <form method="POST" action="{{ route('admin.classes.store') }}" class="space-y-6">
            @csrf
            @include('classes.form', ['schoolClass' => new \App\Models\SchoolClass()])
            <div class="flex justify-end"><x-primary-button>Create class</x-primary-button></div>
        </form>
    </x-card>
</x-app-layout>
