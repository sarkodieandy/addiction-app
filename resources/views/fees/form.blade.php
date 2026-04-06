<div class="grid gap-6 md:grid-cols-2">
    <div>
        <x-input-label for="class_id" value="Class" />
        <select id="class_id" name="class_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(old('class_id', $fee->class_id ?? null) == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <x-input-label for="name" value="Fee Name" />
        <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $fee->name ?? null)" required />
    </div>
    <div>
        <x-input-label for="amount" value="Amount" />
        <x-text-input id="amount" name="amount" type="number" step="0.01" class="mt-1 block w-full" :value="old('amount', $fee->amount ?? null)" required />
    </div>
    <div>
        <x-input-label for="year" value="Year" />
        <x-text-input id="year" name="year" type="number" class="mt-1 block w-full" :value="old('year', $fee->year ?? now()->year)" required />
    </div>
    <div>
        <x-input-label for="term" value="Term" />
        <x-text-input id="term" name="term" class="mt-1 block w-full" :value="old('term', $fee->term ?? null)" required />
    </div>
    <div>
        <x-input-label for="due_date" value="Due Date" />
        <x-text-input id="due_date" name="due_date" type="date" class="mt-1 block w-full" :value="old('due_date', optional($fee->due_date ?? null)->format('Y-m-d'))" />
    </div>
    <div class="md:col-span-2">
        <x-input-label for="description" value="Description" />
        <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">{{ old('description', $fee->description ?? null) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-3">
            <input type="checkbox" name="auto_bill_students" value="1" class="rounded border-slate-300 text-slate-900 focus:ring-slate-900" @checked(old('auto_bill_students'))>
            <span class="text-sm text-slate-700">Automatically bill all current students in this class</span>
        </label>
    </div>
</div>
