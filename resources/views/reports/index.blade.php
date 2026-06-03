@extends('layouts.app')

@section('page-title', 'Reports')
@section('title', 'Reports - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <h5 class="mb-3"><i class="bi bi-graph-up me-2 text-primary"></i>Reports Dashboard</h5>

    <div class="row g-4">
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-flex mb-3">
                        <i class="bi bi-calendar-day text-primary fs-2"></i>
                    </div>
                    <h5>Daily Report</h5>
                    <p class="text-muted small">View billing activity for a specific day including payments and outstanding amounts.</p>
                    <a href="{{ route('reports.daily') }}" class="btn btn-primary">
                        <i class="bi bi-eye me-1"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-flex mb-3">
                        <i class="bi bi-calendar-week text-success fs-2"></i>
                    </div>
                    <h5>Weekly Report</h5>
                    <p class="text-muted small">Weekly summary of bills, payments, and revenue with daily breakdown.</p>
                    <a href="{{ route('reports.weekly') }}" class="btn btn-success">
                        <i class="bi bi-eye me-1"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-flex mb-3">
                        <i class="bi bi-calendar-month text-warning fs-2"></i>
                    </div>
                    <h5>Monthly Report</h5>
                    <p class="text-muted small">Comprehensive monthly billing report with weekly breakdowns.</p>
                    <a href="{{ route('reports.monthly') }}" class="btn btn-warning">
                        <i class="bi bi-eye me-1"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle d-inline-flex mb-3">
                        <i class="bi bi-cash-stack text-info fs-2"></i>
                    </div>
                    <h5>Revenue Report</h5>
                    <p class="text-muted small">Annual revenue analysis with monthly breakdown and top services.</p>
                    <a href="{{ route('reports.revenue') }}" class="btn btn-info text-white">
                        <i class="bi bi-eye me-1"></i>View Report
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">
                    <div class="bg-secondary bg-opacity-10 p-3 rounded-circle d-inline-flex mb-3">
                        <i class="bi bi-person-lines-fill text-secondary fs-2"></i>
                    </div>
                    <h5>Patient Billing History</h5>
                    <p class="text-muted small">Search and view complete billing history for any patient.</p>
                    <a href="{{ route('reports.patient-history') }}" class="btn btn-secondary">
                        <i class="bi bi-eye me-1"></i>View Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
