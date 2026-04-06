<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Bulk Import CSV/Excel" description="Upload a spreadsheet with headings: name, email, phone, admission_no, parent_name, parent_email, parent_phone, dob, gender, address.">
        <form method="POST" action="{{ route('admin.students.import.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div>
                <x-input-label for="class_id" value="Assign imported students to class" />
                <select id="class_id" name="class_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="file" value="Spreadsheet File" />
                <input id="file" type="file" name="file" class="mt-1 block w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <x-input-error :messages="$errors->get('file')" class="mt-2" />
            </div>
            <x-primary-button>Import students</x-primary-button>
        </form>
    </x-card>
</x-app-layout>
