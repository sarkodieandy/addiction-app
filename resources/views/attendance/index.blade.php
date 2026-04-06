<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Attendance Table" description="Daily attendance records across classes.">
        <x-slot name="actions">
            @if (request()->routeIs('teacher.*'))
                <a href="{{ route('teacher.attendance.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white" wire:navigate>Take attendance</a>
            @else
                <a href="{{ route('admin.attendance.export', request()->query()) }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-700">Export</a>
            @endif
        </x-slot>

        <form method="GET" class="mb-6 grid gap-4 md:grid-cols-3">
            <select name="class_id" class="rounded-xl border-slate-300 text-sm">
                <option value="">All classes</option>
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
            <x-text-input name="date" type="date" :value="request('date')" />
            <button class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white">Filter</button>
        </form>

        <div class="mb-6 grid gap-4 md:grid-cols-4">
            @foreach ($summary as $label => $value)
                <div class="rounded-xl bg-slate-50 px-4 py-3">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">{{ $label }}</p>
                    <p class="mt-2 text-xl font-semibold text-slate-900">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Remarks</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($records as $record)
                        <tr>
                            <td class="px-4 py-3 text-slate-600">{{ $record->date?->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $record->schoolClass?->name }}</td>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $record->student?->user?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ ucfirst($record->status) }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $record->remarks ?: 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No attendance records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $records->links() }}</div>
    </x-card>
</x-app-layout>
