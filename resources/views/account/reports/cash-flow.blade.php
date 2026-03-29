@extends('layouts.app')

@section('title', 'Cash Flow')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-money-bill-wave"></i> Cash Flow</h1>
        <p class="text-muted mb-0">From {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Cash Inflows</h6><div class="h4">N{{ number_format($cashInflows, 2) }}</div></div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Cash Outflows</h6><div class="h4">N{{ number_format($cashOutflows, 2) }}</div></div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Net Cash Flow</h6><div class="h4 {{ $netCashFlow >= 0 ? 'text-success' : 'text-danger' }}">N{{ number_format($netCashFlow, 2) }}</div></div></div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Inflow</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dailyFlow as $flow)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($flow->date)->format('M d, Y') }}</td>
                        <td>N{{ number_format($flow->inflow, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center text-muted py-4">No cash flow records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
