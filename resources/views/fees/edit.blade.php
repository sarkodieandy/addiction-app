<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Edit Fee Structure">
        <form method="POST" action="{{ route('admin.fees.update', $fee) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('fees.form')
            <div class="flex justify-end"><x-primary-button>Save changes</x-primary-button></div>
        </form>
    </x-card>
</x-app-layout>
