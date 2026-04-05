@extends('layouts.app')

@section('title', 'Chart of Account')

@php
    $pageTitle = 'Chart of Account';
    $pageSubtitle = 'Review every main account and sub account grouped by the account class list from the template.';
    $pageIcon = 'fas fa-sitemap';
@endphp

@push('styles')
<style>
    .coa-report-card,
    .coa-filter-card,
    .coa-summary-card,
    .coa-section-card {
        border: 1px solid #e2e8f0;
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.05);
    }

    .coa-report-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: #1f3347;
    }

    .coa-report-meta {
        font-size: 0.85rem;
        color: #64748b;
        line-height: 1.6;
    }

    .coa-summary-label {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #6b7c8f;
        margin-bottom: 0.35rem;
    }

    .coa-summary-value {
        font-size: 1.65rem;
        font-weight: 800;
        color: #203549;
        line-height: 1;
    }

    .coa-section-heading {
        font-size: 0.86rem;
        font-weight: 900;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #5f7185;
    }

    .coa-control-bar {
        border: 1px solid #e2e8f0;
        border-radius: 0.9rem;
        background: #f8fafc;
        padding: 0.9rem 1rem;
    }

    .coa-account-code {
        font-weight: 700;
        color: #1f3347;
    }

    .coa-account-name-main {
        font-weight: 700;
        color: #1f3347;
    }

    .coa-account-name-sub {
        padding-left: 1rem;
        color: #475569;
    }

    .coa-meta-text {
        font-size: 0.8rem;
        color: #64748b;
    }

    .coa-table th {
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #64748b;
        white-space: nowrap;
    }

    @media print {
        .no-print {
            display: none !important;
        }

        .card,
        .coa-report-card,
        .coa-filter-card,
        .coa-summary-card,
        .coa-section-card {
            box-shadow: none !important;
            border: 1px solid #d7e0ea !important;
        }

        body {
            background: #fff !important;
        }
    }
</style>
@endpush

@section('content')
<div class="card border-0 coa-report-card mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="coa-report-title">Chart of Account Report</div>
                <div class="coa-report-meta">
                    Search Filter: {{ $search !== '' ? $search : 'All accounts' }}<br>
                    Account ID: {{ $accountClass !== '' ? $accountClass : 'All account IDs' }}<br>
                    Generated At: {{ now()->format('M d, Y H:i') }}
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 no-print">
                <a
                    href="{{ route('account.reports.chart-of-accounts.export.excel', ['search' => $search, 'account_class' => $accountClass]) }}"
                    class="btn btn-outline-success"
                >
                    <i class="fas fa-file-excel me-1"></i> Export Excel
                </a>
                <a
                    href="{{ route('account.reports.chart-of-accounts.export.pdf', ['search' => $search, 'account_class' => $accountClass]) }}"
                    class="btn btn-outline-danger"
                    target="_blank"
                >
                    <i class="fas fa-file-pdf me-1"></i> Export PDF
                </a>
                <button type="button" class="btn btn-outline-dark" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> Print
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-2">
        <div class="card border-0 coa-summary-card h-100">
            <div class="card-body">
                <div class="coa-summary-label">Total Accounts</div>
                <div class="coa-summary-value">{{ number_format($totals['all']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 coa-summary-card h-100">
            <div class="card-body">
                <div class="coa-summary-label">Active</div>
                <div class="coa-summary-value text-success">{{ number_format($totals['active']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 coa-summary-card h-100">
            <div class="card-body">
                <div class="coa-summary-label">Main</div>
                <div class="coa-summary-value text-primary">{{ number_format($totals['main']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 coa-summary-card h-100">
            <div class="card-body">
                <div class="coa-summary-label">Sub</div>
                <div class="coa-summary-value text-warning">{{ number_format($totals['sub']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 coa-summary-card h-100">
            <div class="card-body">
                <div class="coa-summary-label">Branch</div>
                <div class="coa-summary-value text-info">{{ number_format($totals['branch']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card border-0 coa-summary-card h-100">
            <div class="card-body">
                <div class="coa-summary-label">Central</div>
                <div class="coa-summary-value text-secondary">{{ number_format($totals['central']) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 coa-filter-card mb-4 no-print">
    <div class="card-header bg-white border-bottom">
        <div class="fw-semibold text-dark">Report Filters</div>
        <div class="small text-muted">Search the chart and narrow the report by Account ID.</div>
    </div>
    <div class="card-body">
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
                <label for="account_class" class="form-label">Account ID</label>
                <select name="account_class" id="account_class" class="form-select">
                    <option value="">All Account IDs</option>
                    @foreach ($accountIdOptions as $option)
                        <option value="{{ $option['code'] }}" {{ ($accountClass ?? '') === $option['code'] ? 'selected' : '' }}>
                            {{ $option['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Search
                </button>
            </div>
            <div class="col-12">
                <a href="{{ route('account.reports.chart-of-accounts') }}" class="btn btn-link px-0 text-decoration-none">
                    <i class="fas fa-rotate-left me-1"></i> Reset Filters
                </a>
            </div>
        </form>
    </div>
</div>

@forelse($groupedAccounts as $type => $accounts)
    <div class="card border-0 coa-section-card mb-4">
        <div class="card-header bg-white border-bottom py-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="coa-section-heading">Account ID {{ $type }}</div>
                    <div class="small text-muted">{{ collect($accounts)->flatten(1)->first()?->report_account_id_label ?? 'GL hierarchy accounts' }}</div>
                </div>
                <span class="badge bg-dark">{{ number_format(collect($accounts)->flatten(1)->count()) }} accounts</span>
            </div>
        </div>
        <div class="card-body pt-3">
            @foreach($accounts as $controlAccounts)
                @php
                    $controlMeta = $controlAccounts->first();
                @endphp
                <div class="coa-control-bar mb-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <span class="badge bg-secondary">{{ $controlMeta->report_control_code }}</span>
                            <span class="fw-semibold ms-2">{{ $controlMeta->report_control_label }}</span>
                        </div>
                        <span class="small text-muted">{{ number_format($controlAccounts->count()) }} accounts</span>
                    </div>
                </div>
                <div class="table-responsive mb-3">
                    <table class="table table-hover align-middle mb-0 coa-table">
                        <thead class="table-light">
                            <tr>
                                <th>Code</th>
                                <th>Account Name</th>
                                <th>Hierarchy</th>
                                <th>Account ID / Control</th>
                                <th>Type</th>
                                <th>Branch</th>
                                <th>Description</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($controlAccounts as $account)
                                <tr>
                                    <td class="coa-account-code">{{ $account->account_code }}</td>
                                    <td>
                                        @if($account->parent_id)
                                            <div class="coa-account-name-sub">{{ $account->account_name }}</div>
                                            <div class="coa-meta-text mt-1">
                                                Parent: {{ $account->parent?->account_code }} - {{ $account->parent?->account_name }}
                                            </div>
                                        @else
                                            <div class="coa-account-name-main">{{ $account->account_name }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $account->hierarchy_label }}</div>
                                        <div class="coa-meta-text">Level {{ $account->hierarchy_level }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $account->report_account_id_code }} - {{ $account->report_account_id_label }}</div>
                                        <div class="coa-meta-text">{{ $account->report_control_code }} - {{ $account->report_control_label }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark text-uppercase border">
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>
    </div>
@empty
    <div class="card border-0 coa-section-card">
        <div class="card-body text-center py-5 text-muted">
            No GL accounts found for this filter.
        </div>
    </div>
@endforelse
@endsection
