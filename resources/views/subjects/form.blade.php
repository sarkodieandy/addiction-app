<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="class_id" value="Class" />
        <select id="class_id" name="class_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(old('class_id', $subject->class_id ?? null) == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <x-input-label for="teacher_id" value="Teacher" />
        <select id="teacher_id" name="teacher_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
            <option value="">Unassigned</option>
            @foreach ($teachers as $teacher)
                <option value="{{ $teacher->id }}" @selected(old('teacher_id', $subject->teacher_id ?? null) == $teacher->id)>{{ $teacher->user?->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <x-input-label for="name" value="Subject Name" />
        <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $subject->name ?? null)" required />
    </div>
    <div>
        <x-input-label for="code" value="Code" />
        <x-text-input id="code" name="code" class="mt-1 block w-full" :value="old('code', $subject->code ?? null)" />
    </div>
    <div class="md:col-span-2">
        <x-input-label for="description" value="Description" />
        <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">{{ old('description', $subject->description ?? null) }}</textarea>
    </div>
</div>
