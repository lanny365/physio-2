<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trial Balance PDF</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1f2937;
            margin: 14px 16px;
        }

        .header {
            margin-bottom: 12px;
        }

        .header h1 {
            margin: 0 0 4px;
            font-size: 15px;
        }

        .meta {
            color: #6b7280;
            font-size: 10px;
            margin-bottom: 2px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .summary td {
            border: 1px solid #d1d5db;
            padding: 6px 8px;
            vertical-align: top;
            width: 33.33%;
        }

        .summary-label {
            display: block;
            font-size: 8px;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .summary-line {
            font-size: 10px;
            margin-bottom: 2px;
        }

        .debit {
            color: #b91c1c;
        }

        .credit {
            color: #15803d;
        }

        table.report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            margin-bottom: 12px;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #d1d5db;
            padding: 4px 5px;
            vertical-align: top;
        }

        .report-table th {
            background: #f3f4f6;
            text-align: center;
            font-size: 8px;
            text-transform: uppercase;
        }

        .text-end {
            text-align: right;
        }

        .group-row td {
            background: #f8fafc;
        }

        .detail-cell {
            padding-left: 12px !important;
        }

        .footer-note {
            font-size: 8px;
            color: #6b7280;
        }

        @media print {
            body {
                margin: 8mm;
            }
        }
    </style>
</head>
<body>
@php
    $isConsolidated = $isConsolidated ?? (($scope ?? 'consolidated') === 'consolidated');
    $formatAmount = fn ($amount) => 'N' . number_format((float) $amount, 2);
    $formatNetBalance = function ($amount) use ($formatAmount) {
        $amount = (float) $amount;

        if ($amount > 0) {
            return '<span class="debit">' . $formatAmount($amount) . ' Dr</span>';
        }

        if ($amount < 0) {
            return '<span class="credit">' . $formatAmount(abs($amount)) . ' Cr</span>';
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

    <div class="header">
        <h1>Trial Balance</h1>
        <div class="meta">Date: {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</div>
        <div class="meta">Scope: {{ $scopeLabel ?? 'Current Scope' }}</div>
        <div class="meta">Account Type: {{ $accountType ? ucfirst($accountType) : 'All Accounts' }} | Status: {{ $isBalanced ? 'Balanced' : 'Out of Balance' }}</div>
    </div>

    <table class="summary">
        <tr>
            <td>
                <span class="summary-label">Opening Balance</span>
                <div class="summary-line debit">Debit: {{ $formatAmount($openingDebits) }}</div>
                <div class="summary-line credit">Credit: {{ $formatAmount($openingCredits) }}</div>
            </td>
            <td>
                <span class="summary-label">Period Movement</span>
                <div class="summary-line debit">Debit: {{ $formatAmount($debits) }}</div>
                <div class="summary-line credit">Credit: {{ $formatAmount($credits) }}</div>
            </td>
            <td>
                <span class="summary-label">Closing Balance</span>
                <div class="summary-line debit">Debit: {{ $formatAmount($balanceDebits) }}</div>
                <div class="summary-line credit">Credit: {{ $formatAmount($balanceCredits) }}</div>
            </td>
        </tr>
    </table>

    @if($branchSnapshots->isNotEmpty())
        <table class="report-table">
            <thead>
                <tr>
                    <th>Branch Office</th>
                    <th>Opening Balance</th>
                    <th>Movement Dr</th>
                    <th>Movement Cr</th>
                    <th>Closing Balance</th>
                </tr>
            </thead>
            <tbody>
                @foreach($branchSnapshots as $snapshot)
                    <tr>
                        <td>{{ $snapshot->branch_name }}</td>
                        <td class="text-end">{!! $formatNetBalance($snapshot->opening_debit - $snapshot->opening_credit) !!}</td>
                        <td class="text-end debit">{{ $formatAmount($snapshot->debit) }}</td>
                        <td class="text-end credit">{{ $formatAmount($snapshot->credit) }}</td>
                        <td class="text-end">{!! $formatNetBalance($snapshot->closing_debit - $snapshot->closing_credit) !!}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <table class="report-table">
        <thead>
            <tr>
                <th>Account Name</th>
                <th>Opening Balance</th>
                <th>Dr</th>
                <th>Cr</th>
                <th>Closing Balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($trialGroups as $groupRows)
                @php
                    $groupLead = $groupRows->first();
                    $hasDetailRows = $groupRows->contains(fn ($item) => filled($item->detail_account_code));
                @endphp
                @if($groupLead->sub_account_code)
                    <tr class="group-row">
                        <td colspan="5">
                            <strong>{{ $groupLead->sub_account_name }}</strong><br>
                            <span class="meta">{{ $groupLead->sub_account_code }} | {{ ucfirst($groupLead->account_type) }} | {{ $groupLead->branch_name }}{{ $groupLead->branch_code ? ' | ' . $groupLead->branch_code : '' }}</span>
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
                        <td class="{{ $showAsDetailRow ? 'detail-cell' : '' }}">
                            @if($showAsDetailRow)
                                <span style="font-size: 7px; color: #6b7280;">{{ $row->detail_account_name }}</span><br>
                            @else
                                <strong>{{ $row->detail_account_name ?: $row->account_name }}</strong><br>
                            @endif
                            <span class="meta">{{ $row->detail_account_code ?: $row->account_code }} | {{ ucfirst($row->account_type) }} | {{ $row->branch_name }}{{ $row->branch_code ? ' | ' . $row->branch_code : '' }}</span>
                        </td>
                        <td class="text-end">{!! $formatNetBalance($row->opening_balance) !!}</td>
                        <td class="text-end debit">{{ $row->debit > 0 ? $formatAmount($row->debit) : '-' }}</td>
                        <td class="text-end credit">{{ $row->credit > 0 ? $formatAmount($row->credit) : '-' }}</td>
                        <td class="text-end">{!! $formatNetBalance($row->final_balance) !!}</td>
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="5" class="text-end">No posted journal balances found for this report date.</td>
                </tr>
            @endforelse
        </tbody>
        @if($rows->isNotEmpty())
            <tfoot>
                <tr>
                    <th>Grand Total</th>
                    <th class="text-end">
                        <span class="debit">{{ $formatAmount($openingDebits) }} Dr</span> /
                        <span class="credit">{{ $formatAmount($openingCredits) }} Cr</span>
                    </th>
                    <th class="text-end debit">{{ $formatAmount($debits) }}</th>
                    <th class="text-end credit">{{ $formatAmount($credits) }}</th>
                    <th class="text-end">
                        <span class="debit">{{ $formatAmount($balanceDebits) }} Dr</span> /
                        <span class="credit">{{ $formatAmount($balanceCredits) }} Cr</span>
                    </th>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer-note">
        Generated from {{ config('app.name', 'Physio Fit') }} trial balance report.
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
