@extends('layouts.app')

@section('title', 'Patient Management - Physio Fit')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-user-injured"></i> Patient Management</h1>
        <p class="text-muted mb-0">View and manage registered patients for your branch.</p>
    </div>
    <a href="{{ route('care.patients.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus"></i> Register Patient
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="small text-muted text-uppercase">Patients Listed</div>
                <div class="h3 mb-0">{{ $patients->total() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="small text-muted text-uppercase">Current Page</div>
                <div class="h3 mb-0">{{ $patients->currentPage() }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="small text-muted text-uppercase">Per Page</div>
                <div class="h3 mb-0">{{ $patients->perPage() }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Branch</th>
                    <th>Type</th>
                    <th>Contact</th>
                    <th>Diagnosis</th>
                    <th>Wallet Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $patient)
                    @php($owedAmount = $patient->owedAmount())
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $patient->patient_name }}</div>
                            <div class="text-muted small">{{ $patient->card_number ?: 'No card number' }}</div>
                        </td>
                        <td>{{ $patient->branch->branch_name ?? 'Central Office' }}</td>
                        <td>
                            <span class="badge bg-info">
                                {{ strtoupper(str_replace('_', '-', $patient->patient_type)) }}
                            </span>
                        </td>
                        <td>
                            <div>{{ $patient->phone_number ?: '-' }}</div>
                            <div class="text-muted small">{{ $patient->email ?: 'No email' }}</div>
                        </td>
                        <td>{{ $patient->diagnosis ?: '-' }}</td>
                        <td>
                            <div class="fw-semibold {{ $owedAmount > 0 ? 'text-danger' : 'text-success' }}">
                                N{{ number_format($owedAmount, 2) }}
                            </div>
                            <div class="small text-muted">
                                {{ $owedAmount > 0 ? 'Outstanding balance' : 'No amount owed' }}
                            </div>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('care.patients.show', $patient) }}" class="btn btn-outline-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('care.patients.edit', $patient) }}" class="btn btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="fas fa-inbox"></i> No patients found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($patients->hasPages())
    <nav aria-label="Patient pagination" class="mt-4">
        {{ $patients->links('pagination::bootstrap-5') }}
    </nav>
@endif
@endsection
