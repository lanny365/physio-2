@extends('layouts.app')

@section('title', 'Payment Report')

@section('content')
<div class="page-header mb-4">
    <h1><i class="fas fa-file-invoice-dollar"></i> Payment Report</h1>
    <p class="text-muted">Cashier payment history and totals</p>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="h5 mb-0">Total Amount: {{ number_format($totalAmount, 2) }}</div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Reference</th>
                    <th>Patient</th>
                    <th>Billing</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Cashier</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>{{ $payment->created_at?->format('M d, Y H:i') }}</td>
                        <td>
                            <span class="fw-semibold">{{ $payment->payment_reference ?: '-' }}</span>
                        </td>
                        <td>{{ $payment->patient->patient_name ?? 'N/A' }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $payment->billing_category)) }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_type)) }}</td>
                        <td>{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->cashier->name ?? 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">No payments found.</td>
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
