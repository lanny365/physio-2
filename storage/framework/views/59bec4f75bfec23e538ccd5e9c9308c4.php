<div class="sidebar-sticky pt-3">
                    <ul class="nav flex-column">
                        <!-- Common Menu -->
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('password.*') ? 'active' : ''); ?>" href="<?php echo e(route('password.manager')); ?>">
                                <i class="fas fa-key"></i> Password Manager
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo e(request()->routeIs('messenger.*') ? 'active' : ''); ?>" href="<?php echo e(route('messenger.index')); ?>">
                                <i class="fas fa-comments"></i> Messenger
                            </a>
                        </li>

                        <!-- Super Admin & Admin Menu -->
                        <?php if(auth()->user()->hasAnyPermission(['User management', 'Branch user management'])): ?>
                            <li class="nav-item mt-3">
                                <a class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>" href="<?php echo e(route('users.index')); ?>">
                                    <i class="fas fa-users"></i> User Management
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php if(auth()->user()->hasPermission('Ward management')): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('wards.*') ? 'active' : ''); ?>" href="<?php echo e(route('wards.index')); ?>">
                                    <i class="fas fa-hospital"></i> Ward Management
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php if(auth()->user()->hasPermission('System setup')): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('superadmin.setup.*') ? 'active' : ''); ?>" href="<?php echo e(route('superadmin.setup.index')); ?>">
                                    <i class="fas fa-sliders-h"></i> System Setup
                                </a>
                            </li>
                        <?php endif; ?>

                        <!-- Care Staff Menu -->
                        <?php if(auth()->user()->hasAnyPermission(['Manage patients', 'Admissions', 'Patient report'])): ?>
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

                        <?php if(auth()->user()->hasAnyPermission(['Physio assessments', 'Medical history', 'Physio billing'])): ?>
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
                        <?php if(auth()->user()->hasAnyPermission(['Make payment', 'Patient wallets', 'Payment report'])): ?>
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
                        <?php if(auth()->user()->hasAnyPermission(['Journal entry', 'Expenses', 'Budgets', 'GL setup', 'Cash and accounting reports'])): ?>
                            <?php if(auth()->user()->hasPermission('Journal entry')): ?>
                            <li class="nav-item mt-3">
                                <a class="nav-link <?php echo e(request()->routeIs('account.journal.create') ? 'active' : ''); ?>" href="<?php echo e(route('account.journal.create')); ?>">
                                    <i class="fas fa-book"></i> Post Journal
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('Expenses')): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('account.expenses.create') ? 'active' : ''); ?>" href="<?php echo e(route('account.expenses.create')); ?>">
                                    <i class="fas fa-receipt"></i> Post Expense
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('Journal entry')): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('account.journal.index') ? 'active' : ''); ?>" href="<?php echo e(route('account.journal.index')); ?>">
                                    <i class="fas fa-list"></i> Journal Entries
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('Expenses')): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('account.expenses.index') ? 'active' : ''); ?>" href="<?php echo e(route('account.expenses.index')); ?>">
                                    <i class="fas fa-list"></i> Expenses
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('Budgets')): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('account.budgets.*') ? 'active' : ''); ?>" href="<?php echo e(route('account.budgets.index')); ?>">
                                    <i class="fas fa-wallet"></i> Budgets
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('GL setup')): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('account.gl-setup.*') ? 'active' : ''); ?>" href="<?php echo e(route('account.gl-setup.index')); ?>">
                                    <i class="fas fa-sitemap"></i> GL Setup
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasAnyPermission(['Cash and accounting reports', 'Patient wallets'])): ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo e(request()->routeIs('account.reports.patient-wallets') ? 'active' : ''); ?>" href="<?php echo e(route('account.reports.patient-wallets')); ?>">
                                    <i class="fas fa-wallet"></i> Patient Wallets
                                </a>
                            </li>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('Cash and accounting reports')): ?>
                            <li class="nav-item dropdown dropdown-sidebar">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                    <i class="fas fa-chart-line"></i> Financial Reports
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.account-id')); ?>">Account Category Report</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.patient-ledger')); ?>">Patient Ledger</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.chart-of-accounts')); ?>">Chart of Account</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.balance-sheet')); ?>">Balance Sheet</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.trial-balance')); ?>">Trial Balance</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.profit-loss')); ?>">Profit & Loss</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('account.reports.cash-flow')); ?>">Cash Flow</a></li>
                                </ul>
                            </li>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- Reports Menu -->
                        <?php if(auth()->user()->isCareStaff() || auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin()): ?>
                            <li class="nav-item mt-3 dropdown dropdown-sidebar">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                    <i class="fas fa-chart-bar"></i> Reports
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?php echo e(route('reports.index')); ?>">Reports & Analytics</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('reports.training-manual')); ?>">Training Manual</a></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('reports.admitted-discharged')); ?>">Admitted & Discharged Patients</a></li>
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

<?php /**PATH C:\physio-fit2\resources\views\layouts\partials\sidebar.blade.php ENDPATH**/ ?>