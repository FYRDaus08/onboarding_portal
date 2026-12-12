<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        h1 { font-size: 18px; margin-bottom: 2px; }
        .ref { color: #555; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #999; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #eee; width: 30%; }
        .sign { margin-top: 56px; }
        .sign td { border: none; padding-top: 28px; width: 50%; }
        .line { border-top: 1px solid #111; padding-top: 4px; }
    </style>
</head>
<body>
    <h1>Laptop Handover &amp; Acceptance Form</h1>
    <div class="ref">Reference HO-{{ str_pad($handover->id, 5, '0', STR_PAD_LEFT) }}</div>

    <table>
        <tr><th>Employee</th><td>{{ $handover->employee->name }} ({{ $handover->employee->email }})</td></tr>
        <tr><th>Device</th><td>{{ $handover->device->brand }} {{ $handover->device->model }}</td></tr>
        <tr><th>Asset tag</th><td>{{ $handover->device->asset_tag }}</td></tr>
        <tr><th>Serial number</th><td>{{ $handover->device->serial_no }}</td></tr>
        <tr><th>Operating system</th><td>{{ $handover->device->os ?? '-' }}</td></tr>
        <tr><th>Handover date</th><td>{{ $handover->handover_date->format('d M Y') }}</td></tr>
        <tr><th>Condition</th><td>{{ $handover->condition }}</td></tr>
        <tr><th>Accessories</th><td>{{ $handover->accessories->pluck('name')->join(', ') ?: 'None' }}</td></tr>
        <tr><th>Notes</th><td>{{ $handover->notes ?? '-' }}</td></tr>
        <tr><th>Return date</th><td>{{ $handover->return_date?->format('d M Y') ?? 'Not returned' }}</td></tr>
    </table>

    <p style="margin-top: 16px;">
        By acknowledging this form, the employee confirms receipt of the device above in the stated
        condition and agrees to follow the company IT acceptable use policy.
    </p>

    <table class="sign">
        <tr>
            <td>
                <div class="line">Issued by: {{ $handover->issuer->name }} (IT)</div>
            </td>
            <td>
                <div class="line">
                    Received by: {{ $handover->employee->name }}<br>
                    @if ($handover->acknowledged_at)
                        Acknowledged online on {{ $handover->acknowledged_at->format('d M Y, H:i') }}
                    @else
                        Not yet acknowledged
                    @endif
                </div>
            </td>
        </tr>
    </table>
</body>
</html>