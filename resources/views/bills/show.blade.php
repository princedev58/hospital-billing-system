@extends('layouts.app')

@section('page-title', 'Bill Details')
@section('title', 'Bill Details - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Bill #{{ $bill->invoice_number }}</h6>
                    <div>
                        <a href="{{ route('bills.pdf', $bill) }}" class="btn btn-sm btn-outline-danger" title="Download PDF">
                            <i class="bi bi-file-pdf me-1"></i>PDF
                        </a>
                        <a href="{{ route('bills.print', $bill) }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                            <i class="bi bi-printer me-1"></i>Print
                        </a>
                        <a href="{{ route('bills.edit', $bill) }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Patient</small>
                            <h6 class="fw-bold">{{ $bill->patient->name }}</h6>
                            <small class="text-muted">{{ $bill->patient->phone ?? 'No phone' }}</small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted d-block">Invoice Date</small>
                            <h6>{{ $bill->date->format('F d, Y') }}</h6>
                            <span class="badge bg-{{ $bill->payment_status == 'paid' ? 'success' : ($bill->payment_status == 'partial' ? 'warning' : 'danger') }} fs-6">
                                {{ ucfirst($bill->payment_status) }}
                            </span>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Service</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bill->billDetails as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $detail->service->name }}</td>
                                    <td class="text-end">{{ number_format($detail->price, 0) }} RWF</td>
                                    <td class="text-center">{{ $detail->quantity }}</td>
                                    <td class="text-end fw-bold">{{ number_format($detail->total, 0) }} RWF</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end fw-bold">Total Amount:</td>
                                    <td class="text-end fw-bold fs-5 text-primary">{{ number_format($bill->total_amount, 0) }} RWF</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if($bill->notes)
                    <div class="mt-3 p-3 bg-light rounded-3">
                        <small class="text-muted d-block">Notes:</small>
                        <p class="mb-0">{{ $bill->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Payment History -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="bi bi-credit-card me-2 text-success"></i>Payment History</h6>
                    @if($bill->payment_status != 'paid')
                    <a href="{{ route('payments.create', ['bill_id' => $bill->id]) }}" class="btn btn-sm btn-success">
                        <i class="bi bi-plus-circle me-1"></i>Record Payment
                    </a>
                    @endif
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Reference</th>
                                    <th>Date</th>
                                    <th>Method</th>
                                    <th class="text-end">Amount</th>
                                    <th>Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bill->payments as $payment)
                                <tr>
                                    <td>{{ $payment->reference_number }}</td>
                                    <td>{{ $payment->payment_date->format('d M Y') }}</td>
                                    <td>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                    <td class="text-end fw-bold text-success">{{ number_format($payment->amount, 0) }} RWF</td>
                                    <td>{{ $payment->notes ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3 text-muted">No payments recorded yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($bill->payments->count() > 0)
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total Paid:</td>
                                    <td class="text-end fw-bold text-success">{{ number_format($bill->paid_amount, 0) }} RWF</td>
                                    <td></td>
                                </tr>
                                @if($bill->outstanding_balance > 0)
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Outstanding Balance:</td>
                                    <td class="text-end fw-bold text-danger">{{ number_format($bill->outstanding_balance, 0) }} RWF</td>
                                    <td></td>
                                </tr>
                                @endif
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0"><i class="bi bi-info-circle me-2 text-info"></i>Summary</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block">Patient</small>
                        <h6>{{ $bill->patient->name }}</h6>
                        <a href="{{ route('patients.show', $bill->patient) }}" class="btn btn-sm btn-outline-info mt-1">
                            <i class="bi bi-person me-1"></i>View Patient Profile
                        </a>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Bill:</span>
                        <span class="fw-bold">{{ number_format($bill->total_amount, 0) }} RWF</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Paid:</span>
                        <span class="fw-bold text-success">{{ number_format($bill->paid_amount, 0) }} RWF</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">Balance:</span>
                        <span class="fw-bold {{ $bill->outstanding_balance > 0 ? 'text-danger' : 'text-success' }}">
                            {{ $bill->outstanding_balance > 0 ? number_format($bill->outstanding_balance, 0) . ' RWF' : 'Fully Paid' }}
                        </span>
                    </div>
                    <hr>
                    <small class="text-muted d-block">Invoice #: {{ $bill->invoice_number }}</small>
                    <small class="text-muted d-block">Created: {{ $bill->created_at->format('d M Y H:i') }}</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
