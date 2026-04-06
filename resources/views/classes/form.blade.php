<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Class Name" />
        <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $schoolClass->name ?? null)" required />
    </div>
    <div>
        <x-input-label for="level" value="Level" />
        <x-text-input id="level" name="level" class="mt-1 block w-full" :value="old('level', $schoolClass->level ?? null)" required />
    </div>
    <div>
        <x-input-label for="stream" value="Stream" />
        <x-text-input id="stream" name="stream" class="mt-1 block w-full" :value="old('stream', $schoolClass->stream ?? null)" />
    </div>
    <div>
        <x-input-label for="class_teacher_id" value="Class Teacher" />
        <select id="class_teacher_id" name="class_teacher_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
            <option value="">Select teacher</option>
            @foreach ($teachers as $teacher)
                <option value="{{ $teacher->id }}" @selected(old('class_teacher_id', $schoolClass->class_teacher_id ?? null) == $teacher->id)>{{ $teacher->user?->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <x-input-label for="capacity" value="Capacity" />
        <x-text-input id="capacity" name="capacity" type="number" class="mt-1 block w-full" :value="old('capacity', $schoolClass->capacity ?? 40)" />
    </div>
    <div class="md:col-span-2">
        <x-input-label for="description" value="Description" />
        <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">{{ old('description', $schoolClass->description ?? null) }}</textarea>
    </div>
</div>
