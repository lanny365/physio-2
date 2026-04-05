<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profit & Loss PDF</title>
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

        .negative {
            color: #b91c1c;
        }

        .positive {
            color: #15803d;
        }

        h2 {
            font-size: 16px;
            margin: 18px 0 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 16px;
        }

        th, td {
            border: 1px solid #d1d5db;
            padding: 8px;
            vertical-align: top;
        }

        th {
            background: #f3f4f6;
            text-align: left;
        }

        .text-end {
            text-align: right;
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
    <div class="header">
        <h1>Profit & Loss</h1>
        <div class="meta">From {{ \Carbon\Carbon::parse($startDate)->format('F d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('F d, Y') }}</div>
        <div class="meta">Report Scope: {{ $scopeLabel ?? 'Current Scope' }}</div>
    </div>

    <div class="summary">
        <div class="summary-row">
            <div class="summary-cell">
                <span class="summary-label">Total Income</span>
                <span class="summary-value positive">N{{ number_format($income, 2) }}</span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Other Income</span>
                <span class="summary-value positive">N{{ number_format($otherIncome ?? 0, 2) }}</span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Total Expenses</span>
                <span class="summary-value negative">N{{ number_format($expenses, 2) }}</span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Net Profit</span>
                <span class="summary-value {{ $netProfit >= 0 ? 'positive' : 'negative' }}">
                    {{ $netProfit >= 0 ? 'N' . number_format($netProfit, 2) : '-N' . number_format(abs($netProfit), 2) }}
                </span>
            </div>
        </div>
    </div>

    <h2>Income Breakdown</h2>
    <table>
        <thead>
            <tr>
                <th>Income Line</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($incomeBreakdown as $line)
                <tr>
                    <td>{{ $line->label }}</td>
                    <td class="text-end">N{{ number_format($line->total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">No income lines found in this period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Expense Breakdown</h2>
    <table>
        <thead>
            <tr>
                <th>Expense Category</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expensesByCategory as $category)
                <tr>
                    <td>{{ $category->category }}</td>
                    <td class="text-end">N{{ number_format($category->total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">No expense categories found in this period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($branchPerformance->isNotEmpty())
        <h2>Branch Performance</h2>
        <table>
            <thead>
                <tr>
                    <th>Branch Office</th>
                    <th class="text-end">Income</th>
                    <th class="text-end">Expenses</th>
                    <th class="text-end">Net Profit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($branchPerformance as $branch)
                    <tr>
                        <td>{{ $branch->branch_name }}</td>
                        <td class="text-end positive">N{{ number_format($branch->income, 2) }}</td>
                        <td class="text-end negative">N{{ number_format($branch->expenses, 2) }}</td>
                        <td class="text-end {{ $branch->net_profit >= 0 ? 'positive' : 'negative' }}">
                            {{ $branch->net_profit >= 0 ? 'N' . number_format($branch->net_profit, 2) : '-N' . number_format(abs($branch->net_profit), 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Credit Detail</h2>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Reference</th>
                <th>Income Line</th>
                <th>Description</th>
                <th class="text-end">Credit</th>
            </tr>
        </thead>
        <tbody>
            @forelse($incomeDetails as $detail)
                <tr>
                    <td>{{ $detail->entry_date?->format('M d, Y') }}</td>
                    <td>{{ $detail->reference }}</td>
                    <td>{{ $detail->line_name }}</td>
                    <td>{{ $detail->description }}</td>
                    <td class="text-end">N{{ number_format($detail->credit, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No income credit details found in this period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-note">
        Generated from Physio Fit profit and loss report.
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
