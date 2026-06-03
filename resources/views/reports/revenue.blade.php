@extends('layouts.app')

@section('page-title', 'Revenue Report')
@section('title', 'Revenue Report - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h6 class="mb-0"><i class="bi bi-cash-stack me-2 text-info"></i>Revenue Report</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('reports.revenue') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small">Select Year</label>
                    <select name="year" class="form-select" onchange="this.form.submit()">
                        @foreach($years as $y)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                        <option value="{{ date('Y') }}" {{ !$years->contains($year) && $year == date('Y') ? 'selected' : '' }}>{{ date('Y') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">&nbsp;</label>
                    <p class="mb-0 pt-1 text-muted">
                        <small>Annual Revenue: <strong>{{ number_format($totalYearlyRevenue, 0) }} RWF</strong></small>
                    </p>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">&nbsp;</label>
                    <a href="{{ route('reports.revenue.pdf', ['year' => $year]) }}" class="btn btn-danger d-block w-100">
                        <i class="bi bi-file-pdf me-1"></i>PDF
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Monthly Revenue ({{ $year }})</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Month</th>
                                    <th class="text-end">Payments</th>
                                    <th class="text-end">Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($monthlyRevenue as $revenue)
                                <tr>
                                    <td>{{ \Carbon\Carbon::createFromDate($revenue->year, $revenue->month, 1)->format('F') }}</td>
                                    <td class="text-end">{{ $revenue->payment_count }}</td>
                                    <td class="text-end fw-bold text-success">{{ number_format($revenue->total, 0) }} RWF</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-3 text-muted">No revenue data for {{ $year }}.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <td class="fw-bold">Total</td>
                                    <td class="text-end fw-bold">{{ $totalPayments }}</td>
                                    <td class="text-end fw-bold">{{ number_format($totalYearlyRevenue, 0) }} RWF</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0"><i class="bi bi-trophy me-2 text-warning"></i>Top Services ({{ $year }})</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Service</th>
                                    <th class="text-end">Quantity</th>
                                    <th class="text-end">Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($serviceRevenue as $index => $service)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $service->name }}</td>
                                    <td class="text-end">{{ $service->quantity }}</td>
                                    <td class="text-end fw-bold">{{ number_format($service->total, 0) }} RWF</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">No service data for {{ $year }}.</td>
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
