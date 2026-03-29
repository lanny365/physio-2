@extends('layouts.app')

@section('title', 'Trial Balance')

@php
    $pageTitle = 'Trial Balance';
    $pageSubtitle = 'Classic accounting-style trial balance as of ' . \Carbon\Carbon::parse($date)->format('M d, Y');
    $pageIcon = 'fas fa-balance-scale';
    $balanceClass = function ($amount) {
        $numeric = (float) $amount;

        if ($numeric < 0) {
            return 'negative';
        }

        if ($numeric > 0) {
            return 'positive';
        }

        return '';
    };
    $balanceNatureClass = function ($amount) {
        $numeric = (float) $amount;

        if ($numeric < 0) {
            return 'positive';
        }

        if ($numeric > 0) {
            return 'negative';
        }

        return '';
    };
    $formatBalance = function ($amount) {
        $numeric = (float) $amount;
        $formatted = 'N' . number_format(abs($numeric), 2);

        if ($numeric === 0.0) {
            return $formatted;
        }

        return $formatted . ' ' . ($numeric < 0 ? 'Cr' : 'Dr');
    };
    $endingBalance = $balanceDebits - $balanceCredits;
@endphp

@push('styles')
<style>
    .trial-filter-card,
    .trial-report-card {
        border: 1px solid #e4ebf3;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.05);
    }

    .trial-sheet-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.2rem 1.3rem;
        border-bottom: 1px solid #ebf0f5;
        background:
            linear-gradient(180deg, #fcfdff 0%, #f7faff 100%);
    }

    .trial-sheet-title {
        font-size: 1.1rem;
        font-weight: 900;
        color: #1d3248;
        letter-spacing: 0.02em;
    }

    .trial-sheet-meta {
        color: #66788c;
        font-size: 0.84rem;
        margin-top: 0.28rem;
        line-height: 1.5;
    }

    .trial-balance-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 0.85rem;
        border-radius: 999px;
        border: 1px solid #d9e5f3;
        background: #fff;
        color: #21405f;
        font-size: 0.82rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .trial-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 1rem;
    }

    .trial-summary-card {
        border: 1px solid #e4ebf3;
        border-radius: 1.1rem;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        padding: 1rem 1.1rem;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.05);
    }

    .trial-summary-label {
        color: #738398;
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.35rem;
    }

    .trial-summary-value {
        color: #20364d;
        font-size: 1.55rem;
        font-weight: 900;
        line-height: 1.1;
    }

    .trial-summary-value.negative {
        color: #b91c1c;
    }

    .trial-summary-value.positive {
        color: #15803d;
    }

    .trial-table thead th {
        font-size: 0.72rem;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .trial-table tbody td {
        vertical-align: middle;
    }

    .trial-code {
        font-family: "Consolas", "Courier New", monospace;
        font-size: 0.84rem;
        color: #29415a;
    }

    .trial-total-row th {
        background: #f4f7fb !important;
    }

    @media (max-width: 992px) {
        .trial-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .trial-sheet-head {
            flex-direction: column;
        }
    }

    @media (max-width: 576px) {
        .trial-summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="card shadow-sm border-0 trial-filter-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('account.reports.trial-balance') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="as_of_date" class="form-label">As Of Date</label>
                <input type="date" name="as_of_date" id="as_of_date" class="form-control" value="{{ $date }}">
            </div>
            <div class="col-md-4">
                <label for="account_type" class="form-label">Account Type</label>
                <select name="account_type" id="account_type" class="form-select">
                    <option value="">All Account Types</option>
                    @foreach (['asset' => 'Asset', 'liability' => 'Liability', 'equity' => 'Equity', 'income' => 'Income', 'expense' => 'Expense'] as $value => $label)
                        <option value="{{ $value }}" {{ $accountType === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter me-1"></i> Refresh Report
                </button>
            </div>
        </form>
        <div class="d-flex gap-2 mt-3">
            <a
                href="{{ route('account.reports.trial-balance.export.excel', ['as_of_date' => $date, 'account_type' => $accountType]) }}"
                class="btn btn-success"
            >
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </a>
            <a
                href="{{ route('account.reports.trial-balance.export.pdf', ['as_of_date' => $date, 'account_type' => $accountType]) }}"
                class="btn btn-danger"
                target="_blank"
            >
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>
</div>

<div class="trial-summary-grid mb-4">
    <div class="trial-summary-card">
        <div class="trial-summary-label">Opening Debit</div>
        <div class="trial-summary-value {{ $balanceClass($openingDebits) }}">N{{ number_format($openingDebits, 2) }}</div>
    </div>
    <div class="trial-summary-card">
        <div class="trial-summary-label">Opening Credit</div>
        <div class="trial-summary-value {{ $balanceClass($openingCredits) }}">N{{ number_format($openingCredits, 2) }}</div>
    </div>
    <div class="trial-summary-card">
        <div class="trial-summary-label">Period Debit</div>
        <div class="trial-summary-value {{ $balanceClass($debits) }}">N{{ number_format($debits, 2) }}</div>
    </div>
    <div class="trial-summary-card">
        <div class="trial-summary-label">Closing Balance</div>
        <div class="trial-summary-value {{ $balanceNatureClass($endingBalance) }}">
            {{ $formatBalance($endingBalance) }}
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 trial-report-card">
    <div class="trial-sheet-head">
        <div>
            <div class="trial-sheet-title">Trial Balance Report</div>
            <div class="trial-sheet-meta">
                Reporting Date: {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}<br>
                Account Type Filter: {{ $accountType ? ucfirst($accountType) : 'All Accounts' }}
            </div>
        </div>
        <div class="trial-balance-pill">
            {{ $isBalanced ? 'Balanced Trial Balance' : 'Not Balanced' }}
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 trial-table">
            <thead class="table-light">
                <tr>
                    <th>Account Code</th>
                    <th>Account Name</th>
                    <th>Type</th>
                    <th>Branch</th>
                    <th class="text-end">Opening Balance</th>
                    <th class="text-end">Debit</th>
                    <th class="text-end">Credit</th>
                    <th class="text-end">Closing Balance</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><span class="trial-code">{{ $row->account_code }}</span></td>
                        <td class="fw-semibold">{{ $row->account_name }}</td>
                        <td class="text-capitalize">{{ $row->account_type }}</td>
                        <td>{{ $row->branch_name }}</td>
                        <td class="text-end fw-semibold {{ $balanceNatureClass($row->opening_balance) === 'positive' ? 'text-success' : ($balanceNatureClass($row->opening_balance) === 'negative' ? 'text-danger' : '') }}">
                            {{ $formatBalance($row->opening_balance) }}
                        </td>
                        <td class="text-end fw-semibold {{ $row->debit < 0 ? 'text-danger' : ($row->debit > 0 ? 'text-success' : '') }}">
                            N{{ number_format($row->debit, 2) }}
                        </td>
                        <td class="text-end fw-semibold {{ $row->credit < 0 ? 'text-danger' : ($row->credit > 0 ? 'text-success' : '') }}">
                            N{{ number_format($row->credit, 2) }}
                        </td>
                        <td class="text-end fw-semibold {{ $balanceNatureClass($row->final_balance) === 'positive' ? 'text-success' : ($balanceNatureClass($row->final_balance) === 'negative' ? 'text-danger' : '') }}">
                            {{ $formatBalance($row->final_balance) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">No posted journal balances found for this report date.</td>
                    </tr>
                @endforelse
            </tbody>
            @if($rows->isNotEmpty())
                <tfoot class="trial-total-row">
                    <tr>
                        <th colspan="4">Total</th>
                        <th class="text-end {{ $balanceNatureClass($openingDebits - $openingCredits) === 'positive' ? 'text-success' : ($balanceNatureClass($openingDebits - $openingCredits) === 'negative' ? 'text-danger' : '') }}">
                            {{ $formatBalance($openingDebits - $openingCredits) }}
                        </th>
                        <th class="text-end {{ $debits < 0 ? 'text-danger' : ($debits > 0 ? 'text-success' : '') }}">N{{ number_format($debits, 2) }}</th>
                        <th class="text-end {{ $credits < 0 ? 'text-danger' : ($credits > 0 ? 'text-success' : '') }}">N{{ number_format($credits, 2) }}</th>
                        <th class="text-end {{ $balanceNatureClass($endingBalance) === 'positive' ? 'text-success' : ($balanceNatureClass($endingBalance) === 'negative' ? 'text-danger' : '') }}">
                            {{ $formatBalance($endingBalance) }}
                        </th>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
