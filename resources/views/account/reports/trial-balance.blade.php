@extends('layouts.app')

@section('title', 'Trial Balance')

@php
    $isConsolidated = $isConsolidated ?? (($scope ?? 'consolidated') === 'consolidated');
    $pageTitle = 'Trial Balance';
    $pageSubtitle = 'As of ' . \Carbon\Carbon::parse($date)->format('M d, Y');
    $pageIcon = 'fas fa-balance-scale';
    $formatAmount = fn ($amount) => 'N' . number_format((float) $amount, 2);
    $formatNetBalance = function ($amount) use ($formatAmount) {
        $amount = (float) $amount;

        if ($amount > 0) {
            return '<span class="text-danger">' . $formatAmount($amount) . ' Dr</span>';
        }

        if ($amount < 0) {
            return '<span class="text-success">' . $formatAmount(abs($amount)) . ' Cr</span>';
        }

        return '-';
    };
    $trialGroups = $rows->groupBy(function ($row) use ($isConsolidated) {
        $branchSuffix = $isConsolidated ? '' : ('|' . ($row->branch_code ?: 'central'));

        if ($row->sub_account_code) {
            return 'sub:' . $row->sub_account_code . $branchSuffix;
        }

        if ($row->detail_account_code) {
            return 'detail:' . $row->detail_account_code . $branchSuffix;
        }

        return 'account:' . $row->account_code . $branchSuffix;
    });
@endphp

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('account.reports.trial-balance') }}" class="row g-3 align-items-end">
            <div class="col-lg-3">
                <label for="as_of_date" class="form-label">As Of Date</label>
                <input type="date" name="as_of_date" id="as_of_date" class="form-control" value="{{ $date }}">
            </div>
            <div class="col-lg-3">
                <label for="account_type" class="form-label">Account Type</label>
                <select name="account_type" id="account_type" class="form-select">
                    <option value="">All Account Types</option>
                    @foreach (['asset' => 'Asset', 'liability' => 'Liability', 'equity' => 'Equity', 'income' => 'Income', 'expense' => 'Expense'] as $value => $label)
                        <option value="{{ $value }}" {{ $accountType === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2">
                <label for="scope" class="form-label">Report Scope</label>
                @if($canSwitchScope)
                    <select name="scope" id="scope" class="form-select" onchange="this.form.submit()">
                        <option value="consolidated" {{ $scope === 'consolidated' ? 'selected' : '' }}>Consolidated</option>
                        <option value="branch" {{ $scope === 'branch' ? 'selected' : '' }}>Branch Office</option>
                    </select>
                @else
                    <input type="text" class="form-control" value="{{ $scopeLabel }}" readonly>
                    <input type="hidden" name="scope" value="branch">
                @endif
            </div>
            <div class="col-lg-2">
                <label for="branch_id" class="form-label">Branch Office</label>
                <select name="branch_id" id="branch_id" class="form-select" {{ $scope !== 'branch' ? 'disabled' : '' }}>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ (int) $selectedBranchId === (int) $branch->id ? 'selected' : '' }}>{{ $branch->branch_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 d-grid">
                <button type="submit" class="btn btn-primary">Refresh Report</button>
            </div>
        </form>
        <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="{{ route('account.reports.trial-balance.export.excel', ['as_of_date' => $date, 'account_type' => $accountType, 'scope' => $scope, 'branch_id' => $selectedBranchId]) }}" class="btn btn-success">
                Export Excel
            </a>
            <a href="{{ route('account.reports.trial-balance.export.pdf', ['as_of_date' => $date, 'account_type' => $accountType, 'scope' => $scope, 'branch_id' => $selectedBranchId]) }}" class="btn btn-danger" target="_blank">
                Export PDF
            </a>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white">
        <div class="fw-bold fs-6">Trial Balance Report</div>
        <div class="text-muted small">Reporting Date: {{ \Carbon\Carbon::parse($date)->format('F d, Y') }} | Scope: {{ $scopeLabel }} | Status: {{ $isBalanced ? 'Balanced' : 'Out of Balance' }}</div>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="border rounded p-3 h-100">
                    <div class="small text-muted text-uppercase">Opening Balance</div>
                    <div class="mt-2">Debit: <strong class="text-danger">{{ $formatAmount($openingDebits) }}</strong></div>
                    <div>Credit: <strong class="text-success">{{ $formatAmount($openingCredits) }}</strong></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3 h-100">
                    <div class="small text-muted text-uppercase">Period Movement</div>
                    <div class="mt-2">Debit: <strong class="text-danger">{{ $formatAmount($debits) }}</strong></div>
                    <div>Credit: <strong class="text-success">{{ $formatAmount($credits) }}</strong></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3 h-100">
                    <div class="small text-muted text-uppercase">Closing Balance</div>
                    <div class="mt-2">Debit: <strong class="text-danger">{{ $formatAmount($balanceDebits) }}</strong></div>
                    <div>Credit: <strong class="text-success">{{ $formatAmount($balanceCredits) }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($branchSnapshots->isNotEmpty())
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white">
            <div class="fw-bold">{{ $isConsolidated ? 'Branch Office Trial Balance Summary' : 'Branch Trial Balance Snapshot' }}</div>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Branch Office</th>
                        <th class="text-end">Opening Balance</th>
                        <th class="text-end">Movement Dr</th>
                        <th class="text-end">Movement Cr</th>
                        <th class="text-end">Closing Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($branchSnapshots as $snapshot)
                        <tr>
                            <td>{{ $snapshot->branch_name }}</td>
                            <td class="text-end">{!! $formatNetBalance($snapshot->opening_debit - $snapshot->opening_credit) !!}</td>
                            <td class="text-end text-danger">{{ $formatAmount($snapshot->debit) }}</td>
                            <td class="text-end text-success">{{ $formatAmount($snapshot->credit) }}</td>
                            <td class="text-end">{!! $formatNetBalance($snapshot->closing_debit - $snapshot->closing_credit) !!}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <div class="fw-bold">Trial Balance Details</div>
        <div class="text-muted small">{{ $scopeLabel }} | {{ number_format($rows->count()) }} Account{{ $rows->count() === 1 ? '' : 's' }}</div>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-bordered align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Account Name</th>
                    <th class="text-end">Opening Balance</th>
                    <th class="text-end">Dr</th>
                    <th class="text-end">Cr</th>
                    <th class="text-end">Closing Balance</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trialGroups as $groupRows)
                    @php
                        $groupLead = $groupRows->first();
                        $hasDetailRows = $groupRows->contains(fn ($item) => filled($item->detail_account_code));
                    @endphp
                    @if($groupLead->sub_account_code)
                        <tr class="table-light">
                            <td colspan="5">
                                <strong>{{ $groupLead->sub_account_name }}</strong>
                                <div class="text-muted small">{{ $groupLead->sub_account_code }} | {{ ucfirst($groupLead->account_type) }} | {{ $groupLead->branch_name }}{{ $groupLead->branch_code ? ' | ' . $groupLead->branch_code : '' }}</div>
                            </td>
                        </tr>
                    @endif

                    @foreach($groupRows as $row)
                        @php
                            $openingDebit = max((float) $row->opening_balance, 0);
                            $openingCredit = abs(min((float) $row->opening_balance, 0));
                            $closingDebit = max((float) $row->final_balance, 0);
                            $closingCredit = abs(min((float) $row->final_balance, 0));
                            $showAsDetailRow = $hasDetailRows && filled($row->detail_account_code);
                        @endphp
                        <tr>
                            <td class="{{ $showAsDetailRow ? 'ps-4' : '' }}">
                                <div class="{{ $showAsDetailRow ? 'fw-normal text-muted' : 'fw-semibold' }}" style="{{ $showAsDetailRow ? 'font-size: 0.72rem;' : '' }}">{{ $showAsDetailRow ? $row->detail_account_name : ($row->detail_account_name ?: $row->account_name) }}</div>
                                <div class="text-muted small">{{ $row->detail_account_code ?: $row->account_code }} | {{ ucfirst($row->account_type) }} | {{ $row->branch_name }}{{ $row->branch_code ? ' | ' . $row->branch_code : '' }}</div>
                            </td>
                            <td class="text-end">{!! $formatNetBalance($row->opening_balance) !!}</td>
                            <td class="text-end text-danger">{{ $row->debit > 0 ? $formatAmount($row->debit) : '-' }}</td>
                            <td class="text-end text-success">{{ $row->credit > 0 ? $formatAmount($row->credit) : '-' }}</td>
                            <td class="text-end">{!! $formatNetBalance($row->final_balance) !!}</td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No posted journal balances found for this report date.</td>
                    </tr>
                @endforelse
            </tbody>
            @if($rows->isNotEmpty())
                <tfoot class="table-light">
                    <tr>
                        <th>Grand Total</th>
                        <th class="text-end">
                            <span class="text-danger">{{ $formatAmount($openingDebits) }} Dr</span>
                            <span class="text-muted"> / </span>
                            <span class="text-success">{{ $formatAmount($openingCredits) }} Cr</span>
                        </th>
                        <th class="text-end text-danger">{{ $formatAmount($debits) }}</th>
                        <th class="text-end text-success">{{ $formatAmount($credits) }}</th>
                        <th class="text-end">
                            <span class="text-danger">{{ $formatAmount($balanceDebits) }} Dr</span>
                            <span class="text-muted"> / </span>
                            <span class="text-success">{{ $formatAmount($balanceCredits) }} Cr</span>
                        </th>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
