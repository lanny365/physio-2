<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Physio Fit - Physiotherapy Management System'); ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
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
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo e(route('dashboard')); ?>">
                <i class="fas fa-heartbeat"></i> Physio Fit
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            <i class="fas fa-user"></i> <?php echo e(auth()->user()->name); ?>

                            <span class="badge bg-success"><?php echo e(auth()->user()->role->name); ?></span>
                            <span class="badge bg-light text-dark">
                                <?php echo e(auth()->user()->branch->branch_name ?? 'Central Office'); ?>

                            </span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('logout')); ?>" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
        <?php echo csrf_field(); ?>
    </form>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block bg-light sidebar">
                <div class="sidebar-sticky pt-3">
                    <ul class="nav flex-column">
                        <!-- Common Menu -->
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>

                        <!-- Super Admin & Admin Menu -->
                        <?php if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole(\App\Models\Role::ADMIN)): ?>
                            <li class="nav-item mt-3">
                                <a class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>" href="<?php echo e(route('users.index')); ?>">
                                    <i class="fas fa-users"></i> User Management
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('wards.*') ? 'active' : ''); ?>" href="<?php echo e(route('wards.index')); ?>">
                                    <i class="fas fa-hospital"></i> Ward Management
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole(\App\Models\Role::ADMIN)): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('superadmin.setup.*') ? 'active' : ''); ?>" href="<?php echo e(route('superadmin.setup.index')); ?>">
                                    <i class="fas fa-sliders-h"></i> System Setup
                                </a>
                            </li>
                        <?php endif; ?>

                        <!-- Care Staff Menu -->
                        <?php if(auth()->user()->isCareStaff() || auth()->user()->isSuperUser()): ?>
                            <li class="nav-item mt-3">
                                <a class="nav-link <?php echo e(request()->routeIs('care.patients.*') ? 'active' : ''); ?>" href="<?php echo e(route('care.patients.index')); ?>">
                                    <i class="fas fa-patients"></i> Manage Patients
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('admissions.*') ? 'active' : ''); ?>" href="<?php echo e(route('admissions.index')); ?>">
                                    <i class="fas fa-bed"></i> Admissions
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('care.reports.patient-report') ? 'active' : ''); ?>" href="<?php echo e(route('care.reports.patient-report')); ?>">
                                    <i class="fas fa-notes-medical"></i> Patient Report
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if(auth()->user()->isPhysiotherapist() || auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()): ?>
                            <li class="nav-item mt-3">
                                <a class="nav-link <?php echo e(request()->routeIs('physiotherapy.assessments.*') ? 'active' : ''); ?>" href="<?php echo e(route('physiotherapy.assessments.index')); ?>">
                                    <i class="fas fa-stethoscope"></i> Physio Assessments
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('physiotherapy.assessments.medical-history') ? 'active' : ''); ?>" href="<?php echo e(route('physiotherapy.assessments.medical-history')); ?>">
                                    <i class="fas fa-file-medical"></i> Patient Medical History
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('physiotherapy.assessments.billing') ? 'active' : ''); ?>" href="<?php echo e(route('physiotherapy.assessments.billing')); ?>">
                                    <i class="fas fa-money-check-alt"></i> Physio Billing
                                </a>
                            </li>
                        <?php endif; ?>

                        <!-- Cashier Menu -->
                        <?php if(auth()->user()->isCashier() || auth()->user()->isSuperUser()): ?>
                            <li class="nav-item mt-3">
                                <a class="nav-link <?php echo e(request()->routeIs('cashier.make-payment*') ? 'active' : ''); ?>" href="<?php echo e(route('cashier.make-payment')); ?>">
                                    <i class="fas fa-coins"></i> Make Payment
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('cashier.patient-wallets') ? 'active' : ''); ?>" href="<?php echo e(route('cashier.patient-wallets')); ?>">
                                    <i class="fas fa-wallet"></i> Patient Wallets
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('cashier.reports.payments') ? 'active' : ''); ?>" href="<?php echo e(route('cashier.reports.payments')); ?>">
                                    <i class="fas fa-file-alt"></i> Payment Report
                                </a>
                            </li>
                        <?php endif; ?>

                        <!-- Account Menu -->
                        <?php if(auth()->user()->isAccountStaff() || auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()): ?>
                            <li class="nav-item mt-3">
                                <a class="nav-link <?php echo e(request()->routeIs('account.journal.create') ? 'active' : ''); ?>" href="<?php echo e(route('account.journal.create')); ?>">
                                    <i class="fas fa-book"></i> Post Journal
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('account.expenses.create') ? 'active' : ''); ?>" href="<?php echo e(route('account.expenses.create')); ?>">
                                    <i class="fas fa-receipt"></i> Post Expense
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('account.journal.index') ? 'active' : ''); ?>" href="<?php echo e(route('account.journal.index')); ?>">
                                    <i class="fas fa-list"></i> Journal Entries
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('account.expenses.index') ? 'active' : ''); ?>" href="<?php echo e(route('account.expenses.index')); ?>">
                                    <i class="fas fa-list"></i> Expenses
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('account.budgets.*') ? 'active' : ''); ?>" href="<?php echo e(route('account.budgets.index')); ?>">
                                    <i class="fas fa-wallet"></i> Budgets
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('account.gl-setup.*') ? 'active' : ''); ?>" href="<?php echo e(route('account.gl-setup.index')); ?>">
                                    <i class="fas fa-sitemap"></i> GL Setup
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('account.reports.patient-wallets') ? 'active' : ''); ?>" href="<?php echo e(route('account.reports.patient-wallets')); ?>">
                                    <i class="fas fa-wallet"></i> Patient Wallets
                                </a>
                            </li>
                            <li class="nav-item dropdown dropdown-sidebar">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                    <i class="fas fa-chart-line"></i> Financial Reports
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.patient-ledger')); ?>">Patient Ledger</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.chart-of-accounts')); ?>">Chart of Account</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.balance-sheet')); ?>">Balance Sheet</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.trial-balance')); ?>">Trial Balance</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.profit-loss')); ?>">Profit & Loss</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.cash-flow')); ?>">Cash Flow</a></li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <!-- Reports Menu -->
                        <?php if(auth()->user()->isCareStaff() || auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()): ?>
                            <li class="nav-item mt-3 dropdown dropdown-sidebar">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                    <i class="fas fa-chart-bar"></i> Reports
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(route('reports.admissions')); ?>">Admissions Report</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('reports.demographics')); ?>">Patient Demographics</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('reports.ward-occupancy')); ?>">Ward Occupancy</a></li>
                                    <?php if(auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()): ?>
                                        <li><a class="dropdown-item" href="<?php echo e(route('reports.revenue')); ?>">Revenue Report</a></li>
                                    <?php endif; ?>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <!-- Audit Trail (Super Admin & Admin) -->
                        <?php if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole(\App\Models\Role::ADMIN)): ?>
                            <li class="nav-item mt-3">
                                <a class="nav-link <?php echo e(request()->routeIs('audit-trails.*') ? 'active' : ''); ?>" href="<?php echo e(route('audit-trails.index')); ?>">
                                    <i class="fas fa-history"></i> Audit Trail
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-10 ms-sm-auto px-md-4 main-content">
                <!-- Alerts -->
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                        <strong><i class="fas fa-exclamation-circle"></i> Errors:</strong>
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('warning')): ?>
                    <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo e(session('warning')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('info')): ?>
                    <div class="alert alert-info alert-dismissible fade show mt-3" role="alert">
                        <i class="fas fa-info-circle"></i> <?php echo e(session('info')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Page Header -->
                <?php if(isset($pageTitle)): ?>
                    <div class="page-header mt-4 mb-4">
                        <h1><i class="<?php echo e($pageIcon ?? 'fas fa-chart-pie'); ?>"></i> <?php echo e($pageTitle); ?></h1>
                        <?php if(isset($pageSubtitle)): ?>
                            <p class="text-muted"><?php echo e($pageSubtitle); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Content -->
                <?php echo $__env->yieldContent('content'); ?>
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
    <script src="<?php echo e(asset('js/script.js')); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\physio-fit2\resources\views\layouts\app.blade.php ENDPATH**/ ?>