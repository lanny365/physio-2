@extends('layouts.app')

@section('title', 'Ward Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-hospital"></i> {{ $ward->ward_name }}</h1>
        <p class="text-muted mb-0">{{ $ward->branch->branch_name ?? 'Central' }} | {{ ucfirst($ward->ward_type) }} ward</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('wards.edit', $ward) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('wards.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
<div class="card">
    <div class="card-body row g-3">
        <div class="col-md-4"><strong>Branch:</strong> {{ $ward->branch->branch_name ?? 'Central Office' }}</div>
        <div class="col-md-4"><strong>Capacity:</strong> {{ $ward->capacity }}</div>
        <div class="col-md-4"><strong>Type:</strong> {{ ucfirst($ward->ward_type) }}</div>
        <div class="col-md-4"><strong>In-Patient Price:</strong> N{{ number_format($ward->inward_charge, 2) }}</div>
        <div class="col-md-4"><strong>Out-Patient Price:</strong> N{{ number_format($ward->outward_charge, 2) }}</div>
        <div class="col-md-4"><strong>Discount Rate:</strong> {{ number_format($ward->discount_rate, 2) }}%</div>
        <div class="col-md-4"><strong>Active Admissions:</strong> {{ $activeAdmissions }}</div>
        <div class="col-md-4"><strong>Status:</strong> {{ $ward->is_active ? 'Active' : 'Inactive' }}</div>
        <div class="col-12"><strong>Description:</strong> {{ $ward->description ?: '-' }}</div>
    </div>
</div>
@endsection
