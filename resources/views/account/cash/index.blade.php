@extends('layouts.app')

@section('title', 'Cash Retrieval')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-cash-register"></i> Cash Retrieval</h1>
        <p class="text-muted mb-0">Cash payments received by cashier.</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="h5 mb-0">Total Cash Received: N{{ number_format($totalCash, 2) }}</div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Patient</th>
                    <th>Amount</th>
                    <th>Cashier</th>
                    <th>Reference</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->created_at?->format('M d, Y H:i') }}</td>
                        <td>{{ $payment->patient->patient_name ?? 'N/A' }}</td>
                        <td>N{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->cashier->name ?? 'N/A' }}</td>
                        <td>{{ $payment->payment_reference ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No cash payments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $payments->withQueryString()->links('pagination::bootstrap-5') }}
</div>
@endsection
