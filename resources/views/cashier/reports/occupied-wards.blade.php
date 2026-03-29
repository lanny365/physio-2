@extends('layouts.app')

@section('title', 'Occupied Wards')

@section('content')
<div class="page-header mb-4">
    <h1><i class="fas fa-bed"></i> Occupied Wards</h1>
    <p class="text-muted">Currently active admissions by ward</p>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Ward</th>
                    <th>Admission Type</th>
                    <th>Admission Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($admissions as $admission)
                    <tr>
                        <td>{{ $admission->patient->patient_name ?? 'N/A' }}</td>
                        <td>{{ $admission->ward->ward_name ?? 'N/A' }}</td>
                        <td>{{ ucfirst($admission->admission_type) }}</td>
                        <td>{{ $admission->admission_date?->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">No active admissions found.</td>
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
