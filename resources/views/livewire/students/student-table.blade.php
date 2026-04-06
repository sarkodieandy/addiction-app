<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-slate-500">
            <tr>
                <th class="px-4 py-3">Student</th>
                <th class="px-4 py-3">Admission No.</th>
                <th class="px-4 py-3">Class</th>
                <th class="px-4 py-3">Guardian</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            @foreach ($students as $student)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $student->user?->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $student->admission_no }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $student->schoolClass?->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $student->parentProfile?->user?->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
