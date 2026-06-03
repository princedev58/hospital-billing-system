@extends('layouts.app')

@section('page-title', 'Bills')
@section('title', 'Bills - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-receipt me-2 text-warning"></i>All Bills</h5>
            <a href="{{ route('bills.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Create Bill
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('bills.index') }}" method="GET" class="row g-2 mb-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search by patient or invoice #..." value="{{ $search ?? '' }}">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                        @if($search || $status)
                            <a href="{{ route('bills.index') }}" class="btn btn-outline-danger">
                                <i class="bi bi-x-circle"></i>
                            </a>
                        @endif
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="paid" {{ ($status ?? '') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="unpaid" {{ ($status ?? '') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="partial" {{ ($status ?? '') == 'partial' ? 'selected' : '' }}>Partial</option>
                    </select>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice #</th>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th class="text-end">Total Amount</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bills as $bill)
                        <tr>
                            <td><span class="fw-medium">{{ $bill->invoice_number }}</span></td>
                            <td>
                                <a href="{{ route('patients.show', $bill->patient) }}" class="text-decoration-none">
                                    {{ $bill->patient->name }}
                                </a>
                            </td>
                            <td>{{ $bill->date->format('d M Y') }}</td>
                            <td>{{ $bill->bill_details_count }}</td>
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
                                <a href="{{ route('bills.show', $bill) }}" class="btn btn-sm btn-outline-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('bills.edit', $bill) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="{{ route('bills.pdf', $bill) }}" class="btn btn-sm btn-outline-danger" title="Download PDF">
                                    <i class="bi bi-file-pdf"></i>
                                </a>
                                <a href="{{ route('bills.print', $bill) }}" class="btn btn-sm btn-outline-secondary" title="Print" target="_blank">
                                    <i class="bi bi-printer"></i>
                                </a>
                                <form action="{{ route('bills.destroy', $bill) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this bill?')">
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
                                <i class="bi bi-receipt text-muted fs-1 d-block mb-2"></i>
                                <p class="text-muted mb-0">No bills found.</p>
                                @if($search || $status)
                                    <a href="{{ route('bills.index') }}" class="btn btn-sm btn-outline-secondary mt-2">Clear filters</a>
                                @else
                                    <a href="{{ route('bills.create') }}" class="btn btn-sm btn-primary mt-2">Create first bill</a>
                                @endif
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
