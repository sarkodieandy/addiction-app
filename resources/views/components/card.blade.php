@props(['title' => null, 'description' => null, 'actions' => null, 'padding' => 'p-6'])

<section class="sms-reveal sms-surface rounded-2xl border border-[#E2E8F0] bg-white shadow-[0_10px_30px_rgba(15,23,42,0.06)]">
    @if ($title || $description || $actions)
        <div class="flex flex-col gap-3 border-b border-[#E2E8F0] bg-[#F8FAFF] px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                @if ($title)
                    <h2 class="text-base font-semibold text-[#1E3A8A]">{{ $title }}</h2>
                @endif
                @if ($description)
                    <p class="mt-1 text-sm text-[#4B5563]">{{ $description }}</p>
                @endif
            </div>

            @if ($actions)
                <div>{{ $actions }}</div>
            @endif
        </div>
    @endif

    <div class="{{ $padding }}">
        {{ $slot }}
    </div>
</section>
