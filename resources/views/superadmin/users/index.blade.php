<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Create User" description="Provision new account and role assignment.">
        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                <p class="font-semibold">Please fix the following and try again:</p>
                <ul class="mt-2 list-disc space-y-1 ps-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('superadmin.users.store') }}" class="grid gap-4 md:grid-cols-2 xl:grid-cols-3" x-data="{ showPassword: false, showPasswordConfirmation: false }">
            @csrf
            <div>
                <x-input-label value="Full Name" />
                <x-text-input name="name" class="mt-1 block w-full" :value="old('name')" required />
            </div>
            <div>
                <x-input-label value="Email" />
                <x-text-input name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
            </div>
            <div>
                <x-input-label value="Phone" />
                <x-text-input name="phone" class="mt-1 block w-full" :value="old('phone')" />
            </div>
            <div>
                <x-input-label value="Temporary Password" />
                <div class="relative mt-1">
                    <x-text-input name="password" x-bind:type="showPassword ? 'text' : 'password'" class="block w-full pr-16" required />
                    <button
                        type="button"
                        x-on:click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 px-3 text-xs font-semibold text-slate-600 hover:text-slate-900"
                        x-text="showPassword ? 'Hide' : 'Show'"
                    ></button>
                </div>
            </div>
            <div>
                <x-input-label value="Confirm Password" />
                <div class="relative mt-1">
                    <x-text-input name="password_confirmation" x-bind:type="showPasswordConfirmation ? 'text' : 'password'" class="block w-full pr-16" required />
                    <button
                        type="button"
                        x-on:click="showPasswordConfirmation = !showPasswordConfirmation"
                        class="absolute inset-y-0 right-0 px-3 text-xs font-semibold text-slate-600 hover:text-slate-900"
                        x-text="showPasswordConfirmation ? 'Hide' : 'Show'"
                    ></button>
                </div>
            </div>
            <div class="md:col-span-2">
                <x-input-label value="Roles" />
                <div class="mt-2 flex flex-wrap gap-3">
                    @foreach ($roles as $role)
                        <label class="inline-flex items-center gap-2 rounded-lg border border-[#E5E7EB] bg-white px-3 py-2 text-sm text-slate-700">
                            <input type="checkbox" name="roles[]" value="{{ $role->name }}" @checked(in_array($role->name, old('roles', []), true)) class="rounded border-gray-300 text-blue-600" />
                            <span>{{ $role->name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="flex items-end">
                <x-primary-button>Create User</x-primary-button>
            </div>
        </form>
    </x-card>

    <x-card title="User Lifecycle Manager" description="Search, suspend, reactivate, force reset, revoke sessions, and impersonate.">
        <form method="GET" action="{{ route('superadmin.users.index') }}" class="mb-4 grid gap-3 md:grid-cols-4">
            <x-text-input name="search" :value="request('search')" placeholder="Search name/email/phone" />
            <select name="role" class="rounded-xl border-[#D0D9E6] text-sm">
                <option value="">All roles</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}" @selected(request('role') === $role->name)>{{ $role->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-xl border-[#D0D9E6] text-sm">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="suspended" @selected(request('status') === 'suspended')>Suspended</option>
            </select>
            <x-secondary-button type="submit">Filter</x-secondary-button>
        </form>

        <div class="space-y-4">
            @foreach ($users as $user)
                <div class="rounded-2xl border border-[#E5E7EB] bg-white p-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                            <p class="text-xs text-[#4B5563]">{{ $user->email }} • {{ $user->phone ?: 'No phone' }}</p>
                            <p class="mt-1 text-xs text-[#6B7280]">
                                Roles: {{ $user->roles->pluck('name')->implode(', ') ?: 'None' }}
                                • Last login: {{ optional($user->last_login_at)?->format('d M Y, H:i') ?? 'Never' }}
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($user->is_active && ! $user->suspended_at)
                                <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-semibold text-emerald-700">Active</span>
                            @else
                                <span class="rounded-full bg-rose-100 px-2 py-1 text-xs font-semibold text-rose-700">Suspended</span>
                            @endif

                            @if ($user->two_factor_required)
                                <span class="rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-700">2FA Required</span>
                            @endif

                            <details>
                                <summary class="cursor-pointer rounded-lg border border-[#E5E7EB] px-3 py-1.5 text-xs font-semibold text-slate-700">Edit</summary>
                                <div class="mt-3 w-full rounded-xl border border-[#E5E7EB] bg-[#F8FAFF] p-3">
                                    <form method="POST" action="{{ route('superadmin.users.update', $user) }}" class="grid gap-3 md:grid-cols-2">
                                        @csrf
                                        @method('PUT')
                                        <x-text-input name="name" :value="$user->name" required />
                                        <x-text-input name="email" type="email" :value="$user->email" required />
                                        <x-text-input name="phone" :value="$user->phone" />
                                        <x-text-input name="password" placeholder="New password (optional)" />
                                        <div class="md:col-span-2">
                                            <p class="mb-2 text-xs font-medium text-[#4B5563]">Roles</p>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach ($roles as $role)
                                                    <label class="inline-flex items-center gap-2 rounded-lg border border-[#E5E7EB] bg-white px-2 py-1 text-xs">
                                                        <input type="checkbox" name="roles[]" value="{{ $role->name }}" @checked($user->roles->contains('name', $role->name)) class="rounded border-gray-300 text-blue-600" />
                                                        <span>{{ $role->name }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                        <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                                            <input type="checkbox" name="two_factor_required" value="1" @checked($user->two_factor_required) class="rounded border-gray-300 text-blue-600" />
                                            Require 2FA on login
                                        </label>
                                        <div class="md:col-span-2">
                                            <x-primary-button type="submit">Save Changes</x-primary-button>
                                        </div>
                                    </form>
                                </div>
                            </details>

                            <form method="POST" action="{{ route('superadmin.users.force-password-reset', $user) }}">
                                @csrf
                                <x-secondary-button type="submit">Force Reset</x-secondary-button>
                            </form>

                            <form method="POST" action="{{ route('superadmin.users.revoke-sessions', $user) }}">
                                @csrf
                                <x-secondary-button type="submit">Revoke Sessions</x-secondary-button>
                            </form>

                            @if (! $user->hasRole('Super Admin'))
                                <form method="POST" action="{{ route('superadmin.users.impersonate', $user) }}">
                                    @csrf
                                    <x-secondary-button type="submit">Impersonate</x-secondary-button>
                                </form>
                            @endif

                            @if ($user->is_active && ! $user->suspended_at)
                                <form method="POST" action="{{ route('superadmin.users.suspend', $user) }}">
                                    @csrf
                                    <x-danger-button type="submit">Suspend</x-danger-button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('superadmin.users.activate', $user) }}">
                                    @csrf
                                    <x-primary-button type="submit">Activate</x-primary-button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-5">
            {{ $users->links() }}
        </div>
    </x-card>
</x-app-layout>
