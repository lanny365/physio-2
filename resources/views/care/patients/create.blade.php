@extends('layouts.app')

@section('title', 'Register Patient - Physio Fit')

@push('styles')
<style>
    .patient-create-wrap {
        max-width: 900px;
        margin: 2rem auto 0;
    }

    .patient-create-card {
        border: 1px solid #d8e0ea;
        box-shadow: 0 18px 40px rgba(27, 46, 74, 0.08);
    }

    .patient-create-card .card-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.18);
    }

    .patient-create-title {
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .patient-create-subtitle {
        color: rgba(255, 255, 255, 0.86);
        font-size: 0.92rem;
        margin-top: 0.15rem;
    }

    .patient-section {
        border: 1px solid #e7ecf2;
        border-radius: 0.5rem;
        padding: 1rem;
        background: #fcfdff;
    }

    .patient-section-title {
        font-size: 0.9rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #5e6f82;
        margin-bottom: 0.9rem;
    }

    .patient-branch-chip {
        display: inline-flex;
        align-items: center;
        min-height: 38px;
        padding: 0.55rem 0.85rem;
        border: 1px solid #ced7e2;
        border-radius: 0.375rem;
        background: #f8fafc;
        color: #2f4258;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="patient-create-wrap">
    <div class="card patient-create-card">
        <div class="card-header bg-primary text-white">
            <div class="patient-create-title"><i class="fas fa-user-plus"></i> Register New Patient</div>
            <div class="patient-create-subtitle">Enter the patient record using the standard care registration format.</div>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('care.patients.store') }}" method="POST">
                @csrf

                <div class="patient-section mb-4">
                    <div class="patient-section-title">Basic Information</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="patient_name" class="form-label">Patient Name</label>
                            <input type="text" id="patient_name" name="patient_name" class="form-control" value="{{ old('patient_name') }}" required>
                        </div>

                        <div class="col-md-3">
                            <label for="birthday" class="form-label">Birthday</label>
                            <input type="date" id="birthday" name="birthday" class="form-control" value="{{ old('birthday') }}" required>
                        </div>

                        <div class="col-md-3">
                            <label for="age" class="form-label">Age</label>
                            <input type="number" id="age" name="age" class="form-control" value="{{ old('age') }}" min="0" readonly required>
                        </div>

                        <div class="col-md-6">
                            <label for="sex" class="form-label">Sex</label>
                            <select id="sex" name="sex" class="form-select" required>
                                <option value="">Select sex</option>
                                <option value="M" @selected(old('sex') === 'M')>Male</option>
                                <option value="F" @selected(old('sex') === 'F')>Female</option>
                                <option value="Other" @selected(old('sex') === 'Other')>Other</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="branch_id" class="form-label">Branch</label>
                            @if(!empty($user->branch_id) && !$user->isAdmin() && !$user->isSuperAdmin())
                                <input type="hidden" name="branch_id" value="{{ $selectedBranchId }}">
                                <div class="patient-branch-chip">{{ optional($branches->first())->branch_name ?? 'Assigned Branch' }}</div>
                            @else
                                <select id="branch_id" name="branch_id" class="form-select">
                                    <option value="">Select branch</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" @selected((string) $selectedBranchId === (string) $branch->id)>{{ $branch->branch_name }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="card_number" class="form-label">Card Number</label>
                            <input type="text" id="card_number" name="card_number" class="form-control" value="{{ old('card_number') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="patient_type" class="form-label">Patient Type</label>
                            <select id="patient_type" name="patient_type" class="form-select" required>
                                <option value="out_patient" @selected(old('patient_type', 'out_patient') === 'out_patient')>OUT-PATIENT</option>
                                <option value="in_patient" @selected(old('patient_type') === 'in_patient')>IN-PATIENT</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="patient-section mb-4">
                    <div class="patient-section-title">Contact and Clinical Details</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <input type="text" id="phone_number" name="phone_number" class="form-control" value="{{ old('phone_number') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">Address</label>
                            <textarea id="address" name="address" class="form-control" rows="3" required>{{ old('address') }}</textarea>
                        </div>

                        <div class="col-12">
                            <label for="diagnosis" class="form-label">Diagnosis</label>
                            <textarea id="diagnosis" name="diagnosis" class="form-control" rows="3" required>{{ old('diagnosis') }}</textarea>
                        </div>

                        <div class="col-md-6">
                            <label for="referrer_name" class="form-label">Referrer Name</label>
                            <input type="text" id="referrer_name" name="referrer_name" class="form-control" value="{{ old('referrer_name') }}">
                        </div>

                        <div class="col-md-6">
                            <label for="referrer_phone" class="form-label">Referrer Phone</label>
                            <input type="text" id="referrer_phone" name="referrer_phone" class="form-control" value="{{ old('referrer_phone') }}">
                        </div>
                    </div>
                </div>

                <div class="patient-section">
                    <div class="patient-section-title">Next of Kin and Alerts</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="next_of_kin_name" class="form-label">Next of Kin Name</label>
                            <input type="text" id="next_of_kin_name" name="next_of_kin_name" class="form-control" value="{{ old('next_of_kin_name') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="next_of_kin_phone" class="form-label">Next of Kin Phone</label>
                            <input type="text" id="next_of_kin_phone" name="next_of_kin_phone" class="form-control" value="{{ old('next_of_kin_phone') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="next_of_kin_address" class="form-label">Next of Kin Address</label>
                            <input type="text" id="next_of_kin_address" name="next_of_kin_address" class="form-control" value="{{ old('next_of_kin_address') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="next_of_kin_email" class="form-label">Next of Kin Email</label>
                            <input type="email" id="next_of_kin_email" name="next_of_kin_email" class="form-control" value="{{ old('next_of_kin_email') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label d-block">Notifications</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="receive_sms" value="1" id="receive_sms" @checked(old('receive_sms'))>
                                <label class="form-check-label" for="receive_sms">Receive SMS alert</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="receive_email" value="1" id="receive_email" @checked(old('receive_email'))>
                                <label class="form-check-label" for="receive_email">Receive Email alert</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-2 mt-4">
                    <button type="submit" class="btn btn-primary px-4">Register Patient</button>
                    <a href="{{ route('care.patients.index') }}" class="btn btn-secondary px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const birthdayInput = document.getElementById('birthday');
        const ageInput = document.getElementById('age');

        if (!birthdayInput || !ageInput) {
            return;
        }

        const calculateAge = () => {
            if (!birthdayInput.value) {
                ageInput.value = '';
                return;
            }

            const birthDate = new Date(birthdayInput.value);
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }

            ageInput.value = age >= 0 ? age : '';
        };

        birthdayInput.addEventListener('change', calculateAge);
        birthdayInput.addEventListener('input', calculateAge);
        calculateAge();
    })();
</script>
@endpush
@endsection
