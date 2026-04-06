@php($studentUser = $student->user ?? null)
@php($parentUser = $student->parentProfile->user ?? null)

<div class="grid gap-6 md:grid-cols-2" x-data="{ showTempPassword: false }">
    <div>
        <x-input-label for="name" value="Student Name" />
        <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $studentUser?->name)" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="admission_no" value="Admission Number" />
        <x-text-input id="admission_no" name="admission_no" class="mt-1 block w-full" :value="old('admission_no', $student->admission_no)" required />
        <x-input-error :messages="$errors->get('admission_no')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Student Email" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $studentUser?->email)" required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="phone" value="Phone" />
        <x-text-input id="phone" name="phone" class="mt-1 block w-full" :value="old('phone', $studentUser?->phone)" />
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password" value="Temporary Password" />
        <div class="relative mt-1">
            <x-text-input id="password" name="password" x-bind:type="showTempPassword ? 'text' : 'password'" class="block w-full pr-16" />
            <button
                type="button"
                x-on:click="showTempPassword = !showTempPassword"
                class="absolute inset-y-0 right-0 px-3 text-xs font-semibold text-slate-600 hover:text-slate-900"
                x-text="showTempPassword ? 'Hide' : 'Show'"
            ></button>
        </div>
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="class_id" value="Class" />
        <select id="class_id" name="class_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-slate-900 focus:ring-slate-900">
            <option value="">Select class</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(old('class_id', $student->class_id) == $class->id)>{{ $class->name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('class_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="parent_id" value="Existing Parent" />
        <select id="parent_id" name="parent_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-slate-900 focus:ring-slate-900">
            <option value="">Create/use guardian below</option>
            @foreach ($parents as $parent)
                <option value="{{ $parent->id }}" @selected(old('parent_id', $student->parent_id) == $parent->id)>{{ $parent->user?->name }} @if($parent->phone) • {{ $parent->phone }} @endif</option>
            @endforeach
        </select>
    </div>

    <div>
        <x-input-label for="dob" value="Date of Birth" />
        <x-text-input id="dob" name="dob" type="date" class="mt-1 block w-full" :value="old('dob', optional($student->dob)->format('Y-m-d'))" />
    </div>

    <div>
        <x-input-label for="gender" value="Gender" />
        <select id="gender" name="gender" class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-slate-900 focus:ring-slate-900">
            <option value="">Select gender</option>
            @foreach (['Male', 'Female', 'Other'] as $gender)
                <option value="{{ $gender }}" @selected(old('gender', $student->gender) === $gender)>{{ $gender }}</option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <x-input-label for="address" value="Address" />
        <textarea id="address" name="address" rows="3" class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-slate-900 focus:ring-slate-900">{{ old('address', $student->address) }}</textarea>
    </div>

    <div>
        <x-input-label for="parent_name" value="Guardian Name" />
        <x-text-input id="parent_name" name="parent_name" class="mt-1 block w-full" :value="old('parent_name', $parentUser?->name)" />
    </div>

    <div>
        <x-input-label for="parent_email" value="Guardian Email" />
        <x-text-input id="parent_email" name="parent_email" type="email" class="mt-1 block w-full" :value="old('parent_email', $parentUser?->email)" />
    </div>

    <div>
        <x-input-label for="parent_phone" value="Guardian Phone" />
        <x-text-input id="parent_phone" name="parent_phone" class="mt-1 block w-full" :value="old('parent_phone', $student->parentProfile?->phone)" />
    </div>

    <div>
        <x-input-label for="parent_occupation" value="Guardian Occupation" />
        <x-text-input id="parent_occupation" name="parent_occupation" class="mt-1 block w-full" :value="old('parent_occupation', $student->parentProfile?->occupation)" />
    </div>

    <div>
        <x-input-label for="blood_group" value="Blood Group" />
        <x-text-input id="blood_group" name="blood_group" class="mt-1 block w-full" :value="old('blood_group', $student->medical_info['blood_group'] ?? null)" />
    </div>

    <div>
        <x-input-label for="allergies" value="Allergies / Notes" />
        <x-text-input id="allergies" name="allergies" class="mt-1 block w-full" :value="old('allergies', $student->medical_info['allergies'] ?? null)" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 block w-full rounded-xl border-slate-300 text-sm focus:border-slate-900 focus:ring-slate-900">
            @foreach (['active', 'inactive', 'graduated', 'promoted'] as $status)
                <option value="{{ $status }}" @selected(old('status', $student->status ?? 'active') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <x-input-label for="passport_photo" value="Passport Photo" />
        <input id="passport_photo" name="passport_photo" type="file" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm" />
    </div>
</div>
