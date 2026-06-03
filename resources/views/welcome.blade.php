<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hospital Billing System - Nyarugenge District, Rwanda</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        .hero-section {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 50%, #084298 100%);
            min-height: 100vh;
        }
        .feature-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 12px;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .stats-number {
            font-size: 2.5rem;
            font-weight: 700;
        }
        .navbar-dark .navbar-nav .nav-link {
            color: rgba(255,255,255,0.85);
        }
        .navbar-dark .navbar-nav .nav-link:hover {
            color: #fff;
        }
        .btn-light-custom {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: #fff;
            backdrop-filter: blur(4px);
        }
        .btn-light-custom:hover {
            background: rgba(255,255,255,0.25);
            color: #fff;
        }
        .section-title {
            position: relative;
            display: inline-block;
            margin-bottom: 1.5rem;
        }
        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: #0d6efd;
            border-radius: 2px;
        }
        footer a {
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }
        .hospital-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: rgba(13,110,253,0.95); backdrop-filter: blur(8px);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="bi bi-hospital me-2"></i>Hospital Billing System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#stats">Statistics</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <div class="d-flex gap-2">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-light">
                                <i class="bi bi-speedometer2 me-1"></i>Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-light">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-light">
                                    <i class="bi bi-person-plus me-1"></i>Register
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section d-flex align-items-center" style="padding-top: 76px;">
        <div class="container py-5">
            <div class="row align-items-center min-vh-75">
                <div class="col-lg-7 text-white mb-5 mb-lg-0">
                    <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill">
                        <i class="bi bi-geo-alt me-1"></i>Nyarugenge District, Rwanda
                    </span>
                    <h1 class="display-4 fw-bold mb-3">
                        Hospital Billing<br>Management System
                    </h1>
                    <p class="lead mb-4 opacity-90">
                        Streamline your hospital's billing operations with our comprehensive, 
                        modern management solution. Manage patients, services, payments, and 
                        generate detailed reports all in one place.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4">
                                <i class="bi bi-rocket-takeoff me-2"></i>Get Started
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-light-custom btn-lg px-4">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg px-4">
                                <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
                            </a>
                        @endguest
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <div class="bg-white bg-opacity-10 p-5 rounded-4 backdrop-blur">
                        <i class="bi bi-hospital text-white" style="font-size: 6rem;"></i>
                        <h3 class="text-white mt-3">Nyarugenge Hospital</h3>
                        <p class="text-white-50 mb-0">Quality Healthcare Management</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="section-title fw-bold">Key Features</h2>
                <p class="text-muted">Everything you need to manage hospital billing efficiently</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100 shadow-sm p-4">
                        <div class="card-body text-center">
                            <div class="hospital-icon bg-primary bg-opacity-10 text-primary mx-auto mb-3">
                                <i class="bi bi-people-fill fs-3"></i>
                            </div>
                            <h5 class="fw-bold">Patient Management</h5>
                            <p class="text-muted mb-0">Register, search, and manage patient records with complete billing history tracking.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 shadow-sm p-4">
                        <div class="card-body text-center">
                            <div class="hospital-icon bg-success bg-opacity-10 text-success mx-auto mb-3">
                                <i class="bi bi-gear-fill fs-3"></i>
                            </div>
                            <h5 class="fw-bold">Service Catalog</h5>
                            <p class="text-muted mb-0">Maintain a comprehensive catalog of medical services with pricing.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 shadow-sm p-4">
                        <div class="card-body text-center">
                            <div class="hospital-icon bg-warning bg-opacity-10 text-warning mx-auto mb-3">
                                <i class="bi bi-receipt fs-3"></i>
                            </div>
                            <h5 class="fw-bold">Billing & Invoicing</h5>
                            <p class="text-muted mb-0">Create bills with multiple services, auto-calculate totals, and print professional invoices.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 shadow-sm p-4">
                        <div class="card-body text-center">
                            <div class="hospital-icon bg-info bg-opacity-10 text-info mx-auto mb-3">
                                <i class="bi bi-credit-card fs-3"></i>
                            </div>
                            <h5 class="fw-bold">Payment Tracking</h5>
                            <p class="text-muted mb-0">Record payments, track outstanding balances, and manage payment statuses.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 shadow-sm p-4">
                        <div class="card-body text-center">
                            <div class="hospital-icon bg-danger bg-opacity-10 text-danger mx-auto mb-3">
                                <i class="bi bi-graph-up fs-3"></i>
                            </div>
                            <h5 class="fw-bold">Reports & Analytics</h5>
                            <p class="text-muted mb-0">Generate daily, weekly, monthly, and annual revenue reports with ease.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 shadow-sm p-4">
                        <div class="card-body text-center">
                            <div class="hospital-icon bg-secondary bg-opacity-10 text-secondary mx-auto mb-3">
                                <i class="bi bi-shield-check fs-3"></i>
                            </div>
                            <h5 class="fw-bold">Secure & Reliable</h5>
                            <p class="text-muted mb-0">Powered by Laravel with authentication, validation, and session management.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="py-5 bg-primary text-white">
        <div class="container py-4">
            <div class="row g-4 text-center">
                <div class="col-md-3 col-6">
                    <div class="stats-number" id="patientCount">0</div>
                    <p class="mb-0 opacity-75">Total Patients</p>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-number" id="serviceCount">0</div>
                    <p class="mb-0 opacity-75">Medical Services</p>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-number" id="billCount">0</div>
                    <p class="mb-0 opacity-75">Bills Processed</p>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-number" id="revenueCount">0</div>
                    <p class="mb-0 opacity-75">Revenue Collected</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center">
                    <h2 class="section-title fw-bold">Contact Us</h2>
                    <p class="text-muted mb-4">Hospital Billing System - Nyarugenge District, Rwanda</p>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="card border-0 bg-light p-3">
                                <i class="bi bi-geo-alt fs-3 text-primary mb-2"></i>
                                <h6 class="fw-bold">Address</h6>
                                <p class="text-muted mb-0 small">Nyarugenge District<br>Kigali, Rwanda</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card border-0 bg-light p-3">
                                <i class="bi bi-envelope fs-3 text-primary mb-2"></i>
                                <h6 class="fw-bold">Email</h6>
                                <p class="text-muted mb-0 small">info@hospital.rw<br>support@hospital.rw</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0 small">
                        <i class="bi bi-hospital me-1"></i>
                        &copy; {{ date('Y') }} Hospital Billing System. Nyarugenge District, Rwanda.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-white-50 me-3"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-white-50 me-3"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white-50"><i class="bi bi-envelope"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animate stats counting
        function animateCounter(element, target, suffix = '') {
            let current = 0;
            const increment = Math.ceil(target / 50);
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = current.toLocaleString() + suffix;
            }, 30);
        }

        // Fetch real stats if available
        fetch('/api/stats')
            .then(r => r.json())
            .then(data => {
                animateCounter(document.getElementById('patientCount'), data.patients || 0);
                animateCounter(document.getElementById('serviceCount'), data.services || 0);
                animateCounter(document.getElementById('billCount'), data.bills || 0);
                animateCounter(document.getElementById('revenueCount'), data.revenue || 0, ' RWF');
            })
            .catch(() => {
                // Fallback static values
                animateCounter(document.getElementById('patientCount'), 12);
                animateCounter(document.getElementById('serviceCount'), 25);
                animateCounter(document.getElementById('billCount'), 8);
                animateCounter(document.getElementById('revenueCount'), 0, ' RWF');
            });
    </script>
</body>
</html>
