

<?php $__env->startSection('title', 'Reports'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1><i class="fas fa-chart-bar"></i> Reports & Analytics</h1>
    <p class="text-muted">Financial and operational reports</p>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="small text-uppercase text-muted mb-1">Staff Guide</div>
            <h4 class="mb-1"><i class="fas fa-book-reader text-primary me-2"></i>Training Manual</h4>
            <p class="text-muted mb-0">Open the full software training guide and download the print-friendly PDF version from one place.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?php echo e(route('reports.training-manual')); ?>" class="btn btn-primary">
                <i class="fas fa-book-open me-1"></i> Open Manual
            </a>
            <a href="<?php echo e(route('reports.training-manual.export.pdf')); ?>" class="btn btn-outline-danger" target="_blank">
                <i class="fas fa-file-pdf me-1"></i> Download PDF
            </a>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-file-pdf"></i> Financial Reports
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="<?php echo e(route('reports.account-id')); ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Account Category Report</h6>
                                <p class="text-muted small mb-0">Account class and control-account list based on the imported financial template</p>
                            </div>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <a href="<?php echo e(route('reports.chart-of-accounts')); ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Chart of Account</h6>
                                <p class="text-muted small mb-0">Main accounts and sub accounts grouped by financial class</p>
                            </div>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <a href="<?php echo e(route('reports.balance-sheet')); ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Balance Sheet</h6>
                                <p class="text-muted small mb-0">Assets, Liabilities & Equity overview</p>
                            </div>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <a href="<?php echo e(route('reports.profit-loss')); ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Income Statement (P&L)</h6>
                                <p class="text-muted small mb-0">Revenue vs Expenses & Net Income</p>
                            </div>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <a href="<?php echo e(route('reports.trial-balance')); ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Trial Balance</h6>
                                <p class="text-muted small mb-0">All account balances verification</p>
                            </div>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <a href="<?php echo e(route('reports.cash-flow')); ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Cash Flow Statement</h6>
                                <p class="text-muted small mb-0">Cash in & out analysis</p>
                            </div>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-line"></i> Operational Reports
            </div>
            <div class="card-body">
                <div class="list-group">
                    <a href="<?php echo e(route('reports.admitted-discharged')); ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Admitted & Discharged Patients</h6>
                                <p class="text-muted small mb-0">Track admitted, discharged, and cancelled patient records</p>
                            </div>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <a href="<?php echo e(route('reports.ward-occupancy')); ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Ward Occupancy</h6>
                                <p class="text-muted small mb-0">Bed utilization and capacity analysis</p>
                            </div>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <a href="<?php echo e(route('reports.demographics')); ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Patient Demographics</h6>
                                <p class="text-muted small mb-0">Age, gender & condition statistics</p>
                            </div>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <a href="<?php echo e(route('reports.revenue')); ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Revenue Report</h6>
                                <p class="text-muted small mb-0">Payment & income tracking</p>
                            </div>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <a href="<?php echo e(route('reports.training-manual')); ?>" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Training Manual</h6>
                                <p class="text-muted small mb-0">Detailed staff onboarding guide with workflow snapshots and PDF download</p>
                            </div>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                Quick Statistics
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center">
                            <i class="fas fa-users" style="font-size: 2rem; color: #667eea;"></i>
                            <div class="h5 mt-2"><?php echo e($totalPatients); ?></div>
                            <p class="text-muted">Total Patients</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <i class="fas fa-hospital-user" style="font-size: 2rem; color: #28a745;"></i>
                            <div class="h5 mt-2"><?php echo e($activeAdmissions); ?></div>
                            <p class="text-muted">Active Admissions</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <i class="fas fa-money-bill-wave" style="font-size: 2rem; color: #ffc107;"></i>
                            <div class="h5 mt-2">₦<?php echo e(number_format($totalRevenue, 0)); ?></div>
                            <p class="text-muted">Total Revenue</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <i class="fas fa-receipt" style="font-size: 2rem; color: #dc3545;"></i>
                            <div class="h5 mt-2">₦<?php echo e(number_format($totalExpenses, 0)); ?></div>
                            <p class="text-muted">Total Expenses</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\reports\index.blade.php ENDPATH**/ ?>