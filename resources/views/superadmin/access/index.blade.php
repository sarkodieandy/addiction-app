<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Role & Permission Matrix" description="Control exactly what each role can access.">
        <div class="space-y-6">
            @foreach ($roles as $role)
                <form method="POST" action="{{ route('superadmin.access.roles.update', $role) }}" class="rounded-2xl border border-[#E5E7EB] bg-white p-4">
                    @csrf
                    @method('PUT')
                    <div class="mb-3 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $role->name }}</p>
                            <p class="text-xs text-[#6B7280]">Assign or remove permissions for this role.</p>
                        </div>
                        <x-primary-button type="submit">Update Permissions</x-primary-button>
                    </div>

                    <div class="grid gap-2 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($permissions as $permission)
                            <label class="inline-flex items-center gap-2 rounded-lg border border-[#E5E7EB] px-3 py-2 text-sm text-slate-700">
                                <input
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permission->name }}"
                                    @checked($role->permissions->contains('id', $permission->id))
                                    class="rounded border-gray-300 text-blue-600"
                                />
                                <span>{{ $permission->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </form>
            @endforeach
        </div>
    </x-card>
</x-app-layout>
