@extends('layouts.app')

@section('title', 'Admission Details')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">Admission Details</div>
    <div class="card-body row g-3">
        <div class="col-md-6"><strong>Patient:</strong> {{ $admission->patient->patient_name }}</div>
        <div class="col-md-6"><strong>Ward:</strong> {{ $admission->ward->ward_name }}</div>
        <div class="col-md-6"><strong>Admission Type:</strong> {{ strtoupper(str_replace('_', '-', $admission->admission_type)) }}</div>
        <div class="col-md-6"><strong>Status:</strong> {{ ucfirst($admission->status) }}</div>
        <div class="col-md-6"><strong>Admission Date:</strong> {{ $admission->admission_date->format('M d, Y H:i') }}</div>
        <div class="col-md-6"><strong>Discharge Date:</strong> {{ $admission->discharge_date ? $admission->discharge_date->format('M d, Y H:i') : '-' }}</div>
        <div class="col-12"><strong>Notes:</strong> {{ $admission->admission_notes ?: '-' }}</div>
    </div>
</div>
@endsection
