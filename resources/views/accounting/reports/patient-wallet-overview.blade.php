@extends('layouts.app')

@section('title', 'Patient Wallet Overview')

@php
    $pageTitle = 'Patient Wallet Overview';
    $pageSubtitle = ($balanceFilter ?? 'all') === 'negative'
        ? 'Patients currently owing or running negative wallet balances.'
        : 'Standard wallet dashboard showing patient funding position, withdrawals, and available balance.';
    $pageIcon = 'fas fa-wallet';

    $patientCollection = $patients->getCollection();
    $totalPatients = $patients->total();
    $totalDeposits = $patientCollection->sum(fn ($patient) => $patient->walletDepositedAmount());
    $totalWithdrawals = $patientCollection->sum(fn ($patient) => $patient->accruedDebitAmount());
    $totalBalance = $patientCollection->sum(fn ($patient) => $patient->walletNetBalance());
    $negativeWallets = $patientCollection->filter(fn ($patient) => $patient->walletNetBalance() < 0)->count();
@endphp

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Patients Listed</div>
                <div class="display-6 fw-bold">{{ number_format($totalPatients) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Total Deposit</div>
                <div class="display-6 fw-bold text-success">N{{ number_format($totalDeposits, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Total Withdrawal</div>
                <div class="display-6 fw-bold text-danger">N{{ number_format($totalWithdrawals, 2) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="small text-uppercase text-muted">Negative Wallets</div>
                <div class="display-6 fw-bold {{ $negativeWallets > 0 ? 'text-danger' : 'text-success' }}">{{ $negativeWallets }}</div>
                <div class="small text-muted mt-2">Net balance: N{{ number_format($totalBalance, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h5 class="mb-1">Wallet Search</h5>
                <p class="text-muted mb-0">Search patient wallets by patient name or card number.</p>
            </div>
            <a href="{{ route('account.reports.patient-ledger') }}" class="btn btn-outline-primary">
                <i class="fas fa-book-open me-1"></i> Open Patient Ledger
            </a>
        </div>

        <form method="GET" action="{{ route('account.reports.patient-wallets') }}" class="row g-3 align-items-end">
            <div class="col-md-8">
                <label class="form-label">Search Patient</label>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    value="{{ $search }}"
                    placeholder="Type patient name or card number"
                >
            </div>
            <div class="col-md-2">
                <label class="form-label">Balance View</label>
                <select name="balance" class="form-select">
                    <option value="all" {{ ($balanceFilter ?? 'all') === 'all' ? 'selected' : '' }}>All Wallets</option>
                    <option value="negative" {{ ($balanceFilter ?? 'all') === 'negative' ? 'selected' : '' }}>Negative Only</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Search
                </button>
                <a href="{{ route('account.reports.patient-wallets') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Wallet Profile</th>
                    <th class="text-end">Deposit</th>
                    <th class="text-end">Withdrawal</th>
                    <th class="text-end">Balance</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $patient)
                    @php
                        $deposit = $patient->walletDepositedAmount();
                        $withdrawal = $patient->accruedDebitAmount();
                        $balance = $patient->walletNetBalance();
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $patient->patient_name }}</div>
                            <div class="text-muted small">{{ $patient->card_number ?: 'No card number' }}</div>
                        </td>
                        <td>
                            <div class="small"><span class="text-muted">Branch:</span> {{ $patient->branch->branch_name ?? 'Central Office' }}</div>
                            <div class="small"><span class="text-muted">Type:</span> {{ strtoupper(str_replace('_', '-', $patient->patient_type)) }}</div>
                            <div class="small"><span class="text-muted">Phone:</span> {{ $patient->phone_number ?: '-' }}</div>
                        </td>
                        <td class="text-end text-success fw-semibold">N{{ number_format($deposit, 2) }}</td>
                        <td class="text-end text-danger fw-semibold">N{{ number_format($withdrawal, 2) }}</td>
                        <td class="text-end fw-bold {{ $balance < 0 ? 'text-danger' : 'text-success' }}">
                            {{ $balance < 0 ? '-N' . number_format(abs($balance), 2) : 'N' . number_format($balance, 2) }}
                        </td>
                        <td>
                            <span class="badge {{ $balance < 0 ? 'bg-danger' : 'bg-success' }}">
                                {{ $balance < 0 ? 'Needs Funding' : 'Healthy Wallet' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('account.reports.patient-ledger', ['search' => $patient->card_number ?: $patient->patient_name]) }}" class="btn btn-sm btn-outline-dark">
                                <i class="fas fa-eye me-1"></i> View Wallet
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            {{ ($balanceFilter ?? 'all') === 'negative' ? 'No patients are currently owing.' : 'No patients matched your search.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $patients->withQueryString()->links('pagination::bootstrap-5') }}
</div>
@endsection
