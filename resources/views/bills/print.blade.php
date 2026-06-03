<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice - {{ $bill->invoice_number }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .invoice-box { max-width: 800px; margin: 20px auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .table-bordered th, .table-bordered td { padding: 10px; }
        @media print {
            .no-print { display: none !important; }
            .invoice-box { border: none; box-shadow: none; margin: 0; }
            body { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="text-center no-print mb-3">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer me-1"></i>Print Invoice
            </button>
            <a href="{{ route('bills.show', $bill) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
        </div>

        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1">Hospital Billing System</h3>
            <p class="mb-0">Nyarugenge District, Rwanda</p>
            <p class="mb-0"><small>Phone: +250 788 XXX XXX | Email: info@hospital.rw</small></p>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-6">
                <h6 class="text-uppercase text-muted small">Bill To:</h6>
                <h5 class="fw-bold">{{ $bill->patient->name }}</h5>
                <p class="mb-0">Phone: {{ $bill->patient->phone ?? 'N/A' }}</p>
            </div>
            <div class="col-6 text-end">
                <h6 class="text-uppercase text-muted small">Invoice:</h6>
                <h4 class="fw-bold">{{ $bill->invoice_number }}</h4>
                <p class="mb-0">Date: {{ $bill->date->format('F d, Y') }}</p>
                <p class="mb-0">Status:
                    <span class="badge bg-{{ $bill->payment_status == 'paid' ? 'success' : ($bill->payment_status == 'partial' ? 'warning' : 'danger') }}">
                        {{ ucfirst($bill->payment_status) }}
                    </span>
                </p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Service Description</th>
                    <th class="text-end">Price (RWF)</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Total (RWF)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bill->billDetails as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $detail->service->name }}</td>
                    <td class="text-end">{{ number_format($detail->price, 0) }}</td>
                    <td class="text-center">{{ $detail->quantity }}</td>
                    <td class="text-end">{{ number_format($detail->total, 0) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end fw-bold">Total Amount</td>
                    <td class="text-end fw-bold fs-5">{{ number_format($bill->total_amount, 0) }} RWF</td>
                </tr>
            </tfoot>
        </table>

        @if($bill->payments->count() > 0)
        <div class="row mt-4">
            <div class="col-12">
                <h6>Payment History</h6>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Method</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bill->payments as $payment)
                        <tr>
                            <td>{{ $payment->payment_date->format('d M Y') }}</td>
                            <td>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</td>
                            <td class="text-end">{{ number_format($payment->amount, 0) }} RWF</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        @if($bill->notes)
        <div class="mt-3 p-3 bg-light rounded">
            <strong>Notes:</strong>
            <p class="mb-0">{{ $bill->notes }}</p>
        </div>
        @endif

        <hr>

        <div class="row mt-4">
            <div class="col-6">
                <p class="mb-0"><small>Authorized Signature</small></p>
                <br>
                <p class="border-top pt-1" style="width: 200px;"><small>Hospital Stamp</small></p>
            </div>
            <div class="col-6 text-end">
                <p class="mb-0"><small>Payment Terms: Due on receipt</small></p>
                <p class="mb-0"><small>Thank you for your business!</small></p>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            // Auto print if URL parameter ?print=1 is present
            const params = new URLSearchParams(window.location.search);
            if (params.get('print') === '1') {
                window.print();
            }
        };
    </script>
</body>
</html>
