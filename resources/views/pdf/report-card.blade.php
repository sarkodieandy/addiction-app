<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <style>
            body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
            h1, h2 { margin: 0; }
            .muted { color: #64748b; }
            .card { border: 1px solid #cbd5e1; padding: 16px; margin-bottom: 18px; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border-bottom: 1px solid #e2e8f0; padding: 8px 0; text-align: left; }
        </style>
    </head>
    <body>
        <div class="card">
            <h1>Student Report Card</h1>
            <p class="muted">{{ $exam->name }} • {{ $exam->term }} • {{ $exam->year }}</p>
        </div>

        <div class="card">
            <table>
                <tr><th>Student</th><td>{{ $student->user?->name }}</td></tr>
                <tr><th>Admission No.</th><td>{{ $student->admission_no }}</td></tr>
                <tr><th>Class</th><td>{{ $student->schoolClass?->name }}</td></tr>
                <tr><th>Parent</th><td>{{ $student->parentProfile?->user?->name }}</td></tr>
            </table>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Class Score</th>
                        <th>Exam Score</th>
                        <th>Total</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($results as $result)
                        <tr>
                            <td>{{ $result->subject?->name }}</td>
                            <td>{{ number_format($result->class_score, 1) }}</td>
                            <td>{{ number_format($result->exam_score, 1) }}</td>
                            <td>{{ number_format($result->total, 1) }}</td>
                            <td>{{ $result->grade }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card">
            <table>
                <tr><th>Average</th><td>{{ number_format($average, 2) }}</td></tr>
                <tr><th>Attendance Rate</th><td>{{ number_format($attendance_rate, 2) }}%</td></tr>
                <tr><th>Outstanding Fees</th><td>GHS {{ number_format($fee_balance, 2) }}</td></tr>
            </table>
        </div>
    </body>
</html>
