<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laboratory report {{ $order->order_no }}</title>
    <style>
        body { font-family: Inter, Arial, sans-serif; color: #172033; margin: 2rem; }
        h1 { margin-bottom: .25rem; }
        .meta { margin-bottom: 1.5rem; color: #475569; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #cbd5e1; padding: .65rem; text-align: left; }
        th { background: #f1f5f9; }
        .verified { margin-top: 1.5rem; }
        @media print { body { margin: 0; } }
    </style>
</head>
<body>
    @include('components.print.branding')
    <x-print-button class="no-print" />
    <h1>Laboratory report</h1>
    <div class="meta">
        <div data-print-reference-source>Order: {{ $order->order_no }}</div>
        <div>Patient: {{ $order->patient->first_name }} {{ $order->patient->last_name }}</div>
        <div>Ordered: {{ $order->ordered_at->format('Y-m-d H:i') }}</div>
        <div>Ordering doctor: {{ $order->doctor_name_snapshot ?: 'Not specified' }}</div>
    </div>
    <table>
        <thead><tr><th>Test</th><th>Specimen</th><th>Result</th><th>Reference</th><th>Verification</th></tr></thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->test_name_snapshot }} ({{ $item->test_code_snapshot }})</td>
                    <td>{{ $item->specimen_type_snapshot ?: 'Not specified' }}</td>
                    <td>{{ $item->result_value }} {{ $item->unit_snapshot }}</td>
                    <td>{{ $item->reference_range_snapshot ?: 'Not specified' }}</td>
                    <td>{{ $item->verifiedBy?->name ?: 'Former user' }} - {{ $item->verified_at?->format('Y-m-d H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @if($order->clinical_notes)<p><strong>Clinical notes:</strong> {{ $order->clinical_notes }}</p>@endif
    <p class="verified">All results in this report were verified by a user other than the user who entered them.</p>
    @vite('resources/js/print.js')
    @include('components.action-icons')
</body>
</html>
