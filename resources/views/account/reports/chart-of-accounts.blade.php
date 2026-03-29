@extends('layouts.app')

@section('title', 'Chart of Account')

@php
    $pageTitle = 'Chart of Account';
    $pageSubtitle = 'Review available GL accounts, branch ownership, and account types from the financial reports area.';
    $pageIcon = 'fas fa-sitemap';
@endphp

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase">Total Accounts</div>
                <div class="display-6 fw-bold">{{ number_format($totals['all']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase">Active Accounts</div>
                <div class="display-6 fw-bold text-success">{{ number_format($totals['active']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase">Branch Accounts</div>
                <div class="display-6 fw-bold text-primary">{{ number_format($totals['branch']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small text-uppercase">Central Accounts</div>
                <div class="display-6 fw-bold text-secondary">{{ number_format($totals['central']) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <form method="GET" action="{{ route('account.reports.chart-of-accounts') }}" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label for="search" class="form-label">Search Account</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Search by account code, account name, or description"
                >
            </div>
            <div class="col-md-4">
                <label for="account_type" class="form-label">Account Type</label>
                <select name="account_type" id="account_type" class="form-select">
                    <option value="">All Types</option>
                    @foreach (['asset' => 'Asset', 'liability' => 'Liability', 'equity' => 'Equity', 'income' => 'Income', 'expense' => 'Expense'] as $value => $label)
                        <option value="{{ $value }}" {{ $accountType === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Search
                </button>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Account Code</th>
                        <th>Account Name</th>
                        <th>Type</th>
                        <th>Branch</th>
                        <th>Description</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($glAccounts as $account)
                        <tr>
                            <td class="fw-semibold">{{ $account->account_code }}</td>
                            <td>{{ $account->account_name }}</td>
                            <td>
                                <span class="badge bg-info-subtle text-dark text-uppercase">
                                    {{ str_replace('_', ' ', $account->account_type) }}
                                </span>
                            </td>
                            <td>{{ $account->branch->branch_name ?? 'Central Office' }}</td>
                            <td>{{ $account->description ?: 'No description' }}</td>
                            <td>
                                <span class="badge {{ $account->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $account->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No GL accounts found for this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $glAccounts->links() }}
        </div>
    </div>
</div>
@endsection
