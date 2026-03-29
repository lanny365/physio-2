@extends('layouts.app')

@section('title', 'Superadmin Setup')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-sliders-h"></i> Superadmin Setup</h1>
        <p class="text-muted mb-0">Configure branches, pricing, wards, billing ranges, payment channels, messaging, and GL accounts.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">Branch Setup</div>
            <div class="card-body">
                <form method="POST" action="{{ route('superadmin.setup.branches.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">Branch Name</label>
                        <input type="text" name="branch_name" class="form-control" value="{{ old('branch_name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Branch Code</label>
                        <input type="text" name="branch_code" class="form-control" value="{{ old('branch_code') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2" required>{{ old('address') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Branch Manager Name</label>
                        <input type="text" name="manager_name" class="form-control" value="{{ old('manager_name') }}" required>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit">Save Branch</button>
                    </div>
                </form>
                <hr>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Branch</th>
                                <th>Code</th>
                                <th>Manager</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($branches as $branch)
                                <tr>
                                    <td>{{ $branch->branch_name }}<br><small class="text-muted">{{ $branch->address }}</small></td>
                                    <td>{{ $branch->branch_code }}</td>
                                    <td>{{ $branch->manager_name }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-muted">No branches yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-success text-white">Client Price Setup</div>
            <div class="card-body">
                <form method="POST" action="{{ route('superadmin.setup.client-pricing.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">Branch</label>
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches / Default</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->branch_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Patient Type</label>
                        <select name="patient_type" class="form-select" required>
                            <option value="in_patient">IN-PATIENT</option>
                            <option value="out_patient">OUT-PATIENT</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Price (Naira)</label>
                        <input type="number" step="0.01" min="0" name="price" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Billing Cycle Days</label>
                        <input type="number" min="1" name="billing_cycle_days" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Notes</label>
                        <input type="text" name="description" class="form-control" placeholder="Example: Out-patient billed daily, but Branch A every 10 days.">
                    </div>
                    <div class="col-12 form-check ms-2">
                        <input class="form-check-input" type="checkbox" name="expires_after_cycle" value="1" id="expires_after_cycle">
                        <label class="form-check-label" for="expires_after_cycle">Bill expires once cycle is completed</label>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-success" type="submit">Save Pricing</button>
                    </div>
                </form>
                <hr>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Branch</th>
                                <th>Price</th>
                                <th>Cycle</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clientPricings as $pricing)
                                <tr>
                                    <td>{{ strtoupper(str_replace('_', '-', $pricing->patient_type)) }}</td>
                                    <td>{{ $pricing->branch->branch_name ?? 'Default' }}</td>
                                    <td>N{{ number_format($pricing->price, 2) }}</td>
                                    <td>{{ $pricing->billing_cycle_days }} day(s){{ $pricing->expires_after_cycle ? ', expires' : '' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted">No client pricing defined yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-info text-white">Bank / POS Setup</div>
            <div class="card-body">
                <form method="POST" action="{{ route('superadmin.setup.bank-accounts.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">Branch</label>
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches / Central</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->branch_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type</label>
                        <select name="payment_channel" class="form-select" required>
                            <option value="bank">Bank</option>
                            <option value="pos">POS</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Account Name</label>
                        <input type="text" name="account_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bank Name</label>
                        <input type="text" name="bank_name" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Account Number</label>
                        <input type="text" name="account_number" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">POS / Reference Label</label>
                        <input type="text" name="account_identifier" class="form-control" placeholder="Terminal ID or short label">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-info text-white" type="submit">Save Payment Channel</button>
                    </div>
                </form>
                <hr>
                <ul class="list-group list-group-flush">
                    @forelse($bankAccounts as $account)
                        <li class="list-group-item px-0">
                            <strong>{{ strtoupper($account->payment_channel) }}</strong> - {{ $account->account_name }}
                            <br>
                            <small class="text-muted">{{ $account->branch->branch_name ?? 'Central' }} | {{ $account->bank_name ?? 'No bank name' }} {{ $account->account_number ? '| ' . $account->account_number : '' }}</small>
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-muted">No bank/POS setup yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-dark text-white">SMS / Email Setup</div>
            <div class="card-body">
                <form method="POST" action="{{ route('superadmin.setup.communication.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">Channel</label>
                        <select name="channel_type" class="form-select" required>
                            <option value="sms">SMS</option>
                            <option value="email">EMAIL</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Provider / Machine</label>
                        <input type="text" name="provider_name" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Sender Name</label>
                        <input type="text" name="sender_name" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Configuration</label>
                        <textarea name="configuration" rows="3" class="form-control" placeholder="API URL, username, gateway notes, smtp host, etc."></textarea>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-dark" type="submit">Save Messaging Setup</button>
                    </div>
                </form>
                <hr>
                <ul class="list-group list-group-flush">
                    @forelse($communicationSetups as $setup)
                        <li class="list-group-item px-0">
                            <strong>{{ strtoupper($setup->channel_type) }}</strong> - {{ $setup->provider_name }}
                            <br>
                            <small class="text-muted">{{ $setup->sender_name ?: 'No sender configured' }}</small>
                        </li>
                    @empty
                        <li class="list-group-item px-0 text-muted">No SMS or email setup yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-warning">Range Billing Setup</div>
            <div class="card-body">
                <form method="POST" action="{{ route('superadmin.setup.billing-ranges.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">Branch</label>
                        <select name="branch_id" class="form-select">
                            <option value="">All Branches / Default</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->branch_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Range Name</label>
                        <input type="text" name="range_name" class="form-control" placeholder="50k - 250k band" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Minimum Amount</label>
                        <input type="number" step="0.01" min="0" name="minimum_amount" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Maximum Amount</label>
                        <input type="number" step="0.01" min="0" name="maximum_amount" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-warning" type="submit">Save Billing Range</button>
                    </div>
                </form>
                <hr>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Range</th>
                                <th>Branch</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($billingRanges as $range)
                                <tr>
                                    <td>{{ $range->range_name }}</td>
                                    <td>{{ $range->branch->branch_name ?? 'Default' }}</td>
                                    <td>N{{ number_format($range->minimum_amount, 2) }} - N{{ number_format($range->maximum_amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-muted">No billing ranges yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-secondary text-white">GL Account Setup</div>
            <div class="card-body">
                <form method="POST" action="{{ route('superadmin.setup.gl-accounts.store') }}" class="row g-3">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">Branch</label>
                        <select name="branch_id" id="gl_branch_id" class="form-select">
                            <option value="">Central / No Branch</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}" data-branch-code="{{ strtoupper($branch->branch_code) }}">{{ $branch->branch_name }} ({{ $branch->branch_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Branch Code</label>
                        <input type="text" id="gl_branch_code" class="form-control" value="CENTRAL" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Account Code</label>
                        <input type="text" name="account_code" id="gl_account_code" class="form-control" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Account Name</label>
                        <input type="text" name="account_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Account Type</label>
                        <select name="account_type" class="form-select" required>
                            <option value="asset">Asset</option>
                            <option value="liability">Liability</option>
                            <option value="equity">Equity</option>
                            <option value="income">Income</option>
                            <option value="expense">Expense</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-secondary" type="submit">Save GL Account</button>
                    </div>
                </form>
                <hr>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Branch Code</th>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($glAccounts as $account)
                                <tr>
                                    <td>{{ $account->branch->branch_code ?? 'CENTRAL' }}</td>
                                    <td>{{ $account->account_code }}</td>
                                    <td>{{ $account->account_name }}</td>
                                    <td>{{ ucfirst($account->account_type) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted">No GL accounts yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const branchSelect = document.getElementById('gl_branch_id');
        const branchCodeInput = document.getElementById('gl_branch_code');
        const accountCodeInput = document.getElementById('gl_account_code');

        if (!branchSelect || !branchCodeInput || !accountCodeInput) {
            return;
        }

        const updateBranchPrefix = () => {
            const selected = branchSelect.options[branchSelect.selectedIndex];
            const branchCode = selected?.dataset?.branchCode || 'CENTRAL';

            branchCodeInput.value = branchCode;

            const currentValue = accountCodeInput.value.trim().toUpperCase();

            if (!currentValue) {
                accountCodeInput.placeholder = branchCode === 'CENTRAL' ? '1000-CASH' : branchCode + '-1000-CASH';
                return;
            }

            const rawCode = currentValue.includes('-') ? currentValue.split('-').slice(-1)[0] : currentValue;

            accountCodeInput.value = branchCode === 'CENTRAL' ? rawCode : branchCode + '-' + rawCode;
        };

        branchSelect.addEventListener('change', updateBranchPrefix);
        updateBranchPrefix();
    })();
</script>
@endpush
