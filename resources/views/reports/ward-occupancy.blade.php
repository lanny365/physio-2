@extends('layouts.app')

@section('title', 'Ward Occupancy')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-hospital"></i> Ward Occupancy</h1>
        <p class="text-muted">Current bed utilization and availability by ward</p>
    </div>
    <button onclick="window.print()" class="btn btn-outline-secondary">
        <i class="fas fa-print"></i> Print
    </button>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Ward</th>
                    <th>Branch</th>
                    <th>Capacity</th>
                    <th>Occupied</th>
                    <th>Available</th>
                    <th>Occupancy Rate</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($wardData as $item)
                    <tr>
                        <td>{{ $item['ward']->ward_name }}</td>
                        <td>{{ $item['ward']->branch->branch_name ?? 'Central Office' }}</td>
                        <td>{{ $item['capacity'] }}</td>
                        <td>{{ $item['occupied'] }}</td>
                        <td>{{ $item['available'] }}</td>
                        <td>{{ $item['occupancy_rate'] }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No wards found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
