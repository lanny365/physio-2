@extends('layouts.app')

@section('title', 'Ward Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-hospital"></i> Ward Management</h1>
        <p class="text-muted mb-0">Configure branch wards, pricing, and shared/private capacity.</p>
    </div>
    <a href="{{ route('wards.create') }}" class="btn btn-primary">Add Ward</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Branch</th>
                    <th>Ward</th>
                    <th>Type</th>
                    <th>Capacity</th>
                    <th>In-Patient Price</th>
                    <th>Out-Patient Price</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($wards as $ward)
                    <tr>
                        <td>{{ $ward->branch->branch_name ?? 'Central Office' }}</td>
                        <td>{{ $ward->ward_name }}</td>
                        <td>{{ ucfirst($ward->ward_type) }}</td>
                        <td>{{ $ward->capacity }}</td>
                        <td>N{{ number_format($ward->inward_charge, 2) }}</td>
                        <td>N{{ number_format($ward->outward_charge, 2) }}</td>
                        <td>{{ $ward->is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="text-end d-flex gap-2 justify-content-end">
                            <a href="{{ route('wards.show', $ward) }}" class="btn btn-sm btn-outline-info">View</a>
                            <a href="{{ route('wards.edit', $ward) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-muted text-center py-4">No wards created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
