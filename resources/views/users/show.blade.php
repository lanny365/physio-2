@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-user"></i> User Details</h1>
        <p class="text-muted mb-0">{{ $user->name }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">Edit User</a>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
<div class="card">
    <div class="card-body row g-3">
        <div class="col-md-6"><strong>Email:</strong> {{ $user->email }}</div>
        <div class="col-md-6"><strong>Phone:</strong> {{ $user->phone_number ?: '-' }}</div>
        <div class="col-md-6"><strong>Role:</strong> {{ $user->role->name ?? '-' }}</div>
        <div class="col-md-6"><strong>Branch:</strong> {{ $user->branch->branch_name ?? 'Not assigned' }}</div>
        <div class="col-md-6"><strong>Status:</strong> {{ $user->is_active ? 'Active' : 'Inactive' }}</div>
        <div class="col-md-6"><strong>Address:</strong> {{ $user->address ?: '-' }}</div>
    </div>
</div>
@endsection
