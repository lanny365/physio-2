@extends('layouts.app')

@section('title', $pageTitle)

@php
    $history = old('history_of_present_complaints', $assessment->history_of_present_complaints ?? []);
    $family = old('family_and_social_history', $assessment->family_and_social_history ?? []);
    $medical = old('medical_history', $assessment->medical_history ?? []);
    $general = old('general_observation', $assessment->general_observation ?? []);
    $local = old('local_observation', $assessment->local_observation ?? []);
    $upper = old('upper_limb_range_of_motion', $assessment->upper_limb_range_of_motion ?? []);
    $palpation = old('palpation', $assessment->palpation ?? []);
    $tests = old('tests_and_measurement', $assessment->tests_and_measurement ?? []);
    $withAssistance = old('functional_assessment_with_assistance', $assessment->functional_assessment_with_assistance ?? []);
    $withoutAssistance = old('functional_assessment_without_assistance', $assessment->functional_assessment_without_assistance ?? []);
    $important = old('important_medical_information', $assessment->important_medical_information ?? []);
    $xrayAttachments = $important['xrays_attachments'] ?? [];
    $labAttachments = $important['lab_results_attachments'] ?? [];
    $bpAttachments = $important['bp_ecg_eeg_attachments'] ?? [];
    $clinicalProblems = old('clinical_problems', $assessment->clinical_problems ?? array_fill(0, 4, ''));
    $principles = old('treatment_principles', $assessment->treatment_principles ?? array_fill(0, 4, ''));
    $means = old('means_of_treatment', $assessment->means_of_treatment ?? array_fill(0, 4, ''));
    $plans = old('treatment_plan', $assessment->treatment_plan ?? array_fill(0, 4, ''));
    $recommendations = old('recommendations', $assessment->recommendations ?? array_fill(0, 4, ''));
    $bmiCategories = [
        'Very severely underweight < 16',
        'Severely underweight 16 - 17',
        'Underweight 17 - 18.5',
        'Normal 18.5 - 25.0',
        'Overweight 25.0 - 30.0',
        'Obese Class I 30.0 - 35.0',
        'Obese Class II 35.0 - 40.0',
        'Morbid obesity',
    ];

    $historyFields = [
        ['key' => 'detail_of_onset', 'label' => '1. Detail of onset', 'rows' => 3],
        ['key' => 'symptoms_and_location', 'label' => '2. Symptoms and location', 'rows' => 3],
        ['key' => 'effect_on_lifestyle', 'label' => '3. Effect on lifestyle', 'rows' => 3],
        ['key' => 'treatment_so_far', 'label' => '4. Treatment so far', 'rows' => 3],
        ['key' => 'effect_of_treatment', 'label' => '5. Effect of treatment', 'rows' => 3, 'column' => 'col-12'],
    ];

    $familyFields = [
        ['key' => 'occupational_demands', 'label' => '1. Occupational demands'],
        ['key' => 'position_in_family', 'label' => '2. Position in family'],
        ['key' => 'recreational_activities', 'label' => '3. Recreational activities'],
        ['key' => 'social_habit', 'label' => '4. Social habit'],
        ['key' => 'accommodation', 'label' => '5. Type of accommodation / living condition'],
        ['key' => 'similar_history_in_family', 'label' => '6. Similar history of illness in family'],
    ];

    $medicalFields = [
        ['key' => 'serious_illness_and_admission', 'label' => '1. Serious illness and admission'],
        ['key' => 'surgical_operation', 'label' => '2. Surgical operation'],
        ['key' => 'prevailing_condition', 'label' => '3. Prevailing condition'],
        ['key' => 'current_medication_and_treatment', 'label' => '4. Current medication and treatment'],
        ['key' => 'previous_physiotherapy', 'label' => '5. Previous physiotherapy', 'column' => 'col-12'],
    ];

    $generalFields = [
        ['key' => 'appearance', 'label' => '1. Appearance / body build'],
        ['key' => 'mental_state', 'label' => '2. Mental state'],
        ['key' => 'communication', 'label' => '3. Communication'],
        ['key' => 'ambulation', 'label' => '4. Ambulation'],
        ['key' => 'posture', 'label' => '5. Posture'],
        ['key' => 'others', 'label' => '6. Others'],
    ];

    $localFields = [
        ['key' => 'skin_condition', 'label' => '1. Skin condition'],
        ['key' => 'contour_alignment', 'label' => '2. Contour and alignment of part'],
        ['key' => 'deformity', 'label' => '3. Deformity'],
        ['key' => 'swelling', 'label' => '4. Swelling'],
        ['key' => 'respiratory_movement', 'label' => '5. Respiratory movement'],
        ['key' => 'others', 'label' => '6. Others'],
    ];

    $upperFields = [
        ['key' => 'resting_position_standing', 'label' => '1a. Resting position - standing'],
        ['key' => 'resting_position_sitting', 'label' => '1b. Resting position - sitting'],
        ['key' => 'overhead_movement', 'label' => '2. Overhead movement'],
        ['key' => 'hands_behind_neck', 'label' => '3. Hands behind neck'],
        ['key' => 'supination_with_arms_straight', 'label' => '4. Supination with arms straight'],
        ['key' => 'index_finger_to_mouth', 'label' => '5. Index finger to mouth'],
        ['key' => 'external_rotation', 'label' => '6. External rotation with upper arm tucked to side'],
        ['key' => 'hand_behind_back', 'label' => '7. Hand behind back / neck'],
    ];

    $palpationFields = [
        ['key' => 'muscle_tone', 'label' => '1. Muscle tone'],
        ['key' => 'tenderness', 'label' => '2. Tenderness'],
        ['key' => 'swelling', 'label' => '3. Swelling'],
        ['key' => 'skin_texture', 'label' => '4. Skin texture'],
    ];

    $testFields = [
        ['key' => 'range_of_joint_movement', 'label' => '1. Range of joint movement'],
        ['key' => 'muscle_power', 'label' => '2. Assessment of muscle power'],
        ['key' => 'weight_height_bmi', 'label' => '3. Weight, height and BMI'],
        ['key' => 'sensory_test', 'label' => '4. Sensory test'],
        ['key' => 'respiratory_and_limb_circumference', 'label' => '5. Respiratory and circumference of limb'],
        ['key' => 'height_and_limb_circumference', 'label' => '6. Height and circumference of limb'],
        ['key' => 'deformatory', 'label' => '7. Deformatory'],
        ['key' => 'other_tests', 'label' => '8. Other tests'],
    ];

    $functionalLabels = [
        'sitting' => 'Sitting',
        'standing' => 'Standing',
        'walking' => 'Walking / ambulation',
        'dressing' => 'Dressing',
        'stair_climbing' => 'Stair climbing',
        'feeding' => 'Feeding',
        'occupational_postures' => 'Occupational postures',
    ];

    $navSections = [
        ['id' => 'history', 'label' => 'History'],
        ['id' => 'family', 'label' => 'Family & Social'],
        ['id' => 'medical', 'label' => 'Medical'],
        ['id' => 'objective', 'label' => 'Objective Eval'],
        ['id' => 'bmi', 'label' => 'BMI'],
        ['id' => 'important', 'label' => 'Important Info'],
        ['id' => 'interpretation', 'label' => 'Interpretation'],
    ];
@endphp

@push('styles')
<style>
    .physio-form-shell {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 260px;
        gap: 1.5rem;
        align-items: start;
    }

    .physio-form-main {
        min-width: 0;
    }

    .physio-form-side {
        position: sticky;
        top: 90px;
    }

    .physio-patient-card,
    .physio-nav-card,
    .physio-section-card {
        border: 1px solid #dfe6ee;
        box-shadow: 0 10px 24px rgba(15, 35, 62, 0.05);
    }

    .physio-patient-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.75rem;
    }

    .physio-patient-meta {
        border: 1px solid #e7edf4;
        border-radius: 0.5rem;
        background: #f9fbfd;
        padding: 0.85rem;
    }

    .physio-meta-label {
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #6b7b8d;
        margin-bottom: 0.25rem;
        font-weight: 700;
    }

    .physio-meta-value {
        color: #243649;
        font-weight: 600;
    }

    .physio-nav-list {
        display: grid;
        gap: 0.5rem;
    }

    .physio-nav-link {
        display: block;
        padding: 0.65rem 0.8rem;
        border: 1px solid #e3eaf2;
        border-radius: 0.5rem;
        color: #36506b;
        text-decoration: none;
        font-weight: 600;
        background: #fff;
    }

    .physio-nav-link:hover {
        background: #f5f9fd;
        color: #0d6efd;
    }

    .physio-section-card .card-header {
        font-weight: 700;
    }

    .physio-subsection {
        border: 1px solid #e7edf4;
        border-radius: 0.5rem;
        padding: 1rem;
        background: #fbfcfe;
    }

    .physio-subsection-title {
        font-weight: 700;
        color: #30475f;
        margin-bottom: 0.85rem;
    }

    .physio-field-note {
        font-size: 0.85rem;
        color: #6d7c8d;
        margin-top: -0.2rem;
    }

    .physio-footer-bar {
        position: sticky;
        bottom: 0;
        z-index: 10;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid #dfe6ee;
        border-radius: 0.75rem;
        padding: 0.9rem 1rem;
        box-shadow: 0 -8px 18px rgba(15, 35, 62, 0.06);
        backdrop-filter: blur(6px);
    }

    .physio-attachment-list {
        display: grid;
        gap: 0.5rem;
        margin-top: 0.85rem;
    }

    .physio-attachment-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding: 0.7rem 0.85rem;
        border: 1px solid #e5ebf2;
        border-radius: 0.65rem;
        background: #fff;
    }

    .physio-attachment-name {
        color: #29415a;
        font-weight: 600;
        word-break: break-word;
    }

    @media (max-width: 1199px) {
        .physio-form-shell {
            grid-template-columns: 1fr;
        }

        .physio-form-side {
            position: static;
        }
    }

    @media (max-width: 767px) {
        .physio-patient-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 575px) {
        .physio-patient-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="fas fa-notes-medical"></i> {{ $pageTitle }}</h1>
        <p class="text-muted mb-0">The form is grouped into shorter sections so it is easier to complete and review.</p>
    </div>
    <a href="{{ route('physiotherapy.assessments.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="card physio-patient-card mb-4">
    <div class="card-body">
        <div class="physio-patient-grid">
            <div class="physio-patient-meta">
                <div class="physio-meta-label">Patient</div>
                <div class="physio-meta-value">{{ $patient->patient_name }}</div>
            </div>
            <div class="physio-patient-meta">
                <div class="physio-meta-label">Card Number</div>
                <div class="physio-meta-value">{{ $patient->card_number ?: 'No card number' }}</div>
            </div>
            <div class="physio-patient-meta">
                <div class="physio-meta-label">Branch</div>
                <div class="physio-meta-value">{{ $patient->branch->branch_name ?? 'Central Office' }}</div>
            </div>
            <div class="physio-patient-meta">
                <div class="physio-meta-label">Patient Type</div>
                <div class="physio-meta-value">{{ strtoupper(str_replace('_', '-', $patient->patient_type)) }}</div>
            </div>
        </div>
    </div>
</div>

<form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($formMethod === 'PUT')
        @method('PUT')
    @endif

    <div class="physio-form-shell">
        <div class="physio-form-main">
            <section id="history" class="card physio-section-card mb-4">
                <div class="card-header bg-primary text-white">A. History of Present Complaints</div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($historyFields as $field)
                            <div class="{{ $field['column'] ?? 'col-md-6' }}">
                                <label class="form-label">{{ $field['label'] }}</label>
                                <textarea name="history_of_present_complaints[{{ $field['key'] }}]" class="form-control" rows="{{ $field['rows'] ?? 3 }}" placeholder="Enter notes">{{ $history[$field['key']] ?? '' }}</textarea>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="family" class="card physio-section-card mb-4">
                <div class="card-header bg-info text-white">B. Family and Social History</div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($familyFields as $field)
                            <div class="{{ $field['column'] ?? 'col-md-6' }}">
                                <label class="form-label">{{ $field['label'] }}</label>
                                <textarea name="family_and_social_history[{{ $field['key'] }}]" class="form-control" rows="3" placeholder="Enter notes">{{ $family[$field['key']] ?? '' }}</textarea>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="medical" class="card physio-section-card mb-4">
                <div class="card-header bg-secondary text-white">C. Medical History</div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($medicalFields as $field)
                            <div class="{{ $field['column'] ?? 'col-md-6' }}">
                                <label class="form-label">{{ $field['label'] }}</label>
                                <textarea name="medical_history[{{ $field['key'] }}]" class="form-control" rows="3" placeholder="Enter notes">{{ $medical[$field['key']] ?? '' }}</textarea>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="objective" class="card physio-section-card mb-4">
                <div class="card-header bg-warning">D. Objective Evaluation</div>
                <div class="card-body">
                    <div class="physio-subsection mb-3">
                        <div class="physio-subsection-title">A. General Observation of Patient</div>
                        <div class="row g-3">
                            @foreach($generalFields as $field)
                                <div class="col-md-6">
                                    <label class="form-label">{{ $field['label'] }}</label>
                                    <textarea name="general_observation[{{ $field['key'] }}]" class="form-control" rows="2">{{ $general[$field['key']] ?? '' }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="physio-subsection mb-3">
                        <div class="physio-subsection-title">B. Local Observation of Affected Part</div>
                        <div class="row g-3">
                            @foreach($localFields as $field)
                                <div class="col-md-6">
                                    <label class="form-label">{{ $field['label'] }}</label>
                                    <textarea name="local_observation[{{ $field['key'] }}]" class="form-control" rows="2">{{ $local[$field['key']] ?? '' }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="physio-subsection mb-3">
                        <div class="physio-subsection-title">C. Assessment of Active Range of Motion for Upper Limb</div>
                        <div class="row g-3">
                            @foreach($upperFields as $field)
                                <div class="col-md-6">
                                    <label class="form-label">{{ $field['label'] }}</label>
                                    <input type="text" name="upper_limb_range_of_motion[{{ $field['key'] }}]" class="form-control" value="{{ $upper[$field['key']] ?? '' }}">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="physio-subsection mb-3">
                        <div class="physio-subsection-title">D. Palpation</div>
                        <div class="row g-3">
                            @foreach($palpationFields as $field)
                                <div class="col-md-6">
                                    <label class="form-label">{{ $field['label'] }}</label>
                                    <textarea name="palpation[{{ $field['key'] }}]" class="form-control" rows="2">{{ $palpation[$field['key']] ?? '' }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="physio-subsection mb-3">
                        <div class="physio-subsection-title">E. Test and Measurement</div>
                        <div class="row g-3">
                            @foreach($testFields as $field)
                                <div class="col-md-6">
                                    <label class="form-label">{{ $field['label'] }}</label>
                                    <textarea name="tests_and_measurement[{{ $field['key'] }}]" class="form-control" rows="2">{{ $tests[$field['key']] ?? '' }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="physio-subsection mb-3">
                        <div class="physio-subsection-title">F. Functional Assessment (ADL With Assistance)</div>
                        <div class="row g-3">
                            @foreach($functionalLabels as $key => $label)
                                <div class="col-md-6">
                                    <label class="form-label">{{ $label }}</label>
                                    <textarea name="functional_assessment_with_assistance[{{ $key }}]" class="form-control" rows="2">{{ $withAssistance[$key] ?? '' }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="physio-subsection">
                        <div class="physio-subsection-title">G. Functional Assessment (ADL Without Assistance)</div>
                        <div class="row g-3">
                            @foreach($functionalLabels as $key => $label)
                                <div class="col-md-6">
                                    <label class="form-label">{{ $label }}</label>
                                    <textarea name="functional_assessment_without_assistance[{{ $key }}]" class="form-control" rows="2">{{ $withoutAssistance[$key] ?? '' }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <section id="bmi" class="card physio-section-card mb-4">
                <div class="card-header bg-success text-white">E. BMI Result Categories</div>
                <div class="card-body row g-3">
                    <div class="col-md-8">
                        <label class="form-label">BMI Category</label>
                        <select name="bmi_result_category" class="form-select">
                            <option value="">Select BMI category</option>
                            @foreach($bmiCategories as $category)
                                <option value="{{ $category }}" @selected(old('bmi_result_category', $assessment->bmi_result_category) === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Ideal Weight Range (KG)</label>
                        <input type="text" name="ideal_weight_range" class="form-control" value="{{ old('ideal_weight_range', $assessment->ideal_weight_range) }}">
                    </div>
                </div>
            </section>

            <section id="important" class="card physio-section-card mb-4">
                <div class="card-header bg-dark text-white">F. Important Information from Medical Assessment</div>
                <div class="card-body">
                    <div class="physio-subsection mb-3">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="important_medical_information[xrays]" value="1" id="xrays" @checked(!empty($important['xrays']))>
                            <label class="form-check-label" for="xrays">1. XRAY, MRI, CTSCAN, etc report</label>
                        </div>
                        <textarea name="important_medical_information[xrays_notes]" class="form-control" rows="2" placeholder="Findings or notes">{{ $important['xrays_notes'] ?? '' }}</textarea>
                        <div class="mt-3">
                            <label class="form-label">Attach test files</label>
                            <input type="file" name="important_medical_information[xrays_files][]" class="form-control" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            <div class="physio-field-note mt-2">Accepted: JPG, PNG, PDF, DOC, DOCX. You can attach multiple files.</div>
                        </div>
                        @if(!empty($xrayAttachments))
                            <div class="physio-attachment-list">
                                @foreach($xrayAttachments as $file)
                                    <div class="physio-attachment-item">
                                        <div class="physio-attachment-name">{{ $file['name'] ?? 'Attached file' }}</div>
                                        @if(!empty($file['path']))
                                            <a href="{{ asset('storage/' . $file['path']) }}" target="_blank" class="btn btn-sm btn-outline-primary">Open</a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="physio-subsection mb-3">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="important_medical_information[lab_results]" value="1" id="lab_results" @checked(!empty($important['lab_results']))>
                            <label class="form-check-label" for="lab_results">2. Laboratory results eg PCV, blood glucose, cholesterol level</label>
                        </div>
                        <textarea name="important_medical_information[lab_results_notes]" class="form-control" rows="2" placeholder="Laboratory notes">{{ $important['lab_results_notes'] ?? '' }}</textarea>
                        <div class="mt-3">
                            <label class="form-label">Attach test files</label>
                            <input type="file" name="important_medical_information[lab_results_files][]" class="form-control" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            <div class="physio-field-note mt-2">Accepted: JPG, PNG, PDF, DOC, DOCX. You can attach multiple files.</div>
                        </div>
                        @if(!empty($labAttachments))
                            <div class="physio-attachment-list">
                                @foreach($labAttachments as $file)
                                    <div class="physio-attachment-item">
                                        <div class="physio-attachment-name">{{ $file['name'] ?? 'Attached file' }}</div>
                                        @if(!empty($file['path']))
                                            <a href="{{ asset('storage/' . $file['path']) }}" target="_blank" class="btn btn-sm btn-outline-primary">Open</a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="physio-subsection">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="important_medical_information[bp_ecg_eeg]" value="1" id="bp_ecg_eeg" @checked(!empty($important['bp_ecg_eeg']))>
                            <label class="form-check-label" for="bp_ecg_eeg">3. Blood pressure, ECG, EEG</label>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Blood pressure</label>
                                <input type="text" name="important_medical_information[blood_pressure]" class="form-control" value="{{ $important['blood_pressure'] ?? '' }}">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Notes</label>
                                <textarea name="important_medical_information[bp_ecg_eeg_notes]" class="form-control" rows="2">{{ $important['bp_ecg_eeg_notes'] ?? '' }}</textarea>
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="form-label">Attach test files</label>
                            <input type="file" name="important_medical_information[bp_ecg_eeg_files][]" class="form-control" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            <div class="physio-field-note mt-2">Accepted: JPG, PNG, PDF, DOC, DOCX. You can attach multiple files.</div>
                        </div>
                        @if(!empty($bpAttachments))
                            <div class="physio-attachment-list">
                                @foreach($bpAttachments as $file)
                                    <div class="physio-attachment-item">
                                        <div class="physio-attachment-name">{{ $file['name'] ?? 'Attached file' }}</div>
                                        @if(!empty($file['path']))
                                            <a href="{{ asset('storage/' . $file['path']) }}" target="_blank" class="btn btn-sm btn-outline-primary">Open</a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            <section id="interpretation" class="card physio-section-card mb-4">
                <div class="card-header bg-danger text-white">G. Interpretation of Findings</div>
                <div class="card-body row g-4">
                    <div class="col-12">
                        <label class="form-label">1. Clinical problems / physiotherapy diagnosis in order of priority</label>
                        <div class="row g-2">
                            @for($i = 0; $i < 4; $i++)
                                <div class="col-md-6">
                                    <input type="text" name="clinical_problems[]" class="form-control" value="{{ $clinicalProblems[$i] ?? '' }}" placeholder="Clinical problem {{ $i + 1 }}">
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">2. Principles of treatment (aims / goals of physiotherapy)</label>
                        <div class="row g-2">
                            @for($i = 0; $i < 4; $i++)
                                <div class="col-md-6">
                                    <input type="text" name="treatment_principles[]" class="form-control" value="{{ $principles[$i] ?? '' }}" placeholder="Principle {{ $i + 1 }}">
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">a) Short-term goals</label>
                        <textarea name="short_term_goals" class="form-control" rows="3">{{ old('short_term_goals', $assessment->short_term_goals) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">b) Long-term goals</label>
                        <textarea name="long_term_goals" class="form-control" rows="3">{{ old('long_term_goals', $assessment->long_term_goals) }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Means of treatment based on available facilities, stages of pathology and precautions</label>
                        <div class="row g-2">
                            @for($i = 0; $i < 4; $i++)
                                <div class="col-md-6">
                                    <input type="text" name="means_of_treatment[]" class="form-control" value="{{ $means[$i] ?? '' }}" placeholder="Means of treatment {{ $i + 1 }}">
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Treatment plan (including plan for re-assessment)</label>
                        <div class="row g-2">
                            @for($i = 0; $i < 4; $i++)
                                <div class="col-md-6">
                                    <input type="text" name="treatment_plan[]" class="form-control" value="{{ $plans[$i] ?? '' }}" placeholder="Treatment plan {{ $i + 1 }}">
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Recommendations</label>
                        <div class="row g-2">
                            @for($i = 0; $i < 4; $i++)
                                <div class="col-md-6">
                                    <input type="text" name="recommendations[]" class="form-control" value="{{ $recommendations[$i] ?? '' }}" placeholder="Recommendation {{ $i + 1 }}">
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Additional notes</label>
                        <textarea name="additional_notes" class="form-control" rows="4">{{ old('additional_notes', $assessment->additional_notes) }}</textarea>
                    </div>
                </div>
            </section>

            <div class="physio-footer-bar d-flex justify-content-between align-items-center gap-3 mb-5">
                <div class="physio-field-note">You can save partially completed notes. Empty fields are allowed.</div>
                <div class="d-flex gap-2">
                    <a href="{{ route('physiotherapy.assessments.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Assessment</button>
                </div>
            </div>
        </div>

        <aside class="physio-form-side">
            <div class="card physio-nav-card">
                <div class="card-header bg-light">Quick Jump</div>
                <div class="card-body">
                    <div class="physio-nav-list">
                        @foreach($navSections as $section)
                            <a href="#{{ $section['id'] }}" class="physio-nav-link">{{ $section['label'] }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>
    </div>
</form>
@endsection
