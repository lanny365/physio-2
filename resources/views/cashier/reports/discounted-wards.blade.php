@extends('layouts.app')

@section('title', 'Discounted Wards')

@section('content')
<div class="page-header mb-4">
    <h1><i class="fas fa-percent"></i> Discounted Wards Report</h1>
    <p class="text-muted">Admissions in wards with discounts applied</p>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Patient</th>
                    <th>Ward</th>
                    <th>Discount Rate</th>
                    <th>Admission Type</th>
                    <th>Admission Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($admissions as $admission)
                    <tr>
                        <td>{{ $admission->patient->patient_name ?? 'N/A' }}</td>
                        <td>{{ $admission->ward->ward_name ?? 'N/A' }}</td>
                        <td>{{ number_format($admission->ward->discount_rate ?? 0, 2) }}%</td>
                        <td>{{ ucfirst($admission->admission_type) }}</td>
                        <td>{{ $admission->admission_date?->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">No discounted ward admissions found.</td>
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
