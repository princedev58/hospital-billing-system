@extends('layouts.app')

@section('page-title', 'Patient Billing History')
@section('title', 'Patient Billing History - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0"><i class="bi bi-person-lines-fill me-2 text-secondary"></i>Patient Billing History</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('reports.patient-history') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by patient name..." value="{{ $search ?? '' }}">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                    @if($search)
                        <a href="{{ route('reports.patient-history') }}" class="btn btn-outline-danger">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice #</th>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Services</th>
                            <th class="text-end">Total Amount</th>
                            <th class="text-end">Paid</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bills as $bill)
                        <tr>
                            <td><span class="fw-medium">{{ $bill->invoice_number }}</span></td>
                            <td>{{ $bill->patient->name }}</td>
                            <td>{{ $bill->date->format('d M Y') }}</td>
                            <td>
                                @foreach($bill->billDetails as $detail)
                                    <span class="badge bg-light text-dark me-1">{{ $detail->service->name }} (x{{ $detail->quantity }})</span>
                                @endforeach
                            </td>
                            <td class="text-end fw-bold">{{ number_format($bill->total_amount, 0) }} RWF</td>
                            <td class="text-end text-success fw-bold">{{ number_format($bill->paid_amount, 0) }} RWF</td>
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
                            <td colspan="8" class="text-center py-4">
                                <i class="bi bi-search text-muted fs-1 d-block mb-2"></i>
                                <p class="text-muted mb-0">
                                    @if($search)
                                        No billing records found for "{{ $search }}"
                                    @else
                                        Search for a patient to see their billing history.
                                    @endif
                                </p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $bills->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
