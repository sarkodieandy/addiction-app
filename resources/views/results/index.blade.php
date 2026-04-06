<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Results Table" description="Review and edit recorded student scores.">
        <x-slot name="actions">
            <a href="{{ request()->routeIs('teacher.*') ? route('teacher.results.create') : route('admin.results.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white" wire:navigate>Add marks</a>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Subject</th>
                        <th class="px-4 py-3">Exam</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Grade</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($results as $result)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $result->student?->user?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $result->subject?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $result->exam?->name }}</td>
                            <td class="px-4 py-3 text-slate-900">{{ number_format($result->total, 1) }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $result->grade }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No results recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $results->links() }}</div>
    </x-card>
</x-app-layout>
