<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Student List" description="Search, filter, and manage student records.">
        <x-slot name="actions">
            <div class="flex gap-3">
                <a href="{{ route('admin.students.import.create') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-700" wire:navigate>Import</a>
                <a href="{{ route('admin.students.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white" wire:navigate>Add Student</a>
            </div>
        </x-slot>

        <form method="GET" class="mb-6 grid gap-4 md:grid-cols-3">
            <x-text-input name="search" :value="request('search')" placeholder="Search by name, email, admission no." />
            <select name="class_id" class="rounded-xl border-slate-300 text-sm focus:border-slate-900 focus:ring-slate-900">
                <option value="">All classes</option>
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-xl border-slate-300 text-sm focus:border-slate-900 focus:ring-slate-900">
                <option value="">All statuses</option>
                @foreach (['active', 'inactive', 'graduated', 'promoted'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Student</th>
                        <th class="px-4 py-3 font-medium">Admission No.</th>
                        <th class="px-4 py-3 font-medium">Class</th>
                        <th class="px-4 py-3 font-medium">Guardian</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($students as $student)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900">{{ $student->user?->name }}</p>
                                <p class="text-xs text-slate-500">{{ $student->user?->email }}</p>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $student->admission_no }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $student->schoolClass?->name ?? 'Unassigned' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $student->parentProfile?->user?->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3"><span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs text-slate-600">{{ ucfirst($student->status) }}</span></td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.students.show', $student) }}" class="text-slate-900" wire:navigate>View</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">No students found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $students->links() }}</div>
    </x-card>
</x-app-layout>
