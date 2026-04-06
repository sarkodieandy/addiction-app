<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Add Student" description="Create a student profile and optionally create the guardian account at the same time.">
        <form method="POST" action="{{ route('admin.students.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('students.form', ['student' => new \App\Models\Student()])

            <div class="flex justify-end">
                <x-primary-button>Create student</x-primary-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
