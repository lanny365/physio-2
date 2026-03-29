@extends('layouts.app')

@section('title', 'Admissions Report')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-bed"></i> Admissions Report</h1>
        <p class="text-muted">Admission activity, status summary, and ward usage</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="fas fa-print"></i> Print
    </button>
</div>

<div class="row mb-3">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-1">Total Admissions</h6>
                <div class="h3">{{ $totalAdmissions }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-1">Active</h6>
                <div class="h3">{{ $activeAdmissions }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-1">Discharged</h6>
                <div class="h3">{{ $dischargedAdmissions }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-1">Charges On Page</h6>
                <div class="h3">{{ number_format($totalCharges, 2) }}</div>
            </div>
        </div>
    </div>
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
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="discharged" @selected(request('status') === 'discharged')>Discharged</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Ward</label>
                <select name="ward_id" class="form-select">
                    <option value="">All</option>
                    @foreach ($wards as $ward)
                        <option value="{{ $ward->id }}" @selected((string) request('ward_id') === (string) $ward->id)>{{ $ward->ward_name }}</option>
                    @endforeach
                </select>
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
                    <th>Patient</th>
                    <th>Ward</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Admission Date</th>
                    <th>Discharge Date</th>
                    <th>Charge</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($admissions as $admission)
                    <tr>
                        <td>{{ $admission->patient->patient_name ?? 'N/A' }}</td>
                        <td>{{ $admission->ward->ward_name ?? 'N/A' }}</td>
                        <td>{{ ucfirst($admission->admission_type) }}</td>
                        <td>{{ ucfirst($admission->status) }}</td>
                        <td>{{ optional($admission->admission_date)->format('Y-m-d') }}</td>
                        <td>{{ optional($admission->discharge_date)->format('Y-m-d') ?? '-' }}</td>
                        <td>{{ number_format($admission->charge, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">No admissions found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $admissions->withQueryString()->links() }}
</div>
@endsection
