@extends('layouts.app')

@section('page-title', 'Service Details')
@section('title', 'Service Details - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-success bg-opacity-10 p-4 rounded-circle d-inline-flex mb-3">
                        <i class="bi bi-gear-fill text-success fs-1"></i>
                    </div>
                    <h5 class="fw-bold">{{ $service->name }}</h5>
                    <h3 class="text-success fw-bold mb-0">{{ number_format($service->price, 0) }} RWF</h3>
                    <p class="text-muted mt-2 mb-0">Created: {{ $service->created_at->format('d M Y') }}</p>
                    <hr>
                    <div class="d-flex justify-content-around">
                        <div class="text-center">
                            <h5 class="fw-bold text-primary mb-0">{{ $service->billDetails->count() }}</h5>
                            <small class="text-muted">Times Used</small>
                        </div>
                        <div class="text-center">
                            <h5 class="fw-bold text-success mb-0">{{ number_format($service->billDetails->sum('total'), 0) }}</h5>
                            <small class="text-muted">Total Revenue</small>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('services.edit', $service) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0"><i class="bi bi-clock-history me-2 text-success"></i>Service Usage History</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Patient</th>
                                    <th>Date</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Unit Price</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($service->billDetails as $detail)
                                <tr>
                                    <td>
                                        <a href="{{ route('bills.show', $detail->bill) }}" class="text-decoration-none">
                                            {{ $detail->bill->invoice_number }}
                                        </a>
                                    </td>
                                    <td>{{ $detail->bill->patient->name }}</td>
                                    <td>{{ $detail->bill->date->format('d M Y') }}</td>
                                    <td class="text-end">{{ $detail->quantity }}</td>
                                    <td class="text-end">{{ number_format($detail->price, 0) }}</td>
                                    <td class="text-end fw-bold">{{ number_format($detail->total, 0) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">This service has not been used yet.</td>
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
