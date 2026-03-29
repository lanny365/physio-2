@extends('layouts.app')

@section('title', 'Patient Report')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-notes-medical"></i> Patient Report</h1>
        <p class="text-muted">Search and review registered patients by date, card number, or phone number</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="fas fa-print"></i> Print
    </button>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Patient name, card number, or phone">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient Name</th>
                    <th>Card Number</th>
                    <th>Phone</th>
                    <th>Patient Type</th>
                    <th>Diagnosis</th>
                    <th>Date Opened</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $patient)
                    <tr>
                        <td>{{ $patient->patient_name }}</td>
                        <td>{{ $patient->card_number ?: '-' }}</td>
                        <td>{{ $patient->phone_number ?: '-' }}</td>
                        <td>{{ strtoupper(str_replace('_', '-', $patient->patient_type)) }}</td>
                        <td>{{ $patient->diagnosis ?: '-' }}</td>
                        <td>{{ optional($patient->date_opened)->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No patients found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $patients->withQueryString()->links() }}
</div>
@endsection
