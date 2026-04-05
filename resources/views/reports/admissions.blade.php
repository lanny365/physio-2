@extends('layouts.app')

@section('title', 'Admitted & Discharged Patients')

@php
    $pageTitle = 'Admitted & Discharged Patients';
    $pageSubtitle = 'Monitor admitted, discharged, and cancelled patient records in one place.';
    $pageIcon = 'fas fa-bed';
@endphp

@push('styles')
<style>
    .admission-report-card,
    .admission-filter-card,
    .admission-table-card {
        border: 1px solid #e3ebf3;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.05);
    }

    .admission-stat {
        border-radius: 1rem;
        padding: 1rem 1.1rem;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        border: 1px solid #e3ebf3;
        height: 100%;
    }

    .admission-stat-label {
        color: #718399;
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.35rem;
    }

    .admission-stat-value {
        color: #1f3348;
        font-size: 1.6rem;
        font-weight: 900;
        line-height: 1.05;
    }

    .admission-patient {
        font-weight: 700;
        color: #1f3348;
    }

    .admission-meta {
        color: #718399;
        font-size: 0.84rem;
    }

    .admission-note {
        max-width: 260px;
        color: #5e7188;
        white-space: normal;
    }
</style>
@endpush

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="admission-stat">
            <div class="admission-stat-label">Total Records</div>
            <div class="admission-stat-value">{{ number_format($totalAdmissions) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admission-stat">
            <div class="admission-stat-label">Admitted</div>
            <div class="admission-stat-value text-primary">{{ number_format($activeAdmissions) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admission-stat">
            <div class="admission-stat-label">Discharged</div>
            <div class="admission-stat-value text-success">{{ number_format($dischargedAdmissions) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="admission-stat">
            <div class="admission-stat-label">Cancelled</div>
            <div class="admission-stat-value text-danger">{{ number_format($cancelledAdmissions) }}</div>
        </div>
    </div>
</div>

<div class="card border-0 admission-filter-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.admitted-discharged') }}" class="row g-3 align-items-end">
            <div class="col-lg-3 col-md-6">
                <label class="form-label">Patient</label>
                <input
                    type="text"
                    name="patient"
                    value="{{ request('patient') }}"
                    class="form-control"
                    placeholder="Patient name or card number"
                >
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" @selected(request('status') === 'active')>Admitted</option>
                    <option value="discharged" @selected(request('status') === 'discharged')>Discharged</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label">Ward</label>
                <select name="ward_id" class="form-select">
                    <option value="">All Wards</option>
                    @foreach ($wards as $ward)
                        <option value="{{ $ward->id }}" @selected((string) request('ward_id') === (string) $ward->id)>{{ $ward->ward_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
            </div>
            <div class="col-lg-1 col-md-6 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i>
                </button>
            </div>
        </form>
        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('reports.admitted-discharged') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            <button onclick="window.print()" type="button" class="btn btn-outline-dark btn-sm">Print</button>
        </div>
    </div>
</div>

<div class="card border-0 admission-table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Ward</th>
                    <th>Branch</th>
                    <th>Status</th>
                    <th>Admission Date</th>
                    <th>Discharge Date</th>
                    <th>Stay</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($admissions as $admission)
                    @php
                        $dischargeDate = $admission->discharge_date ?? now();
                        $stayDays = $admission->admission_date
                            ? max($admission->admission_date->copy()->startOfDay()->diffInDays($dischargeDate->copy()->startOfDay()) + 1, 1)
                            : 0;
                        $statusClass = match ($admission->status) {
                            'active' => 'primary',
                            'discharged' => 'success',
                            'cancelled' => 'danger',
                            default => 'secondary',
                        };
                    @endphp
                    <tr>
                        <td>
                            <div class="admission-patient">{{ $admission->patient->patient_name ?? 'N/A' }}</div>
                            <div class="admission-meta">
                                Card No:
                                {{ $admission->patient->card_number ?: 'Not assigned' }}
                            </div>
                        </td>
                        <td>{{ $admission->ward->ward_name ?? 'N/A' }}</td>
                        <td>{{ $admission->branch->branch_name ?? ($admission->patient->branch->branch_name ?? 'N/A') }}</td>
                        <td>
                            <span class="badge bg-{{ $statusClass }}">
                                {{ $admission->status === 'active' ? 'Admitted' : ucfirst($admission->status) }}
                            </span>
                        </td>
                        <td>{{ optional($admission->admission_date)->format('M d, Y h:i A') ?? 'N/A' }}</td>
                        <td>{{ optional($admission->discharge_date)->format('M d, Y h:i A') ?? 'Still admitted' }}</td>
                        <td>{{ number_format($stayDays) }} {{ \Illuminate\Support\Str::plural('day', $stayDays) }}</td>
                        <td class="admission-note">{{ $admission->admission_notes ?: 'No note recorded.' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">No admitted or discharged patient records found for this filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $admissions->links('pagination::bootstrap-5') }}
</div>
@endsection
