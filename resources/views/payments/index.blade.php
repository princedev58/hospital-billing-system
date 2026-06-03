@extends('layouts.app')

@section('page-title', 'Payments')
@section('title', 'Payments - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-credit-card me-2 text-success"></i>Payment Records</h5>
            <a href="{{ route('payments.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle me-1"></i>Record Payment
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('payments.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by patient name or reference..." value="{{ $search ?? '' }}">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                    @if($search)
                        <a href="{{ route('payments.index') }}" class="btn btn-outline-danger">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Reference #</th>
                            <th>Patient</th>
                            <th>Invoice #</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr>
                            <td><span class="fw-medium">{{ $payment->reference_number }}</span></td>
                            <td>{{ $payment->bill->patient->name }}</td>
                            <td>
                                <a href="{{ route('bills.show', $payment->bill) }}" class="text-decoration-none">
                                    {{ $payment->bill->invoice_number }}
                                </a>
                            </td>
                            <td>{{ $payment->payment_date->format('d M Y') }}</td>
                            <td>
                                <span class="badge bg-info text-dark">{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</span>
                            </td>
                            <td class="text-end fw-bold text-success">{{ number_format($payment->amount, 0) }} RWF</td>
                            <td class="text-end">
                                <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <form action="{{ route('payments.destroy', $payment) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this payment record?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="bi bi-credit-card text-muted fs-1 d-block mb-2"></i>
                                <p class="text-muted mb-0">No payments found.</p>
                                @if($search)
                                    <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary mt-2">Clear search</a>
                                @else
                                    <a href="{{ route('payments.create') }}" class="btn btn-sm btn-success mt-2">Record first payment</a>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
