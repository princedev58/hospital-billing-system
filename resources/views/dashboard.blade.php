@extends('layouts.app')

@section('page-title', 'Dashboard')
@section('title', 'Dashboard - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-3">
                                <i class="bi bi-people-fill text-primary fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total Patients</h6>
                            <h3 class="mb-0 fw-bold">{{ $totalPatients }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 p-3 rounded-3">
                                <i class="bi bi-gear-fill text-success fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total Services</h6>
                            <h3 class="mb-0 fw-bold">{{ $totalServices }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 p-3 rounded-3">
                                <i class="bi bi-receipt text-warning fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total Bills</h6>
                            <h3 class="mb-0 fw-bold">{{ $totalBills }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 p-3 rounded-3">
                                <i class="bi bi-cash-coin text-info fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Revenue Collected</h6>
                            <h3 class="mb-0 fw-bold">{{ number_format($totalRevenue, 0) }} RWF</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-danger bg-opacity-10 p-3 rounded-3">
                                <i class="bi bi-exclamation-triangle-fill text-danger fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Outstanding Balance</h6>
                            <h3 class="mb-0 fw-bold text-danger">{{ number_format($outstandingBalance, 0) }} RWF</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-3"><i class="bi bi-pie-chart me-2"></i>Bills by Status</h6>
                    <div class="d-flex justify-content-around text-center">
                        <div>
                            <span class="badge bg-success fs-6 mb-1">{{ $billsByStatus['paid']->count ?? 0 }}</span>
                            <div class="small text-muted">Paid</div>
                        </div>
                        <div>
                            <span class="badge bg-warning fs-6 mb-1">{{ $billsByStatus['partial']->count ?? 0 }}</span>
                            <div class="small text-muted">Partial</div>
                        </div>
                        <div>
                            <span class="badge bg-danger fs-6 mb-1">{{ $billsByStatus['unpaid']->count ?? 0 }}</span>
                            <div class="small text-muted">Unpaid</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-12">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-3"><i class="bi bi-graph-up me-2"></i>Recent Monthly Revenue</h6>
                    @if($monthlyRevenue->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-muted small">Month</th>
                                        <th class="text-muted small text-end">Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($monthlyRevenue as $revenue)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::createFromDate($revenue->year, $revenue->month, 1)->format('M Y') }}</td>
                                        <td class="text-end fw-bold">{{ number_format($revenue->total, 0) }} RWF</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">No revenue data available.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bills -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Recent Bills</h6>
            <a href="{{ route('bills.index') }}" class="btn btn-sm btn-outline-primary">View All <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice #</th>
                            <th>Patient</th>
                            <th>Date</th>
                            <th class="text-end">Amount</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentBills as $bill)
                        <tr>
                            <td><span class="fw-medium">{{ $bill->invoice_number }}</span></td>
                            <td>{{ $bill->patient->name }}</td>
                            <td>{{ $bill->date->format('d M Y') }}</td>
                            <td class="text-end fw-bold">{{ number_format($bill->total_amount, 0) }}</td>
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
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No bills found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
