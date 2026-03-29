@extends('layouts.app')

@section('title', 'Budgets')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Budgeted Total</div>
                <div class="display-6 fw-bold">N{{ number_format($totals['budgeted'], 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Actual Spent</div>
                <div class="display-6 fw-bold text-danger">N{{ number_format($totals['spent'], 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Variance</div>
                <div class="display-6 fw-bold {{ $totals['variance'] < 0 ? 'text-danger' : 'text-success' }}">
                    {{ $totals['variance'] < 0 ? '-N' . number_format(abs($totals['variance']), 2) : 'N' . number_format($totals['variance'], 2) }}
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-wallet"></i> Budget Management</h1>
        <p class="text-muted mb-0">Track planned spending against posted expenses by category and period.</p>
    </div>
    <a href="{{ route('account.budgets.create') }}" class="btn btn-primary">New Budget</a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Budget</th>
                    <th>Period</th>
                    <th>Category</th>
                    <th class="text-end">Budgeted</th>
                    <th class="text-end">Actual</th>
                    <th class="text-end">Variance</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($budgets as $budget)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $budget->budget_name }}</div>
                            <div class="text-muted small">
                                {{ $budget->branch->branch_name ?? 'Central / Shared' }}
                                @if($budget->glAccount)
                                    | {{ $budget->glAccount->account_code }}
                                @endif
                            </div>
                        </td>
                        <td>{{ $budget->period_start?->format('M d, Y') }} - {{ $budget->period_end?->format('M d, Y') }}</td>
                        <td>{{ $budget->category }}</td>
                        <td class="text-end fw-semibold">N{{ number_format($budget->amount, 2) }}</td>
                        <td class="text-end text-danger fw-semibold">N{{ number_format($budget->actual_spent, 2) }}</td>
                        <td class="text-end fw-bold {{ $budget->variance < 0 ? 'text-danger' : 'text-success' }}">
                            {{ $budget->variance < 0 ? '-N' . number_format(abs($budget->variance), 2) : 'N' . number_format($budget->variance, 2) }}
                        </td>
                        <td>
                            <span class="badge {{ $budget->status === 'active' ? 'bg-success' : ($budget->status === 'draft' ? 'bg-secondary' : 'bg-dark') }}">
                                {{ ucfirst($budget->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">No budgets created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $budgets->links('pagination::bootstrap-5') }}
</div>
@endsection
