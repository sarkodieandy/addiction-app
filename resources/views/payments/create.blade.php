<x-app-layout :title="$title" :breadcrumbs="$breadcrumbs">
    <x-card title="Record Payment" description="Capture school fee payments and generate a receipt immediately.">
        <form method="POST" action="{{ route('admin.payments.store') }}" class="grid gap-6 md:grid-cols-2">
            @csrf
            <div>
                <x-input-label for="student_id" value="Student" />
                <select id="student_id" name="student_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}">{{ $student->user?->name }} • {{ $student->schoolClass?->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="fee_bill_id" value="Open Bill" />
                <select id="fee_bill_id" name="fee_bill_id" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    <option value="">Auto-apply oldest bill</option>
                    @foreach ($feeBills as $bill)
                        <option value="{{ $bill->id }}">{{ $bill->student?->user?->name }} • {{ $bill->fee?->name }} • GHS {{ number_format($bill->balance, 2) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="amount" value="Amount" />
                <x-text-input id="amount" name="amount" type="number" step="0.01" class="mt-1 block w-full" required />
            </div>
            <div>
                <x-input-label for="method" value="Method" />
                <select id="method" name="method" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
                    @foreach (['cash', 'momo', 'card', 'bank_transfer'] as $method)
                        <option value="{{ $method }}">{{ strtoupper($method) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <x-input-label for="reference" value="Reference" />
                <x-text-input id="reference" name="reference" class="mt-1 block w-full" />
            </div>
            <div>
                <x-input-label for="phone_number" value="MoMo / Contact Number" />
                <x-text-input id="phone_number" name="phone_number" class="mt-1 block w-full" />
            </div>
            <div>
                <x-input-label for="paid_at" value="Payment Date" />
                <x-text-input id="paid_at" name="paid_at" type="date" class="mt-1 block w-full" :value="now()->format('Y-m-d')" />
            </div>
            <div class="md:col-span-2">
                <x-input-label for="notes" value="Notes" />
                <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-xl border-slate-300 text-sm"></textarea>
            </div>
            <div class="md:col-span-2 flex justify-end">
                <x-primary-button>Save payment</x-primary-button>
            </div>
        </form>
    </x-card>
</x-app-layout>
