@extends('layouts.app')

@section('page-title', 'Services')
@section('title', 'Services - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-gear-fill me-2 text-success"></i>Medical Services</h5>
            <a href="{{ route('services.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Add Service
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('services.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by service name..." value="{{ $search ?? '' }}">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                    @if($search)
                        <a href="{{ route('services.index') }}" class="btn btn-outline-danger">
                            <i class="bi bi-x-circle"></i>
                        </a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Service Name</th>
                            <th class="text-end">Price (RWF)</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $service)
                        <tr>
                            <td>{{ $service->id }}</td>
                            <td class="fw-medium">{{ $service->name }}</td>
                            <td class="text-end fw-bold">{{ number_format($service->price, 0) }}</td>
                            <td>{{ $service->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('services.show', $service) }}" class="btn btn-sm btn-outline-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this service?')">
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
                            <td colspan="5" class="text-center py-4">
                                <i class="bi bi-gear text-muted fs-1 d-block mb-2"></i>
                                <p class="text-muted mb-0">No services found.</p>
                                @if($search)
                                    <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-secondary mt-2">Clear search</a>
                                @else
                                    <a href="{{ route('services.create') }}" class="btn btn-sm btn-primary mt-2">Add first service</a>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $services->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
