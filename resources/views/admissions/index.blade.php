@extends('layouts.app')

@section('title', 'Admissions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-clipboard-list"></i> Admissions</h1>
        <p class="text-muted mb-0">Track active and discharged patients.</p>
    </div>
    <a href="{{ route('admissions.create') }}" class="btn btn-primary">New Admission</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Ward</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($admissions as $admission)
                    <tr>
                        <td>{{ $admission->patient->patient_name }}</td>
                        <td>{{ $admission->ward->ward_name }}</td>
                        <td>{{ strtoupper(str_replace('_', '-', $admission->admission_type)) }}</td>
                        <td>{{ $admission->admission_date->format('M d, Y H:i') }}</td>
                        <td>{{ ucfirst($admission->status) }}</td>
                        <td class="text-end d-flex gap-2 justify-content-end">
                            <a href="{{ route('admissions.show', $admission) }}" class="btn btn-sm btn-outline-info">View</a>
                            @if($admission->status === 'active')
                                <form action="{{ route('admissions.discharge', $admission) }}" method="POST">@csrf<button class="btn btn-sm btn-outline-success" type="submit">Discharge</button></form>
                                <form action="{{ route('admissions.cancel', $admission) }}" method="POST">@csrf<button class="btn btn-sm btn-outline-danger" type="submit">Cancel</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted text-center py-4">No admissions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
