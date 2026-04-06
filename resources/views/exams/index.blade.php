<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Exams" description="Manage school exam sessions and publishing dates.">
        <x-slot name="actions">
            <a href="{{ route('admin.exams.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white" wire:navigate>Create exam</a>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Exam</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Term</th>
                        <th class="px-4 py-3">Year</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($exams as $exam)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $exam->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $exam->schoolClass?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $exam->term }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $exam->year }}</td>
                            <td class="px-4 py-3 text-right"><a href="{{ route('admin.exams.edit', $exam) }}" wire:navigate>Edit</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No exams created.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $exams->links() }}</div>
    </x-card>
</x-app-layout>
