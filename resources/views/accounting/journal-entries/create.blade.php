@extends('layouts.app')

@section('title', 'Create Journal Entry')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">Create Journal Entry</div>
            <div class="card-body">
                <form action="{{ route('account.journal.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Entry Date</label><input type="date" name="entry_date" class="form-control" value="{{ old('entry_date', now()->toDateString()) }}" required></div>
                        <div class="col-md-6"><label class="form-label">Reference</label><input type="text" name="reference" class="form-control" value="{{ old('reference') }}" required></div>
                        <div class="col-md-6"><label class="form-label">GL Account</label><select name="gl_account_id" class="form-select" required><option value="">Select GL account</option>@foreach($glAccounts as $account)<option value="{{ $account->id }}">{{ $account->account_code }} - {{ $account->account_name }}</option>@endforeach</select></div>
                        <div class="col-md-6"><label class="form-label">Account Type</label><select name="account_type" class="form-select" required><option value="asset">Asset</option><option value="liability">Liability</option><option value="equity">Equity</option><option value="income">Income</option><option value="expense">Expense</option></select></div>
                        <div class="col-md-6"><label class="form-label">Debit</label><input type="number" step="0.01" min="0" name="debit" class="form-control" value="{{ old('debit', 0) }}"></div>
                        <div class="col-md-6"><label class="form-label">Credit</label><input type="number" step="0.01" min="0" name="credit" class="form-control" value="{{ old('credit', 0) }}"></div>
                        <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3" required>{{ old('description') }}</textarea></div>
                    </div>
                    <div class="d-flex gap-2 mt-4"><button class="btn btn-primary" type="submit">Post Entry</button><a href="{{ route('account.journal.index') }}" class="btn btn-secondary">Cancel</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
