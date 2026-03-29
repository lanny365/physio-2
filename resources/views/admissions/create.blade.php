@extends('layouts.app')

@section('title', 'New Admission')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">New Admission</div>
            <div class="card-body">
                <form action="{{ route('admissions.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6 position-relative">
                            <label class="form-label">Patient</label>
                            <input type="hidden" name="patient_id" id="patient_id" required>
                            <input type="text" id="patient_search" class="form-control" autocomplete="off" placeholder="Type patient name or card number" required>
                            <div id="patient_suggestions" class="list-group position-absolute w-100 shadow-sm d-none" style="z-index: 20;"></div>
                            <small id="patient_search_help" class="text-muted">Suggestions appear as you type patient name or card number.</small>
                        </div>
                        <div class="col-md-6"><label class="form-label">Ward</label><select name="ward_id" class="form-select" required><option value="">Select ward</option>@foreach($wards as $ward)<option value="{{ $ward->id }}">{{ $ward->ward_name }} ({{ $ward->available_beds }} bed(s) free)</option>@endforeach</select></div>
                        <div class="col-md-6"><label class="form-label">Admission Type</label><input type="text" class="form-control" value="IN-PATIENT" readonly></div>
                        <div class="col-md-6"><label class="form-label">Admission Date & Time</label><input type="datetime-local" name="admission_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required></div>
                        <div class="col-12"><label class="form-label">Notes</label><textarea name="admission_notes" class="form-control" rows="3"></textarea></div>
                    </div>
                    <div class="d-flex gap-2 mt-4"><button class="btn btn-primary" type="submit">Create Admission</button><a href="{{ route('admissions.index') }}" class="btn btn-secondary">Cancel</a></div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        const searchInput = document.getElementById('patient_search');
        const patientIdInput = document.getElementById('patient_id');
        const suggestionsBox = document.getElementById('patient_suggestions');
        const searchHelp = document.getElementById('patient_search_help');
        const patients = [
            @foreach($patients as $patient)
                {
                    id: '{{ $patient->id }}',
                    label: @json($patient->patient_name . ($patient->card_number ? ' - ' . $patient->card_number : '')),
                    search: @json(strtolower($patient->patient_name . ' ' . ($patient->card_number ?? '')))
                },
            @endforeach
        ];

        if (!searchInput || !patientIdInput || !suggestionsBox || !searchHelp) {
            return;
        }

        const hideSuggestions = () => {
            suggestionsBox.innerHTML = '';
            suggestionsBox.classList.add('d-none');
        };

        const selectPatient = (patient) => {
            searchInput.value = patient.label;
            patientIdInput.value = patient.id;
            searchHelp.textContent = 'Selected: ' + patient.label;
            hideSuggestions();
        };

        const renderSuggestions = (matches) => {
            suggestionsBox.innerHTML = '';

            if (!matches.length) {
                suggestionsBox.classList.add('d-none');
                searchHelp.textContent = 'No patient matches your search.';
                return;
            }

            matches.forEach((patient) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'list-group-item list-group-item-action';
                button.textContent = patient.label;
                button.addEventListener('click', () => selectPatient(patient));
                suggestionsBox.appendChild(button);
            });

            suggestionsBox.classList.remove('d-none');
            searchHelp.textContent = matches.length + ' patient(s) found.';
        };

        searchInput.addEventListener('input', function () {
            const term = this.value.trim().toLowerCase();
            patientIdInput.value = '';

            if (!term) {
                hideSuggestions();
                searchHelp.textContent = 'Suggestions appear as you type patient name or card number.';
                return;
            }

            const matches = patients.filter((patient) => patient.search.includes(term)).slice(0, 8);
            renderSuggestions(matches);

            if (matches.length === 1) {
                selectPatient(matches[0]);
            }
        });

        document.addEventListener('click', function (event) {
            if (!suggestionsBox.contains(event.target) && event.target !== searchInput) {
                hideSuggestions();
            }
        });
    })();
</script>
@endpush
@endsection
