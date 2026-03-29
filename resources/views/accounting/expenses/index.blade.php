@extends('layouts.app')

@section('title', 'Expenses')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-receipt"></i> Expenses</h1>
        <p class="text-muted mb-0">Recorded operational expenses.</p>
    </div>
    <a href="{{ route('account.expenses.create') }}" class="btn btn-primary">New Expense</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Amount</th>
                    <th>Method</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $expense)
                    <tr>
                        <td>{{ $expense->expense_date->format('M d, Y') }}</td>
                        <td>{{ $expense->expense_name }}</td>
                        <td>{{ $expense->category }}</td>
                        <td>N{{ number_format($expense->amount, 2) }}</td>
                        <td>{{ ucfirst($expense->payment_method) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted text-center py-4">No expenses yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
