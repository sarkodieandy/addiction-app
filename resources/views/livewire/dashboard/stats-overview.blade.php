<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
        <p class="text-sm text-[#4B5563]">Total Students</p>
        <p class="mt-2 text-3xl font-semibold text-[#1D4ED8]">{{ $stats['students'] ?? 0 }}</p>
    </div>
    <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
        <p class="text-sm text-[#4B5563]">Total Teachers</p>
        <p class="mt-2 text-3xl font-semibold text-[#1D4ED8]">{{ $stats['teachers'] ?? 0 }}</p>
    </div>
    <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
        <p class="text-sm text-[#4B5563]">Total Parents</p>
        <p class="mt-2 text-3xl font-semibold text-[#1D4ED8]">{{ $stats['parents'] ?? 0 }}</p>
    </div>
    <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
        <p class="text-sm text-[#4B5563]">Total Classes</p>
        <p class="mt-2 text-3xl font-semibold text-[#1D4ED8]">{{ $stats['classes'] ?? 0 }}</p>
    </div>
    <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
        <p class="text-sm text-[#4B5563]">Active Subjects</p>
        <p class="mt-2 text-3xl font-semibold text-[#1D4ED8]">{{ $stats['subjects'] ?? 0 }}</p>
    </div>
    <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
        <p class="text-sm text-[#4B5563]">Fees Collected</p>
        <p class="mt-2 text-2xl font-semibold text-[#1D4ED8]">GHS {{ number_format($stats['fees_collected'] ?? 0, 2) }}</p>
    </div>
    <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
        <p class="text-sm text-[#4B5563]">Outstanding Fees</p>
        <p class="mt-2 text-2xl font-semibold text-[#1D4ED8]">GHS {{ number_format($stats['outstanding_fees'] ?? 0, 2) }}</p>
    </div>
    <div class="sms-reveal sms-surface rounded-2xl border border-[#E5E7EB] bg-white p-5 shadow-sm">
        <p class="text-sm text-[#4B5563]">Attendance Today</p>
        <p class="mt-2 text-3xl font-semibold text-[#1D4ED8]">{{ $stats['attendance_today'] ?? 0 }}</p>
    </div>
</div>
