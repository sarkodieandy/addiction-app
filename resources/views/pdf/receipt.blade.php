<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <style>
            body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
            .header, .section { margin-bottom: 20px; }
            .box { border: 1px solid #cbd5e1; padding: 16px; border-radius: 8px; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border-bottom: 1px solid #e2e8f0; padding: 10px 0; text-align: left; }
            .muted { color: #64748b; }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>School Fee Receipt</h1>
            <p class="muted">Receipt #: {{ $payment->reference ?? 'N/A' }}</p>
        </div>

        <div class="section box">
            <table>
                <tr><th>Student</th><td>{{ $payment->student?->user?->name }}</td></tr>
                <tr><th>Class</th><td>{{ $payment->student?->schoolClass?->name }}</td></tr>
                <tr><th>Fee</th><td>{{ $payment->feeBill?->fee?->name ?? 'General payment' }}</td></tr>
                <tr><th>Amount Paid</th><td>GHS {{ number_format($payment->amount, 2) }}</td></tr>
                <tr><th>Method</th><td>{{ strtoupper($payment->method) }}</td></tr>
                <tr><th>Paid At</th><td>{{ optional($payment->paid_at)->format('d M Y H:i') }}</td></tr>
            </table>
        </div>

        <p class="muted">Processed by {{ $payment->cashier?->name ?? 'System' }}</p>
    </body>
</html>
