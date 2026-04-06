<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Add Marks" description="Enter continuous assessment and exam scores for a class and subject.">
        <form method="GET" class="mb-6 grid gap-4 md:grid-cols-3">
            <select name="class_id" class="rounded-xl border-slate-300 text-sm">
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}" @selected(request('class_id', $selectedClass?->id) == $class->id)>{{ $class->name }}</option>
                @endforeach
            </select>
            <button class="rounded-xl border border-slate-200 px-4 py-2 text-sm">Load class</button>
        </form>

        <form method="POST" action="{{ $submitRoute }}" class="space-y-6">
            @csrf
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <x-input-label for="exam_id" value="Exam" />
                    <select id="exam_id" name="exam_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                        @foreach ($exams as $exam)
                            <option value="{{ $exam->id }}">{{ $exam->name }} • {{ $exam->term }} {{ $exam->year }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="subject_id" value="Subject" />
                    <select id="subject_id" name="subject_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Student</th>
                            <th class="px-4 py-3">Class Score</th>
                            <th class="px-4 py-3">Exam Score</th>
                            <th class="px-4 py-3">Remarks</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($students as $student)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $student->user?->name }}
                                    <input type="hidden" name="rows[{{ $loop->index }}][student_id]" value="{{ $student->id }}">
                                </td>
                                <td class="px-4 py-3"><input type="number" step="0.01" name="rows[{{ $loop->index }}][class_score]" class="w-full rounded-xl border-slate-300 text-sm"></td>
                                <td class="px-4 py-3"><input type="number" step="0.01" name="rows[{{ $loop->index }}][exam_score]" class="w-full rounded-xl border-slate-300 text-sm"></td>
                                <td class="px-4 py-3"><input type="text" name="rows[{{ $loop->index }}][remarks]" class="w-full rounded-xl border-slate-300 text-sm"></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">No students available. Select a class first.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex justify-end">
                <x-primary-button>Save marks</x-primary-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
