<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Weekly Report - {{ $weekStart }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; padding: 20px; }
        .header { text-align: center; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #28a745; }
        .header h2 { margin: 0; color: #28a745; font-size: 18px; }
        .header p { margin: 3px 0; color: #666; font-size: 10px; }
        .stats { margin-bottom: 15px; }
        .stats table { width: 100%; border-collapse: collapse; }
        .stats td { padding: 8px; text-align: center; border: 1px solid #ddd; font-size: 11px; }
        .stats .number { font-size: 16px; font-weight: bold; color: #28a745; display: block; }
        .stats .label { color: #666; font-size: 9px; text-transform: uppercase; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.data th { background: #28a745; color: #fff; padding: 6px; text-align: left; font-size: 9px; text-transform: uppercase; }
        table.data th.right { text-align: right; }
        table.data td { padding: 5px 6px; border-bottom: 1px solid #eee; font-size: 10px; }
        table.data td.right { text-align: right; }
        .footer { text-align: center; font-size: 9px; color: #999; padding-top: 10px; border-top: 1px solid #eee; margin-top: 15px; }
        .section-title { font-size: 12px; font-weight: bold; margin: 10px 0 5px 0; color: #333; }
        .period { background: #f8f9fa; padding: 8px; border-radius: 4px; margin-bottom: 10px; text-align: center; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Hospital Billing System</h2>
        <p>Nyarugenge District, Rwanda</p>
        <p><strong>Weekly Billing Report</strong></p>
    </div>

    <div class="period">
        <strong>Period:</strong> {{ \Carbon\Carbon::parse($weekStart)->format('d M Y') }} - {{ \Carbon\Carbon::parse($weekEnd)->format('d M Y') }}
    </div>

    <div class="stats">
        <table>
            <tr>
                <td><span class="number">{{ $totalBills }}</span><span class="label">Total Bills</span></td>
                <td><span class="number">{{ number_format($totalAmount, 0) }} RWF</span><span class="label">Total Amount</span></td>
                <td><span class="number" style="color: #28a745;">{{ number_format($totalRevenue, 0) }} RWF</span><span class="label">Revenue Collected</span></td>
            </tr>
        </table>
    </div>

    <div class="section-title">Daily Breakdown</div>
    <table class="data">
        <thead>
            <tr>
                <th>Day</th>
                <th class="right">Bills</th>
                <th class="right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dailyBreakdown as $day)
            <tr>
                <td>{{ \Carbon\Carbon::parse($day->day)->format('D, d M') }}</td>
                <td class="right">{{ $day->bill_count }}</td>
                <td class="right">{{ number_format($day->total, 0) }} RWF</td>
            </tr>
            @empty
            <tr><td colspan="3" style="text-align: center; color: #999;">No data this week.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="section-title">All Bills</div>
    <table class="data">
        <thead>
            <tr>
                <th>Invoice</th>
                <th>Patient</th>
                <th>Date</th>
                <th class="right">Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bills as $bill)
            <tr>
                <td>{{ $bill->invoice_number }}</td>
                <td>{{ $bill->patient->name }}</td>
                <td>{{ $bill->date->format('d M') }}</td>
                <td class="right">{{ number_format($bill->total_amount, 0) }}</td>
                <td>{{ ucfirst($bill->payment_status) }}</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align: center; color: #999;">No bills this week.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ now()->format('F d, Y H:i') }} | Hospital Billing System &copy; {{ date('Y') }}
    </div>
</body>
</html>
