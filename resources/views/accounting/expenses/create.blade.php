@extends('layouts.app')

@section('title', 'Create Expense')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">Record Expense</div>
            <div class="card-body">
                <form action="{{ route('account.expenses.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Expense Name</label><input type="text" name="expense_name" class="form-control" value="{{ old('expense_name') }}" required></div>
                        <div class="col-md-6"><label class="form-label">Category</label><input type="text" name="category" class="form-control" value="{{ old('category') }}" required></div>
                        <div class="col-md-6"><label class="form-label">Amount</label><input type="number" step="0.01" min="0.01" name="amount" class="form-control" value="{{ old('amount') }}" required></div>
                        <div class="col-md-6"><label class="form-label">Expense Date</label><input type="date" name="expense_date" class="form-control" value="{{ old('expense_date', now()->toDateString()) }}" required></div>
                        <div class="col-md-6"><label class="form-label">Payment Method</label><select name="payment_method" class="form-select" required><option value="cash">Cash</option><option value="bank">Bank</option><option value="check">Check</option></select></div>
                        <div class="col-md-6"><label class="form-label">GL Account</label><select name="gl_account_id" class="form-select"><option value="">Select expense GL account</option>@foreach($glAccounts as $account)<option value="{{ $account->id }}">{{ $account->account_code }} - {{ $account->account_name }}</option>@endforeach</select></div>
                        <div class="col-md-6"><label class="form-label">Reference Number</label><input type="text" name="reference_number" class="form-control" value="{{ old('reference_number') }}"></div>
                        <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
                    </div>
                    <div class="d-flex gap-2 mt-4"><button class="btn btn-primary" type="submit">Record Expense</button><a href="{{ route('account.expenses.index') }}" class="btn btn-secondary">Cancel</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
