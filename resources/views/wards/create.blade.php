@extends('layouts.app')

@section('title', 'Create Ward')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">Create Ward</div>
            <div class="card-body">
                <form action="{{ route('wards.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Branch</label><select name="branch_id" class="form-select">@foreach($branches as $branch)<option value="{{ $branch->id }}">{{ $branch->branch_name }} ({{ $branch->branch_code }})</option>@endforeach</select></div>
                        <div class="col-md-6"><label class="form-label">Ward Name</label><input type="text" name="ward_name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Ward Type</label><select name="ward_type" class="form-select" required><option value="shared">Shared Ward</option><option value="private">Private Ward</option></select></div>
                        <div class="col-md-6"><label class="form-label">Capacity</label><input type="number" name="capacity" class="form-control" min="1" max="2" value="2" required></div>
                        <div class="col-md-6"><label class="form-label">In-Patient Price</label><input type="number" step="0.01" min="0" name="inward_charge" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Out-Patient Price</label><input type="number" step="0.01" min="0" name="outward_charge" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Discount Rate (%)</label><input type="number" step="0.01" min="0" max="100" name="discount_rate" class="form-control" value="0"></div>
                        <div class="col-md-6 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" checked id="ward_active"><label class="form-check-label" for="ward_active">Active ward</label></div></div>
                        <div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                    </div>
                    <div class="d-flex gap-2 mt-4"><button class="btn btn-primary" type="submit">Create Ward</button><a href="{{ route('wards.index') }}" class="btn btn-secondary">Cancel</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
