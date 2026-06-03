@extends('layouts.app')

@section('page-title', 'Patient Details')
@section('title', 'Patient Details - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 p-4 rounded-circle d-inline-flex mb-3">
                        <i class="bi bi-person-fill text-primary fs-1"></i>
                    </div>
                    <h5 class="fw-bold">{{ $patient->name }}</h5>
                    <p class="text-muted mb-1">
                        <i class="bi bi-telephone me-1"></i>{{ $patient->phone ?? 'No phone' }}
                    </p>
                    <p class="text-muted mb-0">
                        <i class="bi bi-calendar me-1"></i>Registered: {{ $patient->created_at->format('d M Y') }}
                    </p>
                    <hr>
                    <div class="d-flex justify-content-around">
                        <div class="text-center">
                            <h5 class="fw-bold text-primary mb-0">{{ $patient->bills->count() }}</h5>
                            <small class="text-muted">Total Bills</small>
                        </div>
                        <div class="text-center">
                            <h5 class="fw-bold text-success mb-0">{{ number_format($patient->bills->sum('total_amount'), 0) }}</h5>
                            <small class="text-muted">Total Amount</small>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('patients.edit', $patient) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        <a href="{{ route('bills.create', ['patient_id' => $patient->id]) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-receipt me-1"></i>New Bill
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Billing History</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Date</th>
                                    <th class="text-end">Amount</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($patient->bills as $bill)
                                <tr>
                                    <td><span class="fw-medium">{{ $bill->invoice_number }}</span></td>
                                    <td>{{ $bill->date->format('d M Y') }}</td>
                                    <td class="text-end fw-bold">{{ number_format($bill->total_amount, 0) }} RWF</td>
                                    <td>
                                        @if($bill->payment_status == 'paid')
                                            <span class="badge bg-success">Paid</span>
                                        @elseif($bill->payment_status == 'partial')
                                            <span class="badge bg-warning text-dark">Partial</span>
                                        @else
                                            <span class="badge bg-danger">Unpaid</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('bills.show', $bill) }}" class="btn btn-sm btn-outline-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('bills.print', $bill) }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No bills found for this patient.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
