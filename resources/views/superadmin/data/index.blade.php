<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <x-card title="Orphan Students"><p class="text-3xl font-semibold text-amber-600">{{ number_format($summary['orphan_students']) }}</p></x-card>
        <x-card title="Orphan Fee Bills"><p class="text-3xl font-semibold text-amber-600">{{ number_format($summary['orphan_fee_bills']) }}</p></x-card>
        <x-card title="Payments Without Bill"><p class="text-3xl font-semibold text-rose-600">{{ number_format($summary['payments_without_bill']) }}</p></x-card>
        <x-card title="Inconsistent Results"><p class="text-3xl font-semibold text-rose-600">{{ number_format($summary['inconsistent_results']) }}</p></x-card>
    </div>

    <x-card title="Data Export Center" description="Export canonical CSV datasets for audits and compliance reporting.">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('superadmin.data.export', 'users') }}" class="rounded-lg border border-[#E5E7EB] bg-white px-3 py-2 text-sm font-semibold text-slate-700">Export Users CSV</a>
            <a href="{{ route('superadmin.data.export', 'students') }}" class="rounded-lg border border-[#E5E7EB] bg-white px-3 py-2 text-sm font-semibold text-slate-700">Export Students CSV</a>
            <a href="{{ route('superadmin.data.export', 'payments') }}" class="rounded-lg border border-[#E5E7EB] bg-white px-3 py-2 text-sm font-semibold text-slate-700">Export Payments CSV</a>
            <a href="{{ route('superadmin.data.export', 'results') }}" class="rounded-lg border border-[#E5E7EB] bg-white px-3 py-2 text-sm font-semibold text-slate-700">Export Results CSV</a>
        </div>
    </x-card>

    <div class="grid gap-6 xl:grid-cols-3">
        <x-card title="Duplicate Emails">
            <div class="space-y-2 text-sm">
                @forelse ($summary['duplicate_emails'] as $item)
                    <div class="flex items-center justify-between rounded-lg border border-[#E5E7EB] px-3 py-2">
                        <span class="truncate text-slate-700">{{ $item->email }}</span>
                        <span class="font-semibold text-rose-600">{{ $item->total }}</span>
                    </div>
                @empty
                    <p class="text-[#4B5563]">No duplicate emails found.</p>
                @endforelse
            </div>
        </x-card>

        <x-card title="Duplicate Phones">
            <div class="space-y-2 text-sm">
                @forelse ($summary['duplicate_phones'] as $item)
                    <div class="flex items-center justify-between rounded-lg border border-[#E5E7EB] px-3 py-2">
                        <span class="truncate text-slate-700">{{ $item->phone }}</span>
                        <span class="font-semibold text-rose-600">{{ $item->total }}</span>
                    </div>
                @empty
                    <p class="text-[#4B5563]">No duplicate phones found.</p>
                @endforelse
            </div>
        </x-card>

        <x-card title="Duplicate Admission Numbers">
            <div class="space-y-2 text-sm">
                @forelse ($summary['duplicate_admission_numbers'] as $item)
                    <div class="flex items-center justify-between rounded-lg border border-[#E5E7EB] px-3 py-2">
                        <span class="truncate text-slate-700">{{ $item->admission_no }}</span>
                        <span class="font-semibold text-rose-600">{{ $item->total }}</span>
                    </div>
                @empty
                    <p class="text-[#4B5563]">No duplicate admission numbers found.</p>
                @endforelse
            </div>
        </x-card>
    </div>
</x-app-layout>
