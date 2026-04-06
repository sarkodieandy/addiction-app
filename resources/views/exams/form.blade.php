<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Exam Name" />
        <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $exam->name ?? null)" required />
    </div>
    <div>
        <x-input-label for="term" value="Term" />
        <x-text-input id="term" name="term" class="mt-1 block w-full" :value="old('term', $exam->term ?? null)" required />
    </div>
    <div>
        <x-input-label for="year" value="Year" />
        <x-text-input id="year" name="year" type="number" class="mt-1 block w-full" :value="old('year', $exam->year ?? now()->year)" required />
    </div>
    <div>
        <x-input-label for="class_id" value="Class" />
        <select id="class_id" name="class_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(old('class_id', $exam->class_id ?? null) == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <x-input-label for="starts_at" value="Start Date" />
        <x-text-input id="starts_at" name="starts_at" type="date" class="mt-1 block w-full" :value="old('starts_at', optional($exam->starts_at ?? null)->format('Y-m-d'))" />
    </div>
    <div>
        <x-input-label for="ends_at" value="End Date" />
        <x-text-input id="ends_at" name="ends_at" type="date" class="mt-1 block w-full" :value="old('ends_at', optional($exam->ends_at ?? null)->format('Y-m-d'))" />
    </div>
</div>
