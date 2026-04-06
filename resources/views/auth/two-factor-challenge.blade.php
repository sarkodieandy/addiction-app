<x-guest-layout>
    <div class="space-y-5">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">Two-Factor Verification</h1>
            <p class="mt-1 text-sm text-[#4B5563]">Enter the 6-digit code sent to your email to complete sign in.</p>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($debugCode)
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                Local dev code: <span class="font-semibold">{{ $debugCode }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('two-factor.verify') }}" class="space-y-4">
            @csrf
            <div>
                <x-input-label for="code" value="Verification Code" />
                <x-text-input id="code" name="code" type="text" maxlength="6" required autofocus class="mt-1 block w-full" />
                <x-input-error :messages="$errors->get('code')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between gap-2">
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#1D4ED8] bg-[#2563EB] px-4 py-2.5 text-sm font-semibold text-white shadow-[0_10px_24px_rgba(37,99,235,0.28)] transition hover:bg-[#1D4ED8]">
                    Verify & Continue
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('two-factor.resend') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-[#2563EB] hover:text-[#1D4ED8]">Resend code</button>
        </form>
    </div>
</x-guest-layout>
