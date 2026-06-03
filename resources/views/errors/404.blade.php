<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>404 - Not Found | {{ config('app.name', 'Hospital Billing System') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .error-card { border: none; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); }
        .error-icon { font-size: 5rem; color: #ffc107; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card error-card p-5 text-center">
                    <div class="card-body">
                        <i class="bi bi-search error-icon"></i>
                        <h1 class="display-1 fw-bold text-warning mt-3">404</h1>
                        <h3 class="fw-semibold text-dark mb-3">Page Not Found</h3>
                        <p class="text-muted mb-4">The page you are looking for does not exist or has been moved. Please check the URL or navigate back to the dashboard.</p>
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg px-5">
                            <i class="bi bi-house-door me-2"></i>Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
