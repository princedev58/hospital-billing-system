<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Revenue Report - {{ $year }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #333; padding: 20px; }
        .header { text-align: center; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #0dcaf0; }
        .header h2 { margin: 0; color: #0d6efd; font-size: 18px; }
        .header p { margin: 3px 0; color: #666; font-size: 10px; }
        .stats { margin-bottom: 15px; }
        .stats table { width: 100%; border-collapse: collapse; }
        .stats td { padding: 8px; text-align: center; border: 1px solid #ddd; font-size: 11px; }
        .stats .number { font-size: 16px; font-weight: bold; color: #0d6efd; display: block; }
        .stats .label { color: #666; font-size: 9px; text-transform: uppercase; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.data th { background: #0dcaf0; color: #333; padding: 6px; text-align: left; font-size: 9px; text-transform: uppercase; }
        table.data th.right { text-align: right; }
        table.data td { padding: 5px 6px; border-bottom: 1px solid #eee; font-size: 10px; }
        table.data td.right { text-align: right; }
        .footer { text-align: center; font-size: 9px; color: #999; padding-top: 10px; border-top: 1px solid #eee; margin-top: 15px; }
        .section-title { font-size: 12px; font-weight: bold; margin: 10px 0 5px 0; color: #333; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Hospital Billing System</h2>
        <p>Nyarugenge District, Rwanda</p>
        <p><strong>Revenue Report</strong> | Year {{ $year }}</p>
    </div>

    <div class="stats">
        <table>
            <tr>
                <td><span class="number">{{ number_format($totalYearlyRevenue, 0) }} RWF</span><span class="label">Annual Revenue</span></td>
                <td><span class="number">{{ $totalPayments }}</span><span class="label">Total Payments</span></td>
            </tr>
        </table>
    </div>

    <div class="section-title">Monthly Revenue</div>
    <table class="data">
        <thead>
            <tr>
                <th>Month</th>
                <th class="right">Payments</th>
                <th class="right">Revenue</th>
            </tr>
        </thead>
        <tbody>
            @forelse($monthlyRevenue as $revenue)
            <tr>
                <td>{{ \Carbon\Carbon::createFromDate($revenue->year, $revenue->month, 1)->format('F') }}</td>
                <td class="right">{{ $revenue->payment_count }}</td>
                <td class="right">{{ number_format($revenue->total, 0) }} RWF</td>
            </tr>
            @empty
            <tr><td colspan="3" style="text-align: center; color: #999;">No revenue data for {{ $year }}.</td></tr>
            @endforelse
            <tr style="font-weight: bold; background: #f0f8ff;">
                <td>Total</td>
                <td class="right">{{ $totalPayments }}</td>
                <td class="right">{{ number_format($totalYearlyRevenue, 0) }} RWF</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Top Services</div>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 10%;">#</th>
                <th>Service</th>
                <th class="right">Quantity</th>
                <th class="right">Revenue</th>
            </tr>
        </thead>
        <tbody>
            @forelse($serviceRevenue as $index => $service)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $service->name }}</td>
                <td class="right">{{ $service->quantity }}</td>
                <td class="right">{{ number_format($service->total, 0) }} RWF</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align: center; color: #999;">No service data for {{ $year }}.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ now()->format('F d, Y H:i') }} | Hospital Billing System &copy; {{ date('Y') }}
    </div>
</body>
</html>
