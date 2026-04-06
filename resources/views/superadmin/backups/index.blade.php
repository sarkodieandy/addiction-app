<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Create Backup Snapshot" description="Generate a restore point before high-risk operations.">
        <form method="POST" action="{{ route('superadmin.backups.store') }}" class="flex flex-wrap items-end gap-3">
            @csrf
            <div class="w-full max-w-md">
                <x-input-label value="Snapshot Name" />
                <x-text-input name="name" class="mt-1 block w-full" placeholder="pre-result-publish-backup" required />
            </div>
            <x-primary-button type="submit">Create Backup</x-primary-button>
        </form>
    </x-card>

    <x-card title="Backup History" description="Download or restore available snapshots.">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                <thead class="bg-[#F8FAFF] text-left text-[#4B5563]">
                    <tr>
                        <th class="px-4 py-3 font-medium">Name</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium">Size</th>
                        <th class="px-4 py-3 font-medium">Created By</th>
                        <th class="px-4 py-3 font-medium">Date</th>
                        <th class="px-4 py-3 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB] bg-white">
                    @forelse ($backups as $backup)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $backup->name }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold
                                    {{ $backup->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                    {{ $backup->status === 'failed' ? 'bg-rose-100 text-rose-700' : '' }}
                                    {{ $backup->status === 'pending' ? 'bg-amber-100 text-amber-700' : '' }}">
                                    {{ strtoupper($backup->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-[#4B5563]">
                                {{ $backup->size_bytes ? number_format($backup->size_bytes / 1024, 1).' KB' : '-' }}
                            </td>
                            <td class="px-4 py-3 text-[#4B5563]">{{ $backup->creator?->name ?? 'System' }}</td>
                            <td class="px-4 py-3 text-[#4B5563]">{{ $backup->created_at?->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2">
                                    @if ($backup->status === 'completed')
                                        <a href="{{ route('superadmin.backups.download', $backup) }}" class="rounded-lg border border-[#E5E7EB] bg-white px-3 py-1.5 text-xs font-semibold text-slate-700">Download</a>
                                        <form method="POST" action="{{ route('superadmin.backups.restore', $backup) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-amber-600">Restore</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-[#4B5563]">No backup snapshots yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $backups->links() }}</div>
    </x-card>
</x-app-layout>
