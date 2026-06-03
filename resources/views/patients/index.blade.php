@extends('layouts.app')

@section('page-title', 'Patients')
@section('title', 'Patients - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-people-fill me-2 text-primary"></i>All Patients</h5>
            <a href="{{ route('patients.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Add Patient
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('patients.index') }}" method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by name or phone..." value="{{ $search ?? '' }}">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                    @if($search)
                        <a href="{{ route('patients.index') }}" class="btn btn-outline-danger">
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
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Total Bills</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($patients as $patient)
                        <tr>
                            <td>{{ $patient->id }}</td>
                            <td class="fw-medium">{{ $patient->name }}</td>
                            <td>{{ $patient->phone ?? 'N/A' }}</td>
                            <td>{{ $patient->bills_count }}</td>
                            <td>{{ $patient->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('patients.show', $patient) }}" class="btn btn-sm btn-outline-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this patient? This will also delete all associated bills.')">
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
                            <td colspan="6" class="text-center py-4">
                                <i class="bi bi-people text-muted fs-1 d-block mb-2"></i>
                                <p class="text-muted mb-0">No patients found.</p>
                                @if($search)
                                    <a href="{{ route('patients.index') }}" class="btn btn-sm btn-outline-secondary mt-2">Clear search</a>
                                @else
                                    <a href="{{ route('patients.create') }}" class="btn btn-sm btn-primary mt-2">Add first patient</a>
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $patients->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
