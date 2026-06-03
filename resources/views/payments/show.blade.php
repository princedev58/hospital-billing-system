@extends('layouts.app')

@section('page-title', 'Payment Details')
@section('title', 'Payment Details - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0"><i class="bi bi-info-circle me-2 text-success"></i>Payment Details</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-flex mb-3">
                            <i class="bi bi-check-circle-fill text-success fs-1"></i>
                        </div>
                        <h4 class="fw-bold text-success">{{ number_format($payment->amount, 0) }} RWF</h4>
                        <p class="text-muted mb-0">{{ $payment->reference_number }}</p>
                    </div>

                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">Patient</td>
                            <td class="fw-bold">{{ $payment->bill->patient->name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Invoice</td>
                            <td>
                                <a href="{{ route('bills.show', $payment->bill) }}" class="text-decoration-none">
                                    {{ $payment->bill->invoice_number }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Payment Date</td>
                            <td class="fw-bold">{{ $payment->payment_date->format('F d, Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Payment Method</td>
                            <td>
                                <span class="badge bg-info text-dark">{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Reference Number</td>
                            <td class="fw-bold">{{ $payment->reference_number }}</td>
                        </tr>
                        @if($payment->notes)
                        <tr>
                            <td class="text-muted">Notes</td>
                            <td>{{ $payment->notes }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-muted">Recorded At</td>
                            <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Back
                        </a>
                        <form action="{{ route('payments.destroy', $payment) }}" method="POST" onsubmit="return confirm('Delete this payment record?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-trash me-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
