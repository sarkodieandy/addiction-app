<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Broadcast Message" description="Send announcements, email, or SMS to roles, classes, all users, or specific user IDs.">
        <form method="POST" action="{{ route('superadmin.communications.store') }}" class="grid gap-4 md:grid-cols-2">
            @csrf
            <div>
                <x-input-label value="Subject" />
                <x-text-input name="subject" class="mt-1 block w-full" required />
            </div>
            <div>
                <x-input-label value="Channel" />
                <select name="channel" class="mt-1 block w-full rounded-xl border-[#D0D9E6] text-sm">
                    <option value="announcement">Announcement</option>
                    <option value="email">Email</option>
                    <option value="sms">SMS</option>
                </select>
            </div>
            <div>
                <x-input-label value="Audience Type" />
                <select name="audience_type" class="mt-1 block w-full rounded-xl border-[#D0D9E6] text-sm">
                    <option value="all">All Users</option>
                    <option value="role">Role</option>
                    <option value="class">Class ID</option>
                    <option value="user">User IDs (comma separated)</option>
                </select>
            </div>
            <div>
                <x-input-label value="Audience Value" />
                <x-text-input name="audience_value" class="mt-1 block w-full" placeholder="Teacher or 1,2,3 or class ID" />
                <p class="mt-1 text-xs text-[#6B7280]">Roles: {{ collect($roles)->implode(', ') }}. Classes: {{ $classes->pluck('name', 'id')->map(fn ($name, $id) => "{$id}: {$name}")->implode(' | ') }}</p>
            </div>
            <div class="md:col-span-2">
                <x-input-label value="Message Body" />
                <textarea name="body" rows="4" class="mt-1 block w-full rounded-xl border-[#D0D9E6] text-sm" required></textarea>
            </div>
            <div class="md:col-span-2">
                <x-primary-button type="submit">Send Message</x-primary-button>
            </div>
        </form>
    </x-card>

    <x-card title="Delivery Log" description="Recent communications with recipient counts and channels.">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#E5E7EB] text-sm">
                <thead class="bg-[#F8FAFF] text-left text-[#4B5563]">
                    <tr>
                        <th class="px-4 py-3 font-medium">Subject</th>
                        <th class="px-4 py-3 font-medium">Channel</th>
                        <th class="px-4 py-3 font-medium">Audience</th>
                        <th class="px-4 py-3 font-medium">Recipients</th>
                        <th class="px-4 py-3 font-medium">Sent</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E5E7EB] bg-white">
                    @forelse ($messages as $message)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-slate-900">{{ $message->subject }}</p>
                                <p class="text-xs text-[#6B7280]">By {{ $message->creator?->name ?? 'System' }}</p>
                            </td>
                            <td class="px-4 py-3 text-[#4B5563]">{{ strtoupper($message->channel) }}</td>
                            <td class="px-4 py-3 text-[#4B5563]">{{ $message->audience_type }}: {{ data_get($message->meta, 'audience_value', '-') }}</td>
                            <td class="px-4 py-3 font-medium text-[#1E3A8A]">{{ number_format($message->recipients_count) }}</td>
                            <td class="px-4 py-3 text-[#4B5563]">{{ optional($message->sent_at)->format('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-[#4B5563]">No communication history yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $messages->links() }}</div>
    </x-card>
</x-app-layout>
