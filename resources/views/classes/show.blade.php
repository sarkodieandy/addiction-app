<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="{{ $schoolClass->name }}" description="{{ $schoolClass->level }}">
            <div class="space-y-3 text-sm text-slate-600">
                <p><span class="font-medium text-slate-900">Class teacher:</span> {{ $schoolClass->classTeacher?->user?->name ?? 'Unassigned' }}</p>
                <p><span class="font-medium text-slate-900">Capacity:</span> {{ $schoolClass->capacity }}</p>
                <p><span class="font-medium text-slate-900">Description:</span> {{ $schoolClass->description ?: 'N/A' }}</p>
            </div>
        </x-card>
        <x-card title="Subjects">
            <div class="space-y-3">
                @forelse ($schoolClass->subjects as $subject)
                    <div class="rounded-xl border border-slate-200 px-4 py-3 text-sm">
                        <p class="font-medium text-slate-900">{{ $subject->name }}</p>
                        <p class="text-xs text-slate-500">{{ $subject->teacher?->user?->name ?? 'No teacher assigned' }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No subjects assigned yet.</p>
                @endforelse
            </div>
        </x-card>
    </div>

    <x-card title="Students">
        <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($schoolClass->students as $student)
                <div class="rounded-xl border border-slate-200 px-4 py-3">
                    <p class="font-medium text-slate-900">{{ $student->user?->name }}</p>
                    <p class="text-xs text-slate-500">{{ $student->admission_no }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">No students in this class.</p>
            @endforelse
        </div>
    </x-card>
</x-app-layout>
