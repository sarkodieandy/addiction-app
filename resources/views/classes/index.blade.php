<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Class List" description="Create and manage school classes and homeroom assignments.">
        <x-slot name="actions">
            <a href="{{ route('admin.classes.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white" wire:navigate>Create class</a>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Level</th>
                        <th class="px-4 py-3">Teacher</th>
                        <th class="px-4 py-3">Students</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($classes as $class)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $class->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $class->level }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $class->classTeacher?->user?->name ?? 'Unassigned' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $class->students_count }}</td>
                            <td class="px-4 py-3 text-right"><a href="{{ route('admin.classes.show', $class) }}" wire:navigate>View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No classes created yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $classes->links() }}</div>
    </x-card>
</x-app-layout>
