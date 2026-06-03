@extends('layouts.app')

@section('page-title', 'Weekly Report')
@section('title', 'Weekly Report - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0"><i class="bi bi-calendar-week me-2 text-success"></i>Weekly Billing Report</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('reports.weekly') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small">Week Starting</label>
                    <input type="date" name="week_start" class="form-control" value="{{ $weekStart }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">&nbsp;</label>
                    <p class="mb-0 pt-1 text-muted">
                        <small>{{ \Carbon\Carbon::parse($weekStart)->format('d M Y') }} - {{ \Carbon\Carbon::parse($weekEnd)->format('d M Y') }}</small>
                    </p>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">&nbsp;</label>
                    <a href="{{ route('reports.weekly.pdf', ['week_start' => $weekStart]) }}" class="btn btn-danger d-block w-100">
                        <i class="bi bi-file-pdf me-1"></i>PDF
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-1">Total Bills</h6>
                    <h3 class="fw-bold text-primary mb-0">{{ $totalBills }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-1">Total Billed</h6>
                    <h3 class="fw-bold mb-0">{{ number_format($totalAmount, 0) }} RWF</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-1">Revenue Collected</h6>
                    <h3 class="fw-bold text-success mb-0">{{ number_format($totalRevenue, 0) }} RWF</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0"><i class="bi bi-bar-chart me-2 text-primary"></i>Daily Breakdown</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Day</th>
                                    <th class="text-end">Bills</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($dailyBreakdown as $day)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($day->day)->format('D, d M') }}</td>
                                    <td class="text-end">{{ $day->bill_count }}</td>
                                    <td class="text-end fw-bold">{{ number_format($day->total, 0) }} RWF</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">No data this week.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0"><i class="bi bi-receipt me-2 text-primary"></i>All Bills ({{ \Carbon\Carbon::parse($weekStart)->format('d M Y') }} - {{ \Carbon\Carbon::parse($weekEnd)->format('d M Y') }})</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Invoice</th>
                                    <th>Patient</th>
                                    <th>Date</th>
                                    <th class="text-end">Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bills as $bill)
                                <tr>
                                    <td>{{ $bill->invoice_number }}</td>
                                    <td>{{ $bill->patient->name }}</td>
                                    <td>{{ $bill->date->format('d M') }}</td>
                                    <td class="text-end">{{ number_format($bill->total_amount, 0) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $bill->payment_status == 'paid' ? 'success' : ($bill->payment_status == 'partial' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($bill->payment_status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3 text-muted">No bills this week.</td>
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
