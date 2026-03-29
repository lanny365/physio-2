@extends('layouts.app')

@section('title', 'User Audit Trail - Physio Fit')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-history"></i> User Audit Trail</h1>
        <p class="text-muted">Recent activity for {{ $user->name }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('users.show', $user) }}" class="btn btn-outline-primary">
            <i class="fas fa-user"></i> User Details
        </a>
        <a href="{{ route('audit-trails.index') }}" class="btn btn-secondary">
            <i class="fas fa-list"></i> All Audit Trails
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Action</th>
                    <th>Model</th>
                    <th>Model ID</th>
                    <th>Changes</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trails as $trail)
                    <tr>
                        <td>{{ $trail->created_at?->format('M d, Y H:i') ?? '-' }}</td>
                        <td><span class="badge bg-info">{{ ucfirst($trail->action) }}</span></td>
                        <td>{{ $trail->model }}</td>
                        <td>{{ $trail->model_id }}</td>
                        <td>
                            @if(!empty($trail->changes))
                                <pre class="mb-0 small">{{ json_encode($trail->changes, JSON_PRETTY_PRINT) }}</pre>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No audit records found for this user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($trails->hasPages())
    <nav class="mt-4">
        {{ $trails->links('pagination::bootstrap-5') }}
    </nav>
@endif
@endsection
