<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Edit Class">
        <form method="POST" action="{{ route('admin.classes.update', $schoolClass) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('classes.form')
            <div class="flex justify-end"><x-primary-button>Save changes</x-primary-button></div>
        </form>
    </x-card>
</x-app-layout>
