@extends('layouts.app')

@section('title', 'Patient Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-user-injured"></i> {{ $patient->patient_name }}</h1>
        <p class="text-muted mb-0">{{ $patient->card_number ?: 'No card number' }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('care.patients.edit', $patient) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('care.patients.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
<div class="card mb-4">
    <div class="card-body row g-3">
        <div class="col-md-6"><strong>Branch:</strong> {{ $patient->branch->branch_name ?? 'Not assigned' }}</div>
        <div class="col-md-6"><strong>Patient Type:</strong> {{ strtoupper(str_replace('_', '-', $patient->patient_type)) }}</div>
        <div class="col-md-6"><strong>Age / Sex:</strong> {{ $patient->age }} / {{ $patient->sex }}</div>
        <div class="col-md-6"><strong>Phone:</strong> {{ $patient->phone_number }}</div>
        <div class="col-md-6"><strong>Email:</strong> {{ $patient->email ?: '-' }}</div>
        <div class="col-md-6"><strong>Birthday:</strong> {{ optional($patient->birthday)->format('M d, Y') }}</div>
        <div class="col-12"><strong>Address:</strong> {{ $patient->address }}</div>
        <div class="col-12"><strong>Diagnosis:</strong> {{ $patient->diagnosis }}</div>
        <div class="col-md-6"><strong>Referrer:</strong> {{ $patient->referrer_name ?: '-' }}</div>
        <div class="col-md-6"><strong>Referrer Phone:</strong> {{ $patient->referrer_phone ?: '-' }}</div>
        <div class="col-md-6"><strong>Next of Kin:</strong> {{ $patient->next_of_kin_name }}</div>
        <div class="col-md-6"><strong>NOK Phone:</strong> {{ $patient->next_of_kin_phone }}</div>
        <div class="col-12"><strong>NOK Address:</strong> {{ $patient->next_of_kin_address }}</div>
        <div class="col-md-6"><strong>SMS Alert:</strong> {{ $patient->receive_sms ? 'Yes' : 'No' }}</div>
        <div class="col-md-6"><strong>Email Alert:</strong> {{ $patient->receive_email ? 'Yes' : 'No' }}</div>
    </div>
</div>
@endsection
