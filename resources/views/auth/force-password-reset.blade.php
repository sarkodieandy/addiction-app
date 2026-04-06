<x-app-layout title="Change Password" :breadcrumbs="['Security', 'Change Password']">
    <x-card title="Password reset required" description="You need to change your password before continuing.">
        <form method="POST" action="{{ route('password.force.update') }}" class="space-y-6" x-data="{ showCurrentPassword: false, showPassword: false, showPasswordConfirmation: false }">
            @csrf
            @method('PUT')

            <div>
                <x-input-label for="current_password" value="Current password" />
                <div class="relative mt-1">
                    <x-text-input id="current_password" name="current_password" x-bind:type="showCurrentPassword ? 'text' : 'password'" class="block w-full pr-16" required />
                    <button
                        type="button"
                        x-on:click="showCurrentPassword = !showCurrentPassword"
                        class="absolute inset-y-0 right-0 px-3 text-xs font-semibold text-slate-600 hover:text-slate-900"
                        x-text="showCurrentPassword ? 'Hide' : 'Show'"
                    ></button>
                </div>
                <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" value="New password" />
                <div class="relative mt-1">
                    <x-text-input id="password" name="password" x-bind:type="showPassword ? 'text' : 'password'" class="block w-full pr-16" required />
                    <button
                        type="button"
                        x-on:click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 px-3 text-xs font-semibold text-slate-600 hover:text-slate-900"
                        x-text="showPassword ? 'Hide' : 'Show'"
                    ></button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" value="Confirm password" />
                <div class="relative mt-1">
                    <x-text-input id="password_confirmation" name="password_confirmation" x-bind:type="showPasswordConfirmation ? 'text' : 'password'" class="block w-full pr-16" required />
                    <button
                        type="button"
                        x-on:click="showPasswordConfirmation = !showPasswordConfirmation"
                        class="absolute inset-y-0 right-0 px-3 text-xs font-semibold text-slate-600 hover:text-slate-900"
                        x-text="showPasswordConfirmation ? 'Hide' : 'Show'"
                    ></button>
                </div>
            </div>

            <div class="flex justify-end">
                <x-primary-button>Update password</x-primary-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
