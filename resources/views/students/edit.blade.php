<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Edit Student" description="Update profile, guardian information, medical notes, and class assignment.">
        <form method="POST" action="{{ route('admin.students.update', $student) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('students.form')

            <div class="flex justify-end">
                <x-primary-button>Save changes</x-primary-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
