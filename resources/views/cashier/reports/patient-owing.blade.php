@extends('layouts.app')

@section('title', 'Patients Owing')

@section('content')
<div class="page-header mb-4">
    <h1><i class="fas fa-exclamation-circle"></i> Patients Owing</h1>
    <p class="text-muted">Active patients with outstanding balances</p>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Card Number</th>
                    <th>Phone</th>
                    <th>Amount Owed</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $patient)
                    <tr>
                        <td>{{ $patient->patient_name }}</td>
                        <td>{{ $patient->card_number }}</td>
                        <td>{{ $patient->phone_number ?? '-' }}</td>
                        <td>{{ number_format($patient->owedAmount(), 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">No patients with outstanding balances.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
