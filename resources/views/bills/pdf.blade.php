<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $bill->invoice_number }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #0d6efd;
        }
        .header h2 {
            margin: 0 0 5px 0;
            color: #0d6efd;
            font-size: 20px;
        }
        .header p {
            margin: 2px 0;
            color: #666;
            font-size: 11px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 3px 0;
            vertical-align: top;
        }
        .info-table .label {
            color: #888;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .info-table .value {
            font-weight: bold;
            font-size: 13px;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table.items th {
            background: #0d6efd;
            color: #fff;
            padding: 8px 6px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        table.items th.right {
            text-align: right;
        }
        table.items th.center {
            text-align: center;
        }
        table.items td {
            padding: 7px 6px;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }
        table.items td.right {
            text-align: right;
        }
        table.items td.center {
            text-align: center;
        }
        table.items tfoot td {
            border-bottom: none;
            font-weight: bold;
            font-size: 13px;
        }
        .total-row td {
            padding-top: 10px;
            border-top: 2px solid #333;
        }
        .summary {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
        .summary-table {
            width: 100%;
        }
        .summary-table td {
            padding: 3px 0;
        }
        .summary-table .right {
            text-align: right;
        }
        .badge-paid {
            color: #28a745;
            font-weight: bold;
        }
        .badge-unpaid {
            color: #dc3545;
            font-weight: bold;
        }
        .badge-partial {
            color: #ffc107;
            font-weight: bold;
        }
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #999;
            padding: 10px 20px;
            border-top: 1px solid #eee;
        }
        .notes-box {
            margin-top: 15px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 4px;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Hospital Billing System</h2>
        <p>Nyarugenge District, Rwanda</p>
        <p>Phone: +250 788 XXX XXX | Email: info@hospital.rw</p>
    </div>

    <table class="info-table">
        <tr>
            <td style="width: 50%;">
                <div class="label">Bill To</div>
                <div class="value">{{ $bill->patient->name }}</div>
                <div style="font-size: 11px; color: #666;">Phone: {{ $bill->patient->phone ?? 'N/A' }}</div>
            </td>
            <td style="width: 50%; text-align: right;">
                <div class="label">Invoice</div>
                <div class="value">{{ $bill->invoice_number }}</div>
                <div style="font-size: 11px; color: #666;">Date: {{ $bill->date->format('F d, Y') }}</div>
                <div style="font-size: 11px; margin-top: 3px;">
                    @if($bill->payment_status == 'paid')
                        <span class="badge-paid">&#10003; Paid</span>
                    @elseif($bill->payment_status == 'partial')
                        <span class="badge-partial">&#9888; Partial</span>
                    @else
                        <span class="badge-unpaid">&#10007; Unpaid</span>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 45%;">Service Description</th>
                <th class="right" style="width: 18%;">Price (RWF)</th>
                <th class="center" style="width: 10%;">Qty</th>
                <th class="right" style="width: 22%;">Total (RWF)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bill->billDetails as $index => $detail)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $detail->service->name }}</td>
                <td class="right">{{ number_format($detail->price, 0) }}</td>
                <td class="center">{{ $detail->quantity }}</td>
                <td class="right">{{ number_format($detail->total, 0) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="right">Total Amount:</td>
                <td class="right">{{ number_format($bill->total_amount, 0) }} RWF</td>
            </tr>
        </tfoot>
    </table>

    @if($bill->payments->count() > 0)
    <div class="summary">
        <h4 style="margin: 0 0 8px 0; font-size: 12px; color: #333;">Payment History</h4>
        <table class="items" style="margin-bottom: 0;">
            <thead>
                <tr>
                    <th style="width: 30%;">Date</th>
                    <th style="width: 30%;">Method</th>
                    <th class="right" style="width: 40%;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bill->payments as $payment)
                <tr>
                    <td>{{ $payment->payment_date->format('d M Y') }}</td>
                    <td>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</td>
                    <td class="right">{{ number_format($payment->amount, 0) }} RWF</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" class="right" style="font-weight: bold;">Total Paid:</td>
                    <td class="right" style="font-weight: bold; color: #28a745;">{{ number_format($bill->paid_amount, 0) }} RWF</td>
                </tr>
                @if($bill->outstanding_balance > 0)
                <tr>
                    <td colspan="2" class="right" style="font-weight: bold;">Outstanding:</td>
                    <td class="right" style="font-weight: bold; color: #dc3545;">{{ number_format($bill->outstanding_balance, 0) }} RWF</td>
                </tr>
                @endif
            </tfoot>
        </table>
    </div>
    @endif

    @if($bill->notes)
    <div class="notes-box">
        <strong>Notes:</strong> {{ $bill->notes }}
    </div>
    @endif

    <div class="footer">
        <p>Generated on {{ now()->format('F d, Y H:i') }} | Hospital Billing System &copy; {{ date('Y') }}</p>
        <p style="margin-top: 2px;">Payment Terms: Due on receipt | Thank you for your business!</p>
    </div>
</body>
</html>
