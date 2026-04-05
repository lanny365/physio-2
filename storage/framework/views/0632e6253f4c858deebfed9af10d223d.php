<?php $__env->startSection('title', 'Dashboard - Physio Fit'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
    <p class="text-muted">Welcome back, <?php echo e(auth()->user()->name); ?>!</p>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <?php if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole(\App\Models\Role::ADMIN)): ?>
        <div class="col-lg-3 col-md-6 mb-3">
            <a href="<?php echo e(route('users.index')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-primary h-100">
                    <div class="card-body">
                        <div class="text-primary float-right text-lg">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="text-primary font-weight-bold text-uppercase mb-1">
                            Active Users
                        </div>
                        <div class="h3 mb-0">
                            <?php echo e(\App\Models\User::where('is_active', true)->count() ?? 0); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <a href="<?php echo e(route('wards.index')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-success h-100">
                    <div class="card-body">
                        <div class="text-success float-right text-lg">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <div class="text-success font-weight-bold text-uppercase mb-1">
                            Total Wards
                        </div>
                        <div class="h3 mb-0">
                            <?php echo e(\App\Models\Ward::count() ?? 0); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <a href="<?php echo e(route('care.patients.index')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-info h-100">
                    <div class="card-body">
                        <div class="text-info float-right text-lg">
                            <i class="fas fa-patients"></i>
                        </div>
                        <div class="text-info font-weight-bold text-uppercase mb-1">
                            Total Patients
                        </div>
                        <div class="h3 mb-0">
                            <?php echo e(\App\Models\Patient::count() ?? 0); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <a href="<?php echo e(route('admissions.index')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-warning h-100">
                    <div class="card-body">
                        <div class="text-warning float-right text-lg">
                            <i class="fas fa-bed"></i>
                        </div>
                        <div class="text-warning font-weight-bold text-uppercase mb-1">
                            Active Admissions
                        </div>
                        <div class="h3 mb-0">
                            <?php echo e(\App\Models\Admission::where('status', 'active')->count() ?? 0); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <a href="<?php echo e(route('account.reports.patient-wallets', ['balance' => 'negative'])); ?>" class="stat-card-link">
                <div class="card stat-card border-left-danger h-100">
                    <div class="card-body">
                        <div class="text-danger float-right text-lg">
                            <i class="fas fa-triangle-exclamation"></i>
                        </div>
                        <div class="text-danger font-weight-bold text-uppercase mb-1">
                            Patients Owing
                        </div>
                        <div class="h3 mb-1">
                            <?php echo e(number_format($patient_owing_count ?? 0)); ?>

                        </div>
                        <div class="small text-muted">
                            Negative balance total: N<?php echo e(number_format((float) ($patient_owing_amount ?? 0), 2)); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endif; ?>

    <?php if(auth()->user()->isCareStaff() || auth()->user()->isSuperUser()): ?>
        <div class="col-md-4 mb-3">
            <a href="<?php echo e(route('care.patients.index')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-primary h-100">
                    <div class="card-body">
                        <div class="text-primary float-right text-lg">
                            <i class="fas fa-patients"></i>
                        </div>
                        <div class="text-primary font-weight-bold text-uppercase mb-1">
                            Total Patients
                        </div>
                        <div class="h3 mb-0">
                            <?php echo e(\App\Models\Patient::count() ?? 0); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="<?php echo e(route('admissions.index')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-success h-100">
                    <div class="card-body">
                        <div class="text-success float-right text-lg">
                            <i class="fas fa-bed"></i>
                        </div>
                        <div class="text-success font-weight-bold text-uppercase mb-1">
                            Active Admissions
                        </div>
                        <div class="h3 mb-0">
                            <?php echo e(\App\Models\Admission::where('status', 'active')->count() ?? 0); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="<?php echo e(route('reports.admitted-discharged')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-info h-100">
                    <div class="card-body">
                        <div class="text-info float-right text-lg">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="text-info font-weight-bold text-uppercase mb-1">
                            Discharged Today
                        </div>
                        <div class="h3 mb-0">
                            <?php echo e(\App\Models\Admission::whereDate('discharge_date', today())->count() ?? 0); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endif; ?>

    <?php if(auth()->user()->isCashier() || auth()->user()->isSuperUser()): ?>
        <div class="col-md-4 mb-3">
            <a href="<?php echo e(route('cashier.reports.payments')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-success h-100">
                    <div class="card-body">
                        <div class="text-success float-right text-lg">
                            <i class="fas fa-coins"></i>
                        </div>
                        <div class="text-success font-weight-bold text-uppercase mb-1">
                            Total Cash In
                        </div>
                        <div class="h3 mb-0">
                            ₦<?php echo e(number_format(\App\Models\Payment::where('payment_type', 'cash')->sum('amount'), 2)); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="<?php echo e(route('cashier.reports.payments')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-info h-100">
                    <div class="card-body">
                        <div class="text-info float-right text-lg">
                            <i class="fas fa-bank"></i>
                        </div>
                        <div class="text-info font-weight-bold text-uppercase mb-1">
                            Total Bank In
                        </div>
                        <div class="h3 mb-0">
                            ₦<?php echo e(number_format(\App\Models\Payment::where('payment_type', 'bank_transfer')->sum('amount'), 2)); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="<?php echo e(route('cashier.reports.payments')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-warning h-100">
                    <div class="card-body">
                        <div class="text-warning float-right text-lg">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="text-warning font-weight-bold text-uppercase mb-1">
                            Transactions Today
                        </div>
                        <div class="h3 mb-0">
                            <?php echo e(\App\Models\Payment::whereDate('created_at', today())->count() ?? 0); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endif; ?>

    <?php if(auth()->user()->isAccountStaff() || auth()->user()->isSuperUser()): ?>
        <div class="col-md-4 mb-3">
            <a href="<?php echo e(route('account.reports.profit-loss')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-primary h-100">
                    <div class="card-body">
                        <div class="text-primary float-right text-lg">
                            <i class="fas fa-coins"></i>
                        </div>
                        <div class="text-primary font-weight-bold text-uppercase mb-1">
                            Total Income
                        </div>
                        <div class="h3 mb-0">
                            ₦<?php echo e(number_format(\App\Models\JournalEntry::where('account_type', 'income')->sum('credit'), 2)); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="<?php echo e(route('account.expenses.index')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-danger h-100">
                    <div class="card-body">
                        <div class="text-danger float-right text-lg">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div class="text-danger font-weight-bold text-uppercase mb-1">
                            Total Expenses
                        </div>
                        <div class="h3 mb-0">
                            ₦<?php echo e(number_format(\App\Models\Expense::sum('amount'), 2)); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="<?php echo e(route('account.reports.profit-loss')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-success h-100">
                    <div class="card-body">
                        <div class="text-success float-right text-lg">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="text-success font-weight-bold text-uppercase mb-1">
                            Net Balance
                        </div>
                        <div class="h3 mb-0">
                            ₦<?php echo e(number_format(\App\Models\JournalEntry::where('account_type', 'income')->sum('credit') - \App\Models\Expense::sum('amount'), 2)); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endif; ?>

    <?php if(auth()->user()->isPhysiotherapist() || auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()): ?>
        <div class="col-md-4 mb-3">
            <a href="<?php echo e(route('physiotherapy.assessments.medical-history')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-primary h-100">
                    <div class="card-body">
                        <div class="text-primary float-right text-lg">
                            <i class="fas fa-file-medical"></i>
                        </div>
                        <div class="text-primary font-weight-bold text-uppercase mb-1">
                            Medical Histories
                        </div>
                        <div class="h3 mb-0">
                            <?php echo e(\App\Models\PhysiotherapyAssessment::count() ?? 0); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="<?php echo e(route('physiotherapy.assessments.index')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-info h-100">
                    <div class="card-body">
                        <div class="text-info float-right text-lg">
                            <i class="fas fa-user-injured"></i>
                        </div>
                        <div class="text-info font-weight-bold text-uppercase mb-1">
                            Patients for Review
                        </div>
                        <div class="h3 mb-0">
                            <?php echo e(\App\Models\Patient::where('is_active', true)->count() ?? 0); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="<?php echo e(route('physiotherapy.assessments.billing')); ?>" class="stat-card-link">
                <div class="card stat-card border-left-success h-100">
                    <div class="card-body">
                        <div class="text-success float-right text-lg">
                            <i class="fas fa-money-check-alt"></i>
                        </div>
                        <div class="text-success font-weight-bold text-uppercase mb-1">
                            Billing Reviews
                        </div>
                        <div class="h3 mb-0">
                            <?php echo e(\App\Models\Patient::where('is_active', true)->count() ?? 0); ?>

                        </div>
                    </div>
                </div>
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Quick Actions -->
<div class="row mt-5">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if(auth()->user()->isCareStaff() || auth()->user()->isSuperUser()): ?>
                        <div class="col-md-3 mb-2">
                            <a href="<?php echo e(route('care.patients.create')); ?>" class="btn btn-primary btn-block btn-sm">
                                <i class="fas fa-plus"></i> Register Patient
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="<?php echo e(route('admissions.create')); ?>" class="btn btn-info btn-block btn-sm">
                                <i class="fas fa-hospital"></i> New Admission
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if(auth()->user()->isCashier() || auth()->user()->isSuperUser()): ?>
                        <div class="col-md-3 mb-2">
                            <a href="#" class="btn btn-success btn-block btn-sm disabled" title="Payments feature coming soon">
                                <i class="fas fa-coins"></i> Make Payment
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if(auth()->user()->isAccountStaff() || auth()->user()->isSuperUser()): ?>
                        <div class="col-md-3 mb-2">
                            <a href="#" class="btn btn-primary btn-block btn-sm disabled" title="Journal feature coming soon">
                                <i class="fas fa-book"></i> Post Journal
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="#" class="btn btn-danger btn-block btn-sm disabled" title="Expenses feature coming soon">
                                <i class="fas fa-receipt"></i> Post Expense
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if(auth()->user()->isPhysiotherapist() || auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()): ?>
                        <div class="col-md-3 mb-2">
                            <a href="<?php echo e(route('physiotherapy.assessments.index')); ?>" class="btn btn-info btn-block btn-sm">
                                <i class="fas fa-stethoscope"></i> Physio Assessments
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="<?php echo e(route('physiotherapy.assessments.medical-history')); ?>" class="btn btn-warning btn-block btn-sm">
                                <i class="fas fa-file-medical"></i> Patient Medical History
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="<?php echo e(route('physiotherapy.assessments.billing')); ?>" class="btn btn-success btn-block btn-sm">
                                <i class="fas fa-money-check-alt"></i> Physio Billing
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole(\App\Models\Role::ADMIN)): ?>
                        <div class="col-md-3 mb-2">
                            <a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary btn-block btn-sm">
                                <i class="fas fa-user-plus"></i> Add User
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="<?php echo e(route('wards.create')); ?>" class="btn btn-info btn-block btn-sm">
                                <i class="fas fa-hospital"></i> Add Ward
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if(
    auth()->user()->isAccountStaff()
    || auth()->user()->isSuperUser()
    || auth()->user()->isSuperAdmin()
    || auth()->user()->hasRole(\App\Models\Role::ADMIN)
): ?>
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0"><i class="fas fa-sitemap"></i> GL Setup Shortcuts</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <?php if(auth()->user()->isAccountStaff() || auth()->user()->isSuperUser()): ?>
                        <div class="col-md-6 col-xl-4 mb-3">
                            <a href="<?php echo e(route('account.gl-setup.index')); ?>" class="text-decoration-none">
                                <div class="card dashboard-shortcut-card border-left-info h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start gap-3">
                                            <div>
                                                <div class="text-info font-weight-bold text-uppercase mb-1">Setup Card</div>
                                                <h5 class="text-dark mb-1">GL Setup</h5>
                                                <p class="text-muted mb-0 small">Open the standard four-level setup for Account ID, Category, Sub Account, and Account Detail.</p>
                                            </div>
                                            <div class="text-info text-lg">
                                                <i class="fas fa-sitemap"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if(auth()->user()->isSuperAdmin() || auth()->user()->hasRole(\App\Models\Role::ADMIN)): ?>
                        <div class="col-md-6 col-xl-4 mb-3">
                            <a href="<?php echo e(route('superadmin.setup.index')); ?>" class="text-decoration-none">
                                <div class="card dashboard-shortcut-card border-left-secondary h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start gap-3">
                                            <div>
                                                <div class="text-secondary font-weight-bold text-uppercase mb-1">Setup Card</div>
                                                <h5 class="text-dark mb-1">GL Account Setup</h5>
                                                <p class="text-muted mb-0 small">Manage the superadmin GL hierarchy in separate setup cards from one dashboard shortcut.</p>
                                            </div>
                                            <div class="text-secondary text-lg">
                                                <i class="fas fa-network-wired"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if(auth()->user()->isCareStaff() || auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()): ?>
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="fas fa-book-reader"></i> Training & Help</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 col-xl-4 mb-3">
                        <a href="<?php echo e(route('reports.training-manual')); ?>" class="text-decoration-none">
                            <div class="card dashboard-shortcut-card border-left-info h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <div>
                                            <div class="text-info font-weight-bold text-uppercase mb-1">Staff Guide</div>
                                            <h5 class="text-dark mb-1">Training Manual</h5>
                                            <p class="text-muted mb-0 small">Open the full software training manual with workflow guidance and snapshot pages.</p>
                                        </div>
                                        <div class="text-info text-lg">
                                            <i class="fas fa-book-open"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 col-xl-4 mb-3">
                        <a href="<?php echo e(route('reports.training-manual.export.pdf')); ?>" class="text-decoration-none" target="_blank">
                            <div class="card dashboard-shortcut-card border-left-danger h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <div>
                                            <div class="text-danger font-weight-bold text-uppercase mb-1">Download</div>
                                            <h5 class="text-dark mb-1">Training Manual PDF</h5>
                                            <p class="text-muted mb-0 small">Open the print-friendly version and save it as PDF for staff onboarding or offline sharing.</p>
                                        </div>
                                        <div class="text-danger text-lg">
                                            <i class="fas fa-file-pdf"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Recent Activity -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0"><i class="fas fa-history"></i> Recent Activity</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Action</th>
                                <th>Record</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = \App\Models\AuditTrail::latest()->limit(10)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $audit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <strong><?php echo e($audit->user->name ?? 'System'); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?php echo e(ucfirst($audit->action)); ?></span>
                                    </td>
                                    <td><?php echo e($audit->model); ?> #<?php echo e($audit->model_id); ?></td>
                                    <td><?php echo e($audit->created_at->format('M d, Y H:i')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No recent activity</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<style>
    .stat-card-link {
        display: block;
        height: 100%;
        color: inherit;
        text-decoration: none;
    }
    .stat-card {
        border-left: 4px solid #667eea;
        transition: all 0.3s ease;
    }
    .dashboard-shortcut-card {
        transition: all 0.25s ease;
    }
    .dashboard-shortcut-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }
    .stat-card-link:hover .stat-card,
    .stat-card-link:focus .stat-card {
        transform: translateY(-3px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    }
    .stat-card.border-left-primary {
        border-left-color: #667eea;
    }
    .stat-card.border-left-success {
        border-left-color: #28a745;
    }
    .stat-card.border-left-info {
        border-left-color: #17a2b8;
    }
    .stat-card.border-left-warning {
        border-left-color: #ffc107;
    }
    .stat-card.border-left-danger {
        border-left-color: #dc3545;
    }
    .text-lg {
        font-size: 24px;
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\dashboard.blade.php ENDPATH**/ ?>