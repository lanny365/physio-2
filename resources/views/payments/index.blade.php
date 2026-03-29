@extends('layouts.app')

@section('title', 'Payments')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-history"></i> Payment History</h1>
        <p class="text-muted">Transaction history and payment records</p>
    </div>
    @if (auth()->user()->isCashier() || auth()->user()->isAdmin())
    <a href="{{ route('payments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Payment
    </a>
    @endif
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row mb-3">
    <div class="col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-money-bill-wave text-lg"></i>
                <h6 class="text-muted mb-1">Total Income</h6>
                <div class="h3">₦{{ number_format($totalIncome, 0) }}</div>
                <small class="text-muted">All payments received</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-coins text-lg"></i>
                <h6 class="text-muted mb-1">Today's Income</h6>
                <div class="h3">₦{{ number_format($todayIncome, 0) }}</div>
                <small class="text-muted">{{ $todayCount }} payments</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-credit-card text-lg"></i>
                <h6 class="text-muted mb-1">Bank In</h6>
                <div class="h3">₦{{ number_format($bankIncome, 0) }}</div>
                <small class="text-muted">Bank transfers</small>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-cash-register text-lg"></i>
                <h6 class="text-muted mb-1">Cash In</h6>
                <div class="h3">₦{{ number_format($cashIncome, 0) }}</div>
                <small class="text-muted">Cash payments</small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <form method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search patient..." value="{{ request('search') }}">
                    <select name="method" class="form-select form-select-sm" style="width: auto;">
                        <option value="">All Methods</option>
                        <option value="cash" {{ request('method') == 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="bank_transfer" {{ request('method') == 'bank_transfer' ? 'selected' : '' }}>Bank</option>
                        <option value="cheque" {{ request('method') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </form>
            </div>
            <div class="col-md-6 text-end">
                <span class="badge bg-info">{{ $payments->total() }} Payments</span>
            </div>
        </div>
    </div>

    @if ($payments->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th><i class="fas fa-user"></i> Patient</th>
                    <th><i class="fas fa-calendar"></i> Date</th>
                    <th><i class="fas fa-credit-card"></i> Method</th>
                    <th><i class="fas fa-money-bill"></i> Amount</th>
                    <th><i class="fas fa-user-tie"></i> Received By</th>
                    <th><i class="fas fa-cogs"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($payments as $payment)
                <tr>
                    <td>
                        <strong>{{ $payment->patient->name }}</strong>
                        <br>
                        <small class="text-muted">{{ $payment->patient->card_number }}</small>
                    </td>
                    <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                    <td>
                        @if ($payment->method == 'cash')
                            <span class="badge bg-success"><i class="fas fa-money-bill"></i> Cash</span>
                        @elseif ($payment->method == 'bank_transfer')
                            <span class="badge bg-info"><i class="fas fa-bank"></i> Bank</span>
                        @else
                            <span class="badge bg-warning"><i class="fas fa-check-square"></i> Cheque</span>
                        @endif
                    </td>
                    <td>
                        <strong>₦{{ number_format($payment->amount, 0) }}</strong>
                    </td>
                    <td>{{ $payment->user->name }}</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#paymentModal{{ $payment->id }}" title="View">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>

                        <!-- Payment Details Modal -->
                        <div class="modal fade" id="paymentModal{{ $payment->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Payment Details - {{ $payment->created_at->format('d M Y') }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-2">
                                            <strong>Patient:</strong> {{ $payment->patient->name }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Amount:</strong> ₦{{ number_format($payment->amount, 0) }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Method:</strong> {{ ucfirst(str_replace('_', ' ', $payment->method)) }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Received By:</strong> {{ $payment->user->name }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Date:</strong> {{ $payment->created_at->format('d M Y H:i:s') }}
                                        </div>
                                        @if ($payment->description)
                                        <div class="mb-2">
                                            <strong>Description:</strong> {{ $payment->description }}
                                        </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $payments->links() }}
    </div>
    @else
    <div class="card-body text-center py-5">
        <i class="fas fa-inbox" style="font-size: 3rem; color: #ddd;"></i>
        <p class="mt-3 text-muted">No payments found</p>
    </div>
    @endif
</div>
@endsection
