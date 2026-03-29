@extends('layouts.app')

@section('title', 'Edit Patient')

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-user-edit"></i> Edit Patient</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('care.patients.update', $patient) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Patient Name</label><input type="text" name="patient_name" class="form-control" value="{{ old('patient_name', $patient->patient_name) }}" required></div>
                        <div class="col-md-3"><label class="form-label">Age</label><input type="number" id="edit_age" name="age" class="form-control" value="{{ old('age', $patient->age) }}" min="0" readonly required></div>
                        <div class="col-md-3"><label class="form-label">Sex</label><select name="sex" class="form-select" required><option value="M" @selected(old('sex', $patient->sex) === 'M')>Male</option><option value="F" @selected(old('sex', $patient->sex) === 'F')>Female</option><option value="Other" @selected(old('sex', $patient->sex) === 'Other')>Other</option></select></div>
                        <div class="col-md-6"><label class="form-label">Branch</label><select name="branch_id" class="form-select"><option value="">No branch</option>@foreach($branches as $branch)<option value="{{ $branch->id }}" @selected(old('branch_id', $patient->branch_id) == $branch->id)>{{ $branch->branch_name }}</option>@endforeach</select></div>
                        <div class="col-md-6"><label class="form-label">Card Number</label><input type="text" name="card_number" class="form-control" value="{{ old('card_number', $patient->card_number) }}"></div>
                        <div class="col-md-6"><label class="form-label">Birthday</label><input type="date" id="edit_birthday" name="birthday" class="form-control" value="{{ old('birthday', optional($patient->birthday)->format('Y-m-d')) }}" required></div>
                        <div class="col-md-6"><label class="form-label">Phone Number</label><input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $patient->phone_number) }}" required></div>
                        <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $patient->email) }}"></div>
                        <div class="col-md-6"><label class="form-label">Referrer Name</label><input type="text" name="referrer_name" class="form-control" value="{{ old('referrer_name', $patient->referrer_name) }}"></div>
                        <div class="col-md-6"><label class="form-label">Referrer Phone</label><input type="text" name="referrer_phone" class="form-control" value="{{ old('referrer_phone', $patient->referrer_phone) }}"></div>
                        <div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2" required>{{ old('address', $patient->address) }}</textarea></div>
                        <div class="col-12"><label class="form-label">Diagnosis</label><textarea name="diagnosis" class="form-control" rows="2" required>{{ old('diagnosis', $patient->diagnosis) }}</textarea></div>
                        <div class="col-md-6"><label class="form-label">Next of Kin Name</label><input type="text" name="next_of_kin_name" class="form-control" value="{{ old('next_of_kin_name', $patient->next_of_kin_name) }}" required></div>
                        <div class="col-md-6"><label class="form-label">Next of Kin Phone</label><input type="text" name="next_of_kin_phone" class="form-control" value="{{ old('next_of_kin_phone', $patient->next_of_kin_phone) }}" required></div>
                        <div class="col-md-6"><label class="form-label">Next of Kin Address</label><input type="text" name="next_of_kin_address" class="form-control" value="{{ old('next_of_kin_address', $patient->next_of_kin_address) }}" required></div>
                        <div class="col-md-6"><label class="form-label">Next of Kin Email</label><input type="email" name="next_of_kin_email" class="form-control" value="{{ old('next_of_kin_email', $patient->next_of_kin_email) }}"></div>
                        <div class="col-md-6"><label class="form-label">Patient Option</label><select name="patient_type" class="form-select" required><option value="in_patient" @selected(old('patient_type', $patient->patient_type) === 'in_patient')>IN-PATIENT</option><option value="out_patient" @selected(old('patient_type', $patient->patient_type) === 'out_patient')>OUT-PATIENT</option></select></div>
                        <div class="col-md-6 d-flex align-items-end gap-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="receive_sms" value="1" id="edit_receive_sms" @checked(old('receive_sms', $patient->receive_sms))><label class="form-check-label" for="edit_receive_sms">SMS alert</label></div><div class="form-check"><input class="form-check-input" type="checkbox" name="receive_email" value="1" id="edit_receive_email" @checked(old('receive_email', $patient->receive_email))><label class="form-check-label" for="edit_receive_email">Email alert</label></div></div>
                        <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2">{{ old('notes', $patient->notes) }}</textarea></div>
                    </div>
                    <div class="d-flex gap-2 mt-4"><button type="submit" class="btn btn-primary">Update Patient</button><a href="{{ route('care.patients.show', $patient) }}" class="btn btn-secondary">Cancel</a></div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const birthdayInput = document.getElementById('edit_birthday');
        const ageInput = document.getElementById('edit_age');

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
