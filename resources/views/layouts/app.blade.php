<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Physio Fit - Physiotherapy Management System')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .sidebar .nav-item.dropdown-sidebar {
            position: relative;
        }

        .sidebar .dropdown-sidebar .dropdown-menu {
            position: static;
            transform: none !important;
            float: none;
            width: calc(100% - 1.5rem);
            margin: 0.35rem 0 0.5rem 1.5rem;
            border: 0;
            border-radius: 0.75rem;
            box-shadow: none;
            background-color: #eef4ff;
        }

        .sidebar .dropdown-sidebar .dropdown-item {
            border-radius: 0.5rem;
            padding: 0.45rem 0.9rem;
            color: #2c3e50;
        }

        .sidebar .dropdown-sidebar .dropdown-item:hover,
        .sidebar .dropdown-sidebar .dropdown-item:focus {
            background-color: #dbe8ff;
            color: #0d6efd;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-heartbeat"></i> Physio Fit
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            <i class="fas fa-user"></i> {{ auth()->user()->name }}
                            <span class="badge bg-success">{{ auth()->user()->role->name }}</span>
                            <span class="badge bg-light text-dark">
                                {{ auth()->user()->branch->branch_name ?? 'Central Office' }}
                            </span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block bg-light sidebar">
                <div class="sidebar-sticky pt-3">
                    <ul class="nav flex-column">
                        <!-- Common Menu -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>

                        <!-- Super Admin & Admin Menu -->
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole(\App\Models\Role::ADMIN))
                            <li class="nav-item mt-3">
                                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                    <i class="fas fa-users"></i> User Management
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('wards.*') ? 'active' : '' }}" href="{{ route('wards.index') }}">
                                    <i class="fas fa-hospital"></i> Ward Management
                                </a>
                            </li>
                        @endif
                        
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole(\App\Models\Role::ADMIN))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('superadmin.setup.*') ? 'active' : '' }}" href="{{ route('superadmin.setup.index') }}">
                                    <i class="fas fa-sliders-h"></i> System Setup
                                </a>
                            </li>
                        @endif

                        <!-- Care Staff Menu -->
                        @if(auth()->user()->isCareStaff() || auth()->user()->isSuperUser())
                            <li class="nav-item mt-3">
                                <a class="nav-link {{ request()->routeIs('care.patients.*') ? 'active' : '' }}" href="{{ route('care.patients.index') }}">
                                    <i class="fas fa-patients"></i> Manage Patients
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admissions.*') ? 'active' : '' }}" href="{{ route('admissions.index') }}">
                                    <i class="fas fa-bed"></i> Admissions
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('care.reports.patient-report') ? 'active' : '' }}" href="{{ route('care.reports.patient-report') }}">
                                    <i class="fas fa-notes-medical"></i> Patient Report
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->isPhysiotherapist() || auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                            <li class="nav-item mt-3">
                                <a class="nav-link {{ request()->routeIs('physiotherapy.assessments.*') ? 'active' : '' }}" href="{{ route('physiotherapy.assessments.index') }}">
                                    <i class="fas fa-stethoscope"></i> Physio Assessments
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('physiotherapy.assessments.medical-history') ? 'active' : '' }}" href="{{ route('physiotherapy.assessments.medical-history') }}">
                                    <i class="fas fa-file-medical"></i> Patient Medical History
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('physiotherapy.assessments.billing') ? 'active' : '' }}" href="{{ route('physiotherapy.assessments.billing') }}">
                                    <i class="fas fa-money-check-alt"></i> Physio Billing
                                </a>
                            </li>
                        @endif

                        <!-- Cashier Menu -->
                        @if(auth()->user()->isCashier() || auth()->user()->isSuperUser())
                            <li class="nav-item mt-3">
                                <a class="nav-link {{ request()->routeIs('cashier.make-payment*') ? 'active' : '' }}" href="{{ route('cashier.make-payment') }}">
                                    <i class="fas fa-coins"></i> Make Payment
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('cashier.patient-wallets') ? 'active' : '' }}" href="{{ route('cashier.patient-wallets') }}">
                                    <i class="fas fa-wallet"></i> Patient Wallets
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('cashier.reports.payments') ? 'active' : '' }}" href="{{ route('cashier.reports.payments') }}">
                                    <i class="fas fa-file-alt"></i> Payment Report
                                </a>
                            </li>
                        @endif

                        <!-- Account Menu -->
                        @if(auth()->user()->isAccountStaff() || auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                            <li class="nav-item mt-3">
                                <a class="nav-link {{ request()->routeIs('account.journal.create') ? 'active' : '' }}" href="{{ route('account.journal.create') }}">
                                    <i class="fas fa-book"></i> Post Journal
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('account.expenses.create') ? 'active' : '' }}" href="{{ route('account.expenses.create') }}">
                                    <i class="fas fa-receipt"></i> Post Expense
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('account.journal.index') ? 'active' : '' }}" href="{{ route('account.journal.index') }}">
                                    <i class="fas fa-list"></i> Journal Entries
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('account.expenses.index') ? 'active' : '' }}" href="{{ route('account.expenses.index') }}">
                                    <i class="fas fa-list"></i> Expenses
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('account.budgets.*') ? 'active' : '' }}" href="{{ route('account.budgets.index') }}">
                                    <i class="fas fa-wallet"></i> Budgets
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('account.gl-setup.*') ? 'active' : '' }}" href="{{ route('account.gl-setup.index') }}">
                                    <i class="fas fa-sitemap"></i> GL Setup
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('account.reports.patient-wallets') ? 'active' : '' }}" href="{{ route('account.reports.patient-wallets') }}">
                                    <i class="fas fa-wallet"></i> Patient Wallets
                                </a>
                            </li>
                            <li class="nav-item dropdown dropdown-sidebar">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                    <i class="fas fa-chart-line"></i> Financial Reports
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('account.reports.patient-ledger') }}">Patient Ledger</a></li>
                                    <li><a class="dropdown-item" href="{{ route('account.reports.chart-of-accounts') }}">Chart of Account</a></li>
                                    <li><a class="dropdown-item" href="{{ route('account.reports.balance-sheet') }}">Balance Sheet</a></li>
                                    <li><a class="dropdown-item" href="{{ route('account.reports.trial-balance') }}">Trial Balance</a></li>
                                    <li><a class="dropdown-item" href="{{ route('account.reports.profit-loss') }}">Profit & Loss</a></li>
                                    <li><a class="dropdown-item" href="{{ route('account.reports.cash-flow') }}">Cash Flow</a></li>
                                </ul>
                            </li>
                        @endif

                        <!-- Reports Menu -->
                        @if(auth()->user()->isCareStaff() || auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                            <li class="nav-item mt-3 dropdown dropdown-sidebar">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                    <i class="fas fa-chart-bar"></i> Reports
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('reports.admissions') }}">Admissions Report</a></li>
                                    <li><a class="dropdown-item" href="{{ route('reports.demographics') }}">Patient Demographics</a></li>
                                    <li><a class="dropdown-item" href="{{ route('reports.ward-occupancy') }}">Ward Occupancy</a></li>
                                    @if(auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                                        <li><a class="dropdown-item" href="{{ route('reports.revenue') }}">Revenue Report</a></li>
                                    @endif
                                </ul>
                            </li>
                        @endif

                        <!-- Audit Trail (Super Admin & Admin) -->
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole(\App\Models\Role::ADMIN))
                            <li class="nav-item mt-3">
                                <a class="nav-link {{ request()->routeIs('audit-trails.*') ? 'active' : '' }}" href="{{ route('audit-trails.index') }}">
                                    <i class="fas fa-history"></i> Audit Trail
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-md-4 main-content">
                <!-- Alerts -->
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <strong><i class="fas fa-exclamation-circle"></i> Errors:</strong>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-info-circle"></i> {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Page Header -->
                @if(isset($pageTitle))
                    <div class="page-header mt-4 mb-4">
                        <h1><i class="{{ $pageIcon ?? 'fas fa-chart-pie' }}"></i> {{ $pageTitle }}</h1>
                        @if(isset($pageSubtitle))
                            <p class="text-muted">{{ $pageSubtitle }}</p>
                        @endif
                    </div>
                @endif

                <!-- Content -->
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer bg-light text-center py-3 mt-5">
        <div class="container">
            <p class="text-muted mb-0">
                &copy; 2026 Physio Fit - Physiotherapy Organization Management System. All rights reserved.
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Custom JS -->
    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>
</html>
