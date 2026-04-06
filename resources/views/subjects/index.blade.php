<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Subject List" description="Manage subjects and assign teachers.">
        <x-slot name="actions">
            <a href="{{ route('admin.subjects.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white" wire:navigate>Add subject</a>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Subject</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Teacher</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($subjects as $subject)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $subject->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $subject->schoolClass?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $subject->teacher?->user?->name ?? 'Unassigned' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.subjects.edit', $subject) }}" class="mr-3" wire:navigate>Edit</a>
                                <form method="POST" action="{{ route('admin.subjects.assign-teacher', $subject) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('PUT')
                                    <select name="teacher_id" class="rounded-lg border-slate-300 text-xs">
                                        <option value="">Teacher</option>
                                        @foreach ($teachers as $teacher)
                                            <option value="{{ $teacher->id }}">{{ $teacher->user?->name }}</option>
                                        @endforeach
                                    </select>
                                    <button class="text-xs font-medium text-slate-700">Assign</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">No subjects created.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $subjects->links() }}</div>
    </x-card>
</x-app-layout>
