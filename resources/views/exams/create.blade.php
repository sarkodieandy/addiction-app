<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Create Exam">
        <form method="POST" action="{{ route('admin.exams.store') }}" class="space-y-6">
            @csrf
            @include('exams.form', ['exam' => new \App\Models\Exam()])
            <div class="flex justify-end"><x-primary-button>Create exam</x-primary-button></div>
        </form>
    </x-card>
</x-app-layout>
