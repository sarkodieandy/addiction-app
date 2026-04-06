<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Take Attendance" description="Select a class and mark student attendance for the day.">
        <form method="GET" class="mb-6 grid gap-4 md:grid-cols-[1fr,auto]">
            <select name="class_id" class="rounded-xl border-slate-300 text-sm">
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('class_id', $selectedClass?->id) == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
            <button class="rounded-xl border border-slate-200 px-4 py-2 text-sm">Load class</button>
        </form>

        @if ($selectedClass)
            <form method="POST" action="{{ $submitRoute }}" class="space-y-6">
                @csrf
                <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">

                <div class="max-w-xs">
                    <x-input-label for="date" value="Date" />
                    <x-text-input id="date" name="date" type="date" class="mt-1 block w-full" :value="request('date', now()->format('Y-m-d'))" />
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Student</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($selectedClass->students as $student)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-900">
                                        {{ $student->user?->name }}
                                        <input type="hidden" name="records[{{ $loop->index }}][student_id]" value="{{ $student->id }}">
                                    </td>
                                    <td class="px-4 py-3">
                                        <select name="records[{{ $loop->index }}][status]" class="rounded-xl border-slate-300 text-sm">
                                            @foreach (['present', 'absent', 'late', 'excused'] as $status)
                                                <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="text" name="records[{{ $loop->index }}][remarks]" class="w-full rounded-xl border-slate-300 text-sm">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end">
                    <x-primary-button>Submit attendance</x-primary-button>
                </div>
            </form>
        @else
            <p class="text-sm text-slate-500">Select a class to mark attendance.</p>
        @endif
    </x-card>
</x-app-layout>
