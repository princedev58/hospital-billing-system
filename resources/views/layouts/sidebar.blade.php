<nav class="sidebar d-flex flex-column bg-dark text-white" style="width: 250px; min-height: 100vh;">
    <div class="p-3 border-bottom border-secondary">
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-white">
            <h5 class="mb-0">
                <i class="bi bi-hospital me-2"></i>
                <span class="d-none d-md-inline">Hospital Billing</span>
            </h5>
            <small class="text-secondary d-none d-md-block ms-4">Nyarugenge District, Rwanda</small>
        </a>
    </div>

    <div class="flex-grow-1 py-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active bg-primary' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    <span class="d-none d-md-inline">Dashboard</span>
                </a>
            </li>

            <li class="nav-item mt-2">
                <small class="text-secondary px-3 text-uppercase d-none d-md-block">Management</small>
            </li>
            <li class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link text-white {{ request()->routeIs('users.*') ? 'active bg-primary' : '' }}">
                    <i class="bi bi-people me-2"></i>
                    <span class="d-none d-md-inline">Users</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('patients.index') }}" class="nav-link text-white {{ request()->routeIs('patients.*') ? 'active bg-primary' : '' }}">
                    <i class="bi bi-person-badge me-2"></i>
                    <span class="d-none d-md-inline">Patients</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('services.index') }}" class="nav-link text-white {{ request()->routeIs('services.*') ? 'active bg-primary' : '' }}">
                    <i class="bi bi-gear me-2"></i>
                    <span class="d-none d-md-inline">Services</span>
                </a>
            </li>

            <li class="nav-item mt-2">
                <small class="text-secondary px-3 text-uppercase d-none d-md-block">Billing</small>
            </li>
            <li class="nav-item">
                <a href="{{ route('bills.index') }}" class="nav-link text-white {{ request()->routeIs('bills.*') ? 'active bg-primary' : '' }}">
                    <i class="bi bi-receipt me-2"></i>
                    <span class="d-none d-md-inline">Bills</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('payments.index') }}" class="nav-link text-white {{ request()->routeIs('payments.*') ? 'active bg-primary' : '' }}">
                    <i class="bi bi-credit-card me-2"></i>
                    <span class="d-none d-md-inline">Payments</span>
                </a>
            </li>

            <li class="nav-item mt-2">
                <small class="text-secondary px-3 text-uppercase d-none d-md-block">Reports</small>
            </li>
            <li class="nav-item">
                <a href="{{ route('reports.index') }}" class="nav-link text-white {{ request()->routeIs('reports.*') ? 'active bg-primary' : '' }}">
                    <i class="bi bi-graph-up me-2"></i>
                    <span class="d-none d-md-inline">Reports</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="border-top border-secondary p-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                <i class="bi bi-box-arrow-right me-2"></i>
                <span class="d-none d-md-inline">Logout</span>
            </button>
        </form>
    </div>
</nav>
