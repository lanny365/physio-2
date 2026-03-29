@extends('layouts.app')

@section('title', 'Revenue Report')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-money-bill-wave"></i> Revenue Report</h1>
        <p class="text-muted">Payment received and income analysis</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="fas fa-print"></i> Print
    </button>
</div>

<div class="row mb-3">
    <div class="col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-money-bill text-lg"></i>
                <h6 class="text-muted mb-1">Total Revenue</h6>
                <div class="h3">{{ number_format($totalRevenue, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-coins text-lg"></i>
                <h6 class="text-muted mb-1">Cash Received</h6>
                <div class="h3">{{ number_format($cashRevenue, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-university text-lg"></i>
                <h6 class="text-muted mb-1">Bank Transfer</h6>
                <div class="h3">{{ number_format($bankRevenue, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-check-square text-lg"></i>
                <h6 class="text-muted mb-1">Cheque</h6>
                <div class="h3">{{ number_format($chequeRevenue, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Revenue by Payment Method</div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><i class="fas fa-money-bill"></i> Cash</td>
                            <td>{{ number_format($cashRevenue, 2) }}</td>
                            <td>{{ $totalRevenue > 0 ? round(($cashRevenue / $totalRevenue) * 100) : 0 }}%</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-university"></i> Bank Transfer</td>
                            <td>{{ number_format($bankRevenue, 2) }}</td>
                            <td>{{ $totalRevenue > 0 ? round(($bankRevenue / $totalRevenue) * 100) : 0 }}%</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-check-square"></i> Cheque</td>
                            <td>{{ number_format($chequeRevenue, 2) }}</td>
                            <td>{{ $totalRevenue > 0 ? round(($chequeRevenue / $totalRevenue) * 100) : 0 }}%</td>
                        </tr>
                        <tr class="table-active">
                            <td><strong>Total</strong></td>
                            <td><strong>{{ number_format($totalRevenue, 2) }}</strong></td>
                            <td><strong>100%</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Daily Revenue Summary</div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Transactions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dailyRevenue as $day => $amount)
                            <tr>
                                <td>{{ $day }}</td>
                                <td>{{ number_format($amount['total'], 2) }}</td>
                                <td>{{ $amount['count'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">No payment activity in this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Recent Payments</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Patient</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Received By</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentPayments as $payment)
                    <tr>
                        <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $payment->patient->patient_name ?? 'N/A' }}</td>
                        <td>{{ number_format($payment->amount, 2) }}</td>
                        <td>
                            @if ($payment->payment_type === 'cash')
                                <span class="badge bg-success">Cash</span>
                            @elseif ($payment->payment_type === 'bank_transfer')
                                <span class="badge bg-info">Bank</span>
                            @else
                                <span class="badge bg-warning">Cheque</span>
                            @endif
                        </td>
                        <td>{{ $payment->cashier->name ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">No payments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $payments->withQueryString()->links() }}
</div>
@endsection
