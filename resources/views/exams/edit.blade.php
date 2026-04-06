<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Edit Exam">
        <form method="POST" action="{{ route('admin.exams.update', $exam) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('exams.form')
            <div class="flex justify-end"><x-primary-button>Save changes</x-primary-button></div>
        </form>
    </x-card>
</x-app-layout>
