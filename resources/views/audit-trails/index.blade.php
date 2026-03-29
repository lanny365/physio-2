@extends('layouts.app')

@section('title', 'Audit Trails - Physio Fit')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-history"></i> Audit Trails</h1>
        <p class="text-muted">System-wide activity log</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">User</label>
                <select name="user_id" class="form-select">
                    <option value="">All Users</option>
                    @foreach(\App\Models\User::orderBy('name')->get() as $user)
                        <option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="{{ route('audit-trails.index') }}" class="btn btn-secondary">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>User</th>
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
                        <td>{{ $trail->user->name ?? 'System' }}</td>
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
                        <td colspan="6" class="text-center py-4 text-muted">No audit trail records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($trails->hasPages())
    <nav class="mt-4">
        {{ $trails->withQueryString()->links('pagination::bootstrap-5') }}
    </nav>
@endif
@endsection
