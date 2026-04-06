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
            @foreach ($students as $student)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-900">{{ $student->user?->name }}</td>
                    <td class="px-4 py-3">
                        <select class="rounded-xl border-slate-300 text-sm">
                            @foreach (['present', 'absent', 'late', 'excused'] as $status)
                                <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td class="px-4 py-3"><input type="text" class="w-full rounded-xl border-slate-300 text-sm"></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
