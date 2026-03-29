@extends('layouts.app')

@section('title', 'GL Setup')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-sitemap"></i> GL Setup</h1>
        <p class="text-muted mb-0">Create and manage chart of accounts directly from the accountant dashboard.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-secondary text-white">New GL Account</div>
            <div class="card-body">
                @php
                    $selectedBranchId = old('branch_id', auth()->user()->branch_id);
                    $selectedBranch = $branches->firstWhere('id', (int) $selectedBranchId);
                    $isBranchScopedUser = !auth()->user()->isSuperAdmin() && !auth()->user()->isAdmin() && auth()->user()->branch_id;
                @endphp
                <form action="{{ route('account.gl-setup.store') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-12">
                        <label class="form-label">Branch</label>
                        @if($isBranchScopedUser && $selectedBranch)
                            <input type="hidden" name="branch_id" value="{{ $selectedBranch->id }}">
                            <input
                                type="text"
                                class="form-control"
                                value="{{ $selectedBranch->branch_name }} ({{ strtoupper($selectedBranch->branch_code) }})"
                                readonly
                            >
                            <div class="form-text">This GL account will be saved under your branch.</div>
                        @else
                            <select name="branch_id" id="gl_branch_id" class="form-select">
                                <option value="">Central / No Branch</option>
                                @foreach($branches as $branch)
                                    <option
                                        value="{{ $branch->id }}"
                                        data-branch-code="{{ strtoupper($branch->branch_code) }}"
                                        {{ (string) $selectedBranchId === (string) $branch->id ? 'selected' : '' }}
                                    >
                                        {{ $branch->branch_name }} ({{ strtoupper($branch->branch_code) }})
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                    <div class="col-12">
                        <label class="form-label">Branch Code</label>
                        <input
                            type="text"
                            id="gl_branch_code"
                            class="form-control"
                            value="{{ $selectedBranch ? strtoupper($selectedBranch->branch_code) : 'CENTRAL' }}"
                            readonly
                        >
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Account Code</label>
                        <input type="text" name="account_code" id="gl_account_code" class="form-control" required>
                    </div>
                    <div class="col-md-7">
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
                        <button class="btn btn-primary" type="submit">Save GL Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-light">Existing GL Accounts</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Branch</th>
                            <th>Branch Code</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($glAccounts as $account)
                            <tr>
                                <td>{{ $account->branch->branch_name ?? 'Central' }}</td>
                                <td>{{ $account->branch->branch_code ?? 'CENTRAL' }}</td>
                                <td>{{ $account->account_code }}</td>
                                <td>{{ $account->account_name }}</td>
                                <td>{{ ucfirst($account->account_type) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No GL accounts yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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

        if (!branchCodeInput || !accountCodeInput) {
            return;
        }

        const updateBranchPrefix = () => {
            if (!branchSelect) {
                const currentValue = accountCodeInput.value.trim().toUpperCase();
                const branchCode = branchCodeInput.value.trim().toUpperCase() || 'CENTRAL';

                if (!currentValue) {
                    accountCodeInput.placeholder = branchCode === 'CENTRAL' ? '1000-CASH' : branchCode + '-1000-CASH';
                    return;
                }

                const rawCode = currentValue.includes('-') ? currentValue.split('-').slice(-1)[0] : currentValue;
                accountCodeInput.value = branchCode === 'CENTRAL' ? rawCode : branchCode + '-' + rawCode;
                return;
            }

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

        branchSelect?.addEventListener('change', updateBranchPrefix);
        updateBranchPrefix();
    })();
</script>
@endpush
