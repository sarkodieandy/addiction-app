<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <div class="grid gap-6 lg:grid-cols-[1.3fr,0.7fr]">
        <x-card title="{{ $student->user?->name }}" description="{{ $student->admission_no }}">
            <x-slot name="actions">
                <div class="flex gap-3">
                    <a href="{{ route('admin.students.edit', $student) }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-700" wire:navigate>Edit</a>
                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-xl border border-rose-200 px-4 py-2 text-sm text-rose-600" onclick="return confirm('Delete this student?')">Delete</button>
                    </form>
                </div>
            </x-slot>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Class</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $student->schoolClass?->name ?? 'Unassigned' }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Guardian</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ $student->parentProfile?->user?->name ?? 'N/A' }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Medical</p>
                    <p class="mt-2 text-sm text-slate-700">Blood group: {{ $student->medical_info['blood_group'] ?? 'N/A' }}</p>
                    <p class="text-sm text-slate-700">Allergies: {{ $student->medical_info['allergies'] ?? 'N/A' }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Status</p>
                    <p class="mt-2 font-semibold text-slate-900">{{ ucfirst($student->status) }}</p>
                </div>
            </div>
        </x-card>

        <x-card title="Promote Student" description="Move this student to a new class and keep a promotion record.">
            <form method="POST" action="{{ route('admin.students.promote', $student) }}" class="space-y-4">
                @csrf
                <div>
                    <x-input-label for="class_id" value="New Class" />
                    <select id="class_id" name="class_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="year" value="Academic Year" />
                    <x-text-input id="year" name="year" type="number" class="mt-1 block w-full" :value="now()->year" />
                </div>
                <div>
                    <x-input-label for="notes" value="Notes" />
                    <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-xl border-slate-300 text-sm"></textarea>
                </div>
                <x-primary-button>Promote</x-primary-button>
            </form>
        </x-card>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <x-card title="Fee Summary">
            <div class="space-y-3">
                @forelse ($student->feeBills as $bill)
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm">
                        <span>{{ $bill->fee?->name }}</span>
                        <span class="font-semibold text-slate-900">GHS {{ number_format($bill->balance, 2) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No fee bills found.</p>
                @endforelse
            </div>
        </x-card>

        <x-card title="Recent Results">
            <div class="space-y-3">
                @forelse ($student->results->take(8) as $result)
                    <div class="flex items-center justify-between rounded-xl border border-slate-200 px-4 py-3 text-sm">
                        <div>
                            <p class="font-medium text-slate-900">{{ $result->subject?->name }}</p>
                            <p class="text-xs text-slate-500">{{ $result->exam?->name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-slate-900">{{ number_format($result->total, 1) }}</p>
                            <p class="text-xs text-slate-500">Grade {{ $result->grade }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">No results available.</p>
                @endforelse
            </div>
        </x-card>
    </div>
</x-app-layout>
