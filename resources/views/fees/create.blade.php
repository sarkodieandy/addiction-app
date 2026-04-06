<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Create Fee Structure">
        <form method="POST" action="{{ route('admin.fees.store') }}" class="space-y-6">
            @csrf
            @include('fees.form', ['fee' => new \App\Models\Fee()])
            <div class="flex justify-end"><x-primary-button>Create fee</x-primary-button></div>
        </form>
    </x-card>
</x-app-layout>
