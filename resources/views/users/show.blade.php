@extends('layouts.app')

@section('page-title', 'User Details')
@section('title', 'User Details - Hospital Billing System')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0"><i class="bi bi-person-badge me-2 text-info"></i>User Details</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 p-4 rounded-circle d-inline-flex mb-3">
                            <span class="text-primary fw-bold fs-1">{{ substr($user->name, 0, 2) }}</span>
                        </div>
                        <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                        <p class="text-muted mb-0">@<span class="fw-medium">{{ $user->username }}</span></p>
                    </div>

                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">User ID</td>
                            <td class="fw-bold">{{ $user->id }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Full Name</td>
                            <td class="fw-bold">{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Username</td>
                            <td class="fw-bold">@<span>{{ $user->username }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Email Address</td>
                            <td class="fw-bold">{{ $user->email }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Email Verified</td>
                            <td>
                                @if($user->email_verified_at)
                                    <span class="badge bg-success">Verified {{ $user->email_verified_at->format('d M Y') }}</span>
                                @else
                                    <span class="badge bg-warning text-dark">Not Verified</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Registered</td>
                            <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Last Updated</td>
                            <td>{{ $user->updated_at->format('d M Y H:i') }}</td>
                        </tr>
                    </table>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Back to Users
                        </a>
                        <div>
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                                <i class="bi bi-pencil me-1"></i>Edit User
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
