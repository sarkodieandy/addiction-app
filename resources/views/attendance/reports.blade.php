<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Attendance Reports" description="Summary view for filtered attendance records.">
        <div class="grid gap-4 md:grid-cols-4">
            @foreach ($summary as $label => $value)
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-4">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($records as $record)
                        <tr>
                            <td class="px-4 py-3">{{ $record->student?->user?->name }}</td>
                            <td class="px-4 py-3">{{ $record->schoolClass?->name }}</td>
                            <td class="px-4 py-3">{{ $record->date?->format('d M Y') }}</td>
                            <td class="px-4 py-3">{{ ucfirst($record->status) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>
</x-app-layout>
