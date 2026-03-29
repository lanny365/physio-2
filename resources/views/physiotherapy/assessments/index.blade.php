@extends('layouts.app')

@section('title', 'Physiotherapy Assessments')

@php
    $patientCollection = $patients->getCollection();
    $completedCount = $patientCollection->filter(fn ($patient) => !is_null($patient->physiotherapyAssessment))->count();
    $pendingCount = $patientCollection->count() - $completedCount;
@endphp

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-notes-medical"></i> Physiotherapy Assessments</h1>
        <p class="text-muted mb-0">Review patients and create or update their physiotherapy assessment records.</p>
    </div>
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
                <div class="small text-muted text-uppercase">Completed</div>
                <div class="h3 mb-0 text-success">{{ $completedCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="small text-muted text-uppercase">Pending</div>
                <div class="h3 mb-0 text-warning">{{ $pendingCount }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-10">
                <label class="form-label">Search Patient</label>
                <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Search by patient name or card number">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>
        </form>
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
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $patient)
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
                        <td>
                            @if($patient->physiotherapyAssessment)
                                <span class="badge bg-success">Completed</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                @if($patient->physiotherapyAssessment)
                                    <a href="{{ route('physiotherapy.assessments.edit', $patient) }}" class="btn btn-outline-primary" title="Edit Assessment">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @else
                                    <a href="{{ route('physiotherapy.assessments.create', $patient) }}" class="btn btn-primary" title="New Assessment">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fas fa-inbox"></i> No patients found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($patients->hasPages())
    <nav aria-label="Physiotherapy assessment pagination" class="mt-4">
        {{ $patients->links('pagination::bootstrap-5') }}
    </nav>
@endif
@endsection
