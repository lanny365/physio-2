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
            margin: 24px;
        }

        .header {
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0 0 6px;
            font-size: 24px;
        }

        .meta {
            color: #6b7280;
            font-size: 13px;
        }

        .summary {
            display: table;
            width: 100%;
            margin: 16px 0 22px;
        }

        .summary-row {
            display: table-row;
        }

        .summary-cell {
            display: table-cell;
            border: 1px solid #d1d5db;
            padding: 10px 12px;
            width: 25%;
        }

        .summary-label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .summary-value {
            font-size: 18px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 8px;
        }

        th {
            background: #f3f4f6;
            text-align: left;
        }

        .text-end {
            text-align: right;
        }

        .negative {
            color: #b91c1c;
            font-weight: bold;
        }

        .positive {
            color: #15803d;
            font-weight: bold;
        }

        .footer-note {
            margin-top: 12px;
            font-size: 11px;
            color: #6b7280;
        }

        @media print {
            body {
                margin: 12mm;
            }
        }
    </style>
</head>
<body>
    @php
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
    @endphp

    <div class="header">
        <h1>Trial Balance</h1>
        <div class="meta">As of {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</div>
        <div class="meta">Account Type Filter: {{ $accountType ? ucfirst($accountType) : 'All' }}</div>
    </div>

    <div class="summary">
        <div class="summary-row">
            <div class="summary-cell">
                <span class="summary-label">Opening</span>
                <span class="summary-value {{ $balanceNatureClass($openingDebits - $openingCredits) }}">{{ $formatBalance($openingDebits - $openingCredits) }}</span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Debit</span>
                <span class="summary-value {{ $balanceClass($debits) }}">N{{ number_format($debits, 2) }}</span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Credit</span>
                <span class="summary-value {{ $balanceClass($credits) }}">N{{ number_format($credits, 2) }}</span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Balance</span>
                <span class="summary-value {{ $balanceNatureClass($balanceDebits - $balanceCredits) }}">{{ $formatBalance($balanceDebits - $balanceCredits) }}</span>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Account Code</th>
                <th>Account Name</th>
                <th>Type</th>
                <th>Branch</th>
                <th class="text-end">Opening</th>
                <th class="text-end">Debit</th>
                <th class="text-end">Credit</th>
                <th class="text-end">Balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>{{ $row->account_code }}</td>
                    <td>{{ $row->account_name }}</td>
                    <td>{{ ucfirst($row->account_type) }}</td>
                    <td>{{ $row->branch_name }}</td>
                    <td class="text-end {{ $balanceNatureClass($row->opening_balance) }}">{{ $formatBalance($row->opening_balance) }}</td>
                    <td class="text-end {{ $balanceClass($row->debit) }}">N{{ number_format($row->debit, 2) }}</td>
                    <td class="text-end {{ $balanceClass($row->credit) }}">N{{ number_format($row->credit, 2) }}</td>
                    <td class="text-end {{ $balanceNatureClass($row->final_balance) }}">{{ $formatBalance($row->final_balance) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-end">No posted journal balances found for this report date.</td>
                </tr>
            @endforelse
        </tbody>
        @if($rows->isNotEmpty())
            <tfoot>
                <tr>
                    <th colspan="4">Total</th>
                    <th class="text-end {{ $balanceNatureClass($openingDebits - $openingCredits) }}">{{ $formatBalance($openingDebits - $openingCredits) }}</th>
                    <th class="text-end {{ $balanceClass($debits) }}">N{{ number_format($debits, 2) }}</th>
                    <th class="text-end {{ $balanceClass($credits) }}">N{{ number_format($credits, 2) }}</th>
                    <th class="text-end {{ $balanceNatureClass($balanceDebits - $balanceCredits) }}">{{ $formatBalance($balanceDebits - $balanceCredits) }}</th>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer-note">
        Generated from Physio Fit trial balance report.
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
