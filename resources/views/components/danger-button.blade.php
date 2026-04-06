<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 rounded-xl border border-[#DC2626] bg-[#DC2626] px-4 py-2.5 text-sm font-semibold text-white shadow-[0_10px_24px_rgba(220,38,38,0.24)] transition hover:bg-[#B91C1C] hover:shadow-[0_14px_28px_rgba(185,28,28,0.3)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#FCA5A5] focus-visible:ring-offset-2 focus-visible:ring-offset-white active:translate-y-px disabled:cursor-not-allowed disabled:opacity-50 disabled:shadow-none']) }}>
    {{ $slot }}
</button>
