<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Fee Setup" description="Define fee structures and billing cycles.">
        <x-slot name="actions">
            <div class="flex gap-3">
                <a href="{{ route('admin.fees.bills') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-700" wire:navigate>Fee bills</a>
                <a href="{{ route('admin.fees.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white" wire:navigate>Create fee</a>
            </div>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Term</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($fees as $fee)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $fee->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $fee->schoolClass?->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $fee->term }} {{ $fee->year }}</td>
                            <td class="px-4 py-3 text-slate-900">GHS {{ number_format($fee->amount, 2) }}</td>
                            <td class="px-4 py-3 text-right"><a href="{{ route('admin.fees.edit', $fee) }}" wire:navigate>Edit</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No fee structures created.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $fees->links() }}</div>
    </x-card>
</x-app-layout>
