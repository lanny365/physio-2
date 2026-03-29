@extends('layouts.app')

@section('title', 'Create Budget')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-wallet"></i> Create Budget</h1>
        <p class="text-muted mb-0">Set a budget period and compare it later with posted expenses.</p>
    </div>
    <a href="{{ route('account.budgets.index') }}" class="btn btn-outline-secondary">Back to Budgets</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('account.budgets.store') }}" method="POST" class="row g-3">
            @csrf

            @unless(auth()->user()->branch_id && !auth()->user()->isSuperAdmin() && !auth()->user()->isAdmin())
                <div class="col-md-6">
                    <label class="form-label">Branch</label>
                    <select name="branch_id" class="form-select">
                        <option value="">Central / Shared</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>{{ $branch->branch_name }}</option>
                        @endforeach
                    </select>
                </div>
            @endunless

            <div class="col-md-6">
                <label class="form-label">GL Account</label>
                <select name="gl_account_id" class="form-select">
                    <option value="">Optional</option>
                    @foreach($glAccounts as $account)
                        <option value="{{ $account->id }}" @selected(old('gl_account_id') == $account->id)>{{ $account->account_code }} - {{ $account->account_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Budget Name</label>
                <input type="text" name="budget_name" class="form-control" value="{{ old('budget_name') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Category</label>
                <input list="budget-categories" name="category" class="form-control" value="{{ old('category') }}" required>
                <datalist id="budget-categories">
                    @foreach($categories as $category)
                        <option value="{{ $category }}"></option>
                    @endforeach
                </datalist>
            </div>

            <div class="col-md-4">
                <label class="form-label">Budget Amount</label>
                <input type="number" step="0.01" min="0.01" name="amount" class="form-control" value="{{ old('amount') }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Period Start</label>
                <input type="date" name="period_start" class="form-control" value="{{ old('period_start', now()->startOfMonth()->toDateString()) }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Period End</label>
                <input type="date" name="period_end" class="form-control" value="{{ old('period_end', now()->endOfMonth()->toDateString()) }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                    <option value="draft" @selected(old('status') === 'draft')>Draft</option>
                    <option value="closed" @selected(old('status') === 'closed')>Closed</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="4">{{ old('notes') }}</textarea>
            </div>

            <div class="col-12 d-flex gap-2 pt-2">
                <button type="submit" class="btn btn-primary">Save Budget</button>
                <a href="{{ route('account.budgets.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
