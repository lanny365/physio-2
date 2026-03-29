@extends('layouts.app')

@section('title', 'Patient Demographics')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-users"></i> Patient Demographics</h1>
        <p class="text-muted">Age and gender breakdown of registered patients</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="fas fa-print"></i> Print
    </button>
</div>

<div class="row mb-3">
    <div class="col-md-3">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Total Patients</h6><div class="h3">{{ $totalPatients }}</div></div></div>
    </div>
    <div class="col-md-3">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Male</h6><div class="h3">{{ $malePatients }}</div></div></div>
    </div>
    <div class="col-md-2">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Female</h6><div class="h3">{{ $femalePatients }}</div></div></div>
    </div>
    <div class="col-md-2">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Other</h6><div class="h3">{{ $otherPatients }}</div></div></div>
    </div>
    <div class="col-md-2">
        <div class="card"><div class="card-body"><h6 class="text-muted mb-1">Average Age</h6><div class="h3">{{ number_format((float) $averageAge, 1) }}</div></div></div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Sex</label>
                <select name="sex" class="form-select">
                    <option value="">All</option>
                    <option value="M" @selected(request('sex') === 'M')>Male</option>
                    <option value="F" @selected(request('sex') === 'F')>Female</option>
                    <option value="Other" @selected(request('sex') === 'Other')>Other</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Age From</label>
                <input type="number" name="age_from" value="{{ request('age_from') }}" class="form-control" min="0">
            </div>
            <div class="col-md-3">
                <label class="form-label">Age To</label>
                <input type="number" name="age_to" value="{{ request('age_to') }}" class="form-control" min="0">
            </div>
            <div class="col-md-3 d-flex align-items-end">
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
                    <th>Card Number</th>
                    <th>Patient Name</th>
                    <th>Age</th>
                    <th>Sex</th>
                    <th>Phone</th>
                    <th>Date Opened</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $patient)
                    <tr>
                        <td>{{ $patient->card_number }}</td>
                        <td>{{ $patient->patient_name }}</td>
                        <td>{{ $patient->age }}</td>
                        <td>{{ $patient->sex }}</td>
                        <td>{{ $patient->phone_number ?? '-' }}</td>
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
    {{ $patients->links('pagination::bootstrap-5') }}
</div>
@endsection
