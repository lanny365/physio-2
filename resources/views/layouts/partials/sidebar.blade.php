<div class="sidebar-sticky pt-3">
                    <ul class="nav flex-column">
                        <!-- Common Menu -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('password.*') ? 'active' : '' }}" href="{{ route('password.manager') }}">
                                <i class="fas fa-key"></i> Password Manager
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('messenger.*') ? 'active' : '' }}" href="{{ route('messenger.index') }}">
                                <i class="fas fa-comments"></i> Messenger
                            </a>
                        </li>

                        <!-- Super Admin & Admin Menu -->
                        @if(auth()->user()->hasAnyPermission(['User management', 'Branch user management']))
                            <li class="nav-item mt-3">
                                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                    <i class="fas fa-users"></i> User Management
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->hasPermission('Ward management'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('wards.*') ? 'active' : '' }}" href="{{ route('wards.index') }}">
                                    <i class="fas fa-hospital"></i> Ward Management
                                </a>
                            </li>
                        @endif
                        
                        @if(auth()->user()->hasPermission('System setup'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('superadmin.setup.*') ? 'active' : '' }}" href="{{ route('superadmin.setup.index') }}">
                                    <i class="fas fa-sliders-h"></i> System Setup
                                </a>
                            </li>
                        @endif

                        <!-- Care Staff Menu -->
                        @if(auth()->user()->hasAnyPermission(['Manage patients', 'Admissions', 'Patient report']))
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

                        @if(auth()->user()->hasAnyPermission(['Physio assessments', 'Medical history', 'Physio billing']))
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
                        @if(auth()->user()->hasAnyPermission(['Make payment', 'Patient wallets', 'Payment report']))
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
                        @if(auth()->user()->hasAnyPermission(['Journal entry', 'Expenses', 'Budgets', 'GL setup', 'Cash and accounting reports']))
                            @if(auth()->user()->hasPermission('Journal entry'))
                            <li class="nav-item mt-3">
                                <a class="nav-link {{ request()->routeIs('account.journal.create') ? 'active' : '' }}" href="{{ route('account.journal.create') }}">
                                    <i class="fas fa-book"></i> Post Journal
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('Expenses'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('account.expenses.create') ? 'active' : '' }}" href="{{ route('account.expenses.create') }}">
                                    <i class="fas fa-receipt"></i> Post Expense
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('Journal entry'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('account.journal.index') ? 'active' : '' }}" href="{{ route('account.journal.index') }}">
                                    <i class="fas fa-list"></i> Journal Entries
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('Expenses'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('account.expenses.index') ? 'active' : '' }}" href="{{ route('account.expenses.index') }}">
                                    <i class="fas fa-list"></i> Expenses
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('Budgets'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('account.budgets.*') ? 'active' : '' }}" href="{{ route('account.budgets.index') }}">
                                    <i class="fas fa-wallet"></i> Budgets
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('GL setup'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('account.gl-setup.*') ? 'active' : '' }}" href="{{ route('account.gl-setup.index') }}">
                                    <i class="fas fa-sitemap"></i> GL Setup
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasAnyPermission(['Cash and accounting reports', 'Patient wallets']))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('account.reports.patient-wallets') ? 'active' : '' }}" href="{{ route('account.reports.patient-wallets') }}">
                                    <i class="fas fa-wallet"></i> Patient Wallets
                                </a>
                            </li>
                            @endif
                            @if(auth()->user()->hasPermission('Cash and accounting reports'))
                            <li class="nav-item dropdown dropdown-sidebar">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                    <i class="fas fa-chart-line"></i> Financial Reports
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('account.reports.account-id') }}">Account Category Report</a></li>
                                    <li><a class="dropdown-item" href="{{ route('account.reports.patient-ledger') }}">Patient Ledger</a></li>
                                    <li><a class="dropdown-item" href="{{ route('account.reports.chart-of-accounts') }}">Chart of Account</a></li>
                                    <li><a class="dropdown-item" href="{{ route('account.reports.balance-sheet') }}">Balance Sheet</a></li>
                                    <li><a class="dropdown-item" href="{{ route('account.reports.trial-balance') }}">Trial Balance</a></li>
                                    <li><a class="dropdown-item" href="{{ route('account.reports.profit-loss') }}">Profit & Loss</a></li>
                                    <li><a class="dropdown-item" href="{{ route('account.reports.cash-flow') }}">Cash Flow</a></li>
                                </ul>
                            </li>
                            @endif
                        @endif

                        <!-- Reports Menu -->
                        @if(auth()->user()->isCareStaff() || auth()->user()->isSuperUser() || auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                            <li class="nav-item mt-3 dropdown dropdown-sidebar">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                                    <i class="fas fa-chart-bar"></i> Reports
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('reports.index') }}">Reports & Analytics</a></li>
                                    <li><a class="dropdown-item" href="{{ route('reports.training-manual') }}">Training Manual</a></li>
                                    <li><a class="dropdown-item" href="{{ route('reports.admitted-discharged') }}">Admitted & Discharged Patients</a></li>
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

