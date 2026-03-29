<?php $__env->startSection('title', 'Patient Medical History'); ?>

<?php
    $patientCollection = $patients->getCollection();
    $totalPatients = $patients->total();
    $withCardNumbers = $patientCollection->filter(fn ($patient) => filled($patient->card_number))->count();
    $withAssessment = $patientCollection->filter(fn ($patient) => $patient->physiotherapyAssessment)->count();

    $historyLabels = [
        'detail_of_onset' => 'Detail of onset',
        'symptoms_and_location' => 'Symptoms and location',
        'effect_on_lifestyle' => 'Effect on lifestyle',
        'treatment_so_far' => 'Treatment so far',
        'effect_of_treatment' => 'Effect of treatment',
    ];

    $familyLabels = [
        'occupational_demands' => 'Occupational demands',
        'position_in_family' => 'Position in family',
        'recreational_activities' => 'Recreational activities',
        'social_habit' => 'Social habit',
        'accommodation' => 'Type of accommodation / living condition',
        'similar_history_in_family' => 'Similar history of illness in family',
    ];

    $medicalLabels = [
        'serious_illness_and_admission' => 'Serious illness and admission',
        'surgical_operation' => 'Surgical operation',
        'prevailing_condition' => 'Prevailing condition',
        'current_medication_and_treatment' => 'Current medication and treatment',
        'previous_physiotherapy' => 'Previous physiotherapy',
    ];

    $generalLabels = [
        'appearance' => 'Appearance / body build',
        'mental_state' => 'Mental state',
        'communication' => 'Communication',
        'ambulation' => 'Ambulation',
        'posture' => 'Posture',
        'others' => 'Others',
    ];

    $localLabels = [
        'skin_condition' => 'Skin condition',
        'contour_alignment' => 'Contour and alignment of part',
        'deformity' => 'Deformity',
        'swelling' => 'Swelling',
        'respiratory_movement' => 'Respiratory movement',
        'others' => 'Others',
    ];

    $upperLabels = [
        'resting_position_standing' => 'Resting position - standing',
        'resting_position_sitting' => 'Resting position - sitting',
        'overhead_movement' => 'Overhead movement',
        'hands_behind_neck' => 'Hands behind neck',
        'supination_with_arms_straight' => 'Supination with arms straight',
        'index_finger_to_mouth' => 'Index finger to mouth',
        'external_rotation' => 'External rotation with upper arm tucked to side',
        'hand_behind_back' => 'Hand behind back / neck',
    ];

    $palpationLabels = [
        'muscle_tone' => 'Muscle tone',
        'tenderness' => 'Tenderness',
        'swelling' => 'Swelling',
        'skin_texture' => 'Skin texture',
    ];

    $testLabels = [
        'range_of_joint_movement' => 'Range of joint movement',
        'muscle_power' => 'Assessment of muscle power',
        'weight_height_bmi' => 'Weight, height and BMI',
        'sensory_test' => 'Sensory test',
        'respiratory_and_limb_circumference' => 'Respiratory and circumference of limb',
        'height_and_limb_circumference' => 'Height and circumference of limb',
        'deformatory' => 'Deformatory',
        'other_tests' => 'Other tests',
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
?>

<?php $__env->startPush('styles'); ?>
<style>
    .report-shell {
        display: grid;
        gap: 1.5rem;
    }

    .report-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    .report-summary-card {
        border: 1px solid #e4ebf3;
        border-radius: 1.1rem;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        padding: 1rem 1.1rem;
        box-shadow: 0 14px 28px rgba(15, 23, 42, 0.05);
    }

    .report-summary-label {
        color: #738398;
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.3rem;
    }

    .report-summary-value {
        color: #20364d;
        font-size: 1.8rem;
        font-weight: 900;
        line-height: 1.1;
    }

    .report-search-card {
        border: 1px solid #e4ebf3;
        border-radius: 1.2rem;
        background:
            radial-gradient(circle at top right, rgba(13, 110, 253, 0.08), transparent 26%),
            linear-gradient(180deg, #fbfdff 0%, #ffffff 100%);
        padding: 1.25rem;
        box-shadow: 0 16px 34px rgba(15, 23, 42, 0.05);
    }

    .report-sheet {
        border: 1px solid #dfe8f2;
        border-radius: 1.35rem;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 18px 38px rgba(15, 23, 42, 0.06);
    }

    .report-sheet-head {
        padding: 1.25rem 1.35rem;
        background: linear-gradient(135deg, #17324a 0%, #214761 55%, #29607a 100%);
        color: #fff;
    }

    .report-patient-name {
        font-size: 1.08rem;
        font-weight: 900;
        line-height: 1.2;
    }

    .report-patient-meta {
        color: rgba(255, 255, 255, 0.82);
        font-size: 0.84rem;
        margin-top: 0.25rem;
    }

    .report-sheet-body {
        padding: 1.3rem 1.35rem 1.4rem;
        display: grid;
        gap: 1rem;
    }

    .report-block {
        border: 1px solid #e7edf4;
        border-radius: 1.05rem;
        background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
        padding: 1.05rem 1.15rem;
    }

    .report-block-title {
        color: #17324a;
        font-size: 0.82rem;
        font-weight: 900;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 0.8rem;
    }

    .report-writing {
        display: grid;
        gap: 0.75rem;
    }

    .report-writing p {
        color: #243649;
        line-height: 1.72;
        margin: 0;
    }

    .report-writing strong {
        color: #16324a;
    }

    .report-writing .empty {
        color: #8a97a8;
        font-style: italic;
    }

    .report-list {
        display: grid;
        gap: 0.55rem;
        margin: 0;
        padding-left: 1.1rem;
    }

    .report-list li {
        color: #243649;
        line-height: 1.65;
    }

    .report-attachments {
        display: grid;
        gap: 0.55rem;
        margin-top: 0.8rem;
    }

    .report-attachment {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding: 0.7rem 0.85rem;
        border: 1px solid #e6edf4;
        border-radius: 0.8rem;
        background: #fff;
    }

    .report-sheet-actions {
        display: flex;
        justify-content: flex-end;
    }

    .report-empty {
        border: 1px dashed #d5dee8;
        border-radius: 1.2rem;
        background: linear-gradient(180deg, #fbfdff 0%, #ffffff 100%);
        padding: 2.4rem 1.25rem;
        text-align: center;
        color: #64748b;
    }

    @media (max-width: 992px) {
        .report-summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="report-shell">
    <div class="report-summary-grid">
        <div class="report-summary-card">
            <div class="report-summary-label">Patients Listed</div>
            <div class="report-summary-value"><?php echo e(number_format($totalPatients)); ?></div>
        </div>
        <div class="report-summary-card">
            <div class="report-summary-label">With Card Number</div>
            <div class="report-summary-value"><?php echo e(number_format($withCardNumbers)); ?></div>
        </div>
        <div class="report-summary-card">
            <div class="report-summary-label">Assessments Loaded</div>
            <div class="report-summary-value"><?php echo e(number_format($withAssessment)); ?></div>
        </div>
    </div>

    <div class="report-search-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h1 class="h3 mb-1"><i class="fas fa-file-medical me-2"></i>Patient Medical History</h1>
                <p class="text-muted mb-0">This page now shows the full assessment in writing form, including every major section completed on the physiotherapy form.</p>
            </div>
            <a href="<?php echo e(route('physiotherapy.assessments.index')); ?>" class="btn btn-outline-primary">Back to Assessments</a>
        </div>

        <form method="GET" action="<?php echo e(route('physiotherapy.assessments.medical-history')); ?>" class="row g-3 align-items-end">
            <div class="col-lg-9">
                <label class="form-label">Search Patient</label>
                <input type="text" name="search" class="form-control" value="<?php echo e($search); ?>" placeholder="Patient name or card number">
            </div>
            <div class="col-lg-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Search
                </button>
                <a href="<?php echo e(route('physiotherapy.assessments.medical-history')); ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $patients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $patient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php ($assessment = $patient->physiotherapyAssessment); ?>
        <?php ($history = $assessment->history_of_present_complaints ?? []); ?>
        <?php ($family = $assessment->family_and_social_history ?? []); ?>
        <?php ($medical = $assessment->medical_history ?? []); ?>
        <?php ($general = $assessment->general_observation ?? []); ?>
        <?php ($local = $assessment->local_observation ?? []); ?>
        <?php ($upper = $assessment->upper_limb_range_of_motion ?? []); ?>
        <?php ($palpation = $assessment->palpation ?? []); ?>
        <?php ($tests = $assessment->tests_and_measurement ?? []); ?>
        <?php ($withAssistance = $assessment->functional_assessment_with_assistance ?? []); ?>
        <?php ($withoutAssistance = $assessment->functional_assessment_without_assistance ?? []); ?>
        <?php ($important = $assessment->important_medical_information ?? []); ?>
        <?php ($clinicalProblems = array_filter($assessment->clinical_problems ?? [], fn ($value) => filled($value))); ?>
        <?php ($principles = array_filter($assessment->treatment_principles ?? [], fn ($value) => filled($value))); ?>
        <?php ($means = array_filter($assessment->means_of_treatment ?? [], fn ($value) => filled($value))); ?>
        <?php ($plans = array_filter($assessment->treatment_plan ?? [], fn ($value) => filled($value))); ?>
        <?php ($recommendations = array_filter($assessment->recommendations ?? [], fn ($value) => filled($value))); ?>
        <?php ($attachments = array_merge($important['xrays_attachments'] ?? [], $important['lab_results_attachments'] ?? [], $important['bp_ecg_eeg_attachments'] ?? [])); ?>

        <section class="report-sheet">
            <div class="report-sheet-head">
                <div class="report-patient-name"><?php echo e($patient->patient_name); ?></div>
                <div class="report-patient-meta">
                    <?php echo e($patient->card_number ?: 'No card number'); ?> |
                    <?php echo e($patient->branch->branch_name ?? 'Central Office'); ?> |
                    <?php echo e(strtoupper(str_replace('_', '-', $patient->patient_type))); ?>

                </div>
            </div>

            <div class="report-sheet-body">
                <div class="report-block">
                    <div class="report-block-title">History of Present Complaints</div>
                    <div class="report-writing">
                        <?php $__currentLoopData = $historyLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p><strong><?php echo e($label); ?>:</strong> <span class="<?php echo e(filled($history[$key] ?? null) ? '' : 'empty'); ?>"><?php echo e($history[$key] ?? 'Not recorded.'); ?></span></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="report-block">
                    <div class="report-block-title">Family and Social History</div>
                    <div class="report-writing">
                        <?php $__currentLoopData = $familyLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p><strong><?php echo e($label); ?>:</strong> <span class="<?php echo e(filled($family[$key] ?? null) ? '' : 'empty'); ?>"><?php echo e($family[$key] ?? 'Not recorded.'); ?></span></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="report-block">
                    <div class="report-block-title">Medical History</div>
                    <div class="report-writing">
                        <?php $__currentLoopData = $medicalLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p><strong><?php echo e($label); ?>:</strong> <span class="<?php echo e(filled($medical[$key] ?? null) ? '' : 'empty'); ?>"><?php echo e($medical[$key] ?? 'Not recorded.'); ?></span></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="report-block">
                    <div class="report-block-title">General Observation</div>
                    <div class="report-writing">
                        <?php $__currentLoopData = $generalLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p><strong><?php echo e($label); ?>:</strong> <span class="<?php echo e(filled($general[$key] ?? null) ? '' : 'empty'); ?>"><?php echo e($general[$key] ?? 'Not recorded.'); ?></span></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="report-block">
                    <div class="report-block-title">Local Observation of Affected Part</div>
                    <div class="report-writing">
                        <?php $__currentLoopData = $localLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p><strong><?php echo e($label); ?>:</strong> <span class="<?php echo e(filled($local[$key] ?? null) ? '' : 'empty'); ?>"><?php echo e($local[$key] ?? 'Not recorded.'); ?></span></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="report-block">
                    <div class="report-block-title">Upper Limb Range of Motion</div>
                    <div class="report-writing">
                        <?php $__currentLoopData = $upperLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p><strong><?php echo e($label); ?>:</strong> <span class="<?php echo e(filled($upper[$key] ?? null) ? '' : 'empty'); ?>"><?php echo e($upper[$key] ?? 'Not recorded.'); ?></span></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="report-block">
                    <div class="report-block-title">Palpation</div>
                    <div class="report-writing">
                        <?php $__currentLoopData = $palpationLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p><strong><?php echo e($label); ?>:</strong> <span class="<?php echo e(filled($palpation[$key] ?? null) ? '' : 'empty'); ?>"><?php echo e($palpation[$key] ?? 'Not recorded.'); ?></span></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="report-block">
                    <div class="report-block-title">Tests and Measurement</div>
                    <div class="report-writing">
                        <?php $__currentLoopData = $testLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p><strong><?php echo e($label); ?>:</strong> <span class="<?php echo e(filled($tests[$key] ?? null) ? '' : 'empty'); ?>"><?php echo e($tests[$key] ?? 'Not recorded.'); ?></span></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="report-block">
                    <div class="report-block-title">Functional Assessment With Assistance</div>
                    <div class="report-writing">
                        <?php $__currentLoopData = $functionalLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p><strong><?php echo e($label); ?>:</strong> <span class="<?php echo e(filled($withAssistance[$key] ?? null) ? '' : 'empty'); ?>"><?php echo e($withAssistance[$key] ?? 'Not recorded.'); ?></span></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="report-block">
                    <div class="report-block-title">Functional Assessment Without Assistance</div>
                    <div class="report-writing">
                        <?php $__currentLoopData = $functionalLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p><strong><?php echo e($label); ?>:</strong> <span class="<?php echo e(filled($withoutAssistance[$key] ?? null) ? '' : 'empty'); ?>"><?php echo e($withoutAssistance[$key] ?? 'Not recorded.'); ?></span></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="report-block">
                    <div class="report-block-title">BMI and Important Medical Information</div>
                    <div class="report-writing">
                        <p><strong>BMI Result Category:</strong> <span class="<?php echo e(filled($assessment->bmi_result_category ?? null) ? '' : 'empty'); ?>"><?php echo e($assessment->bmi_result_category ?? 'Not recorded.'); ?></span></p>
                        <p><strong>Ideal Weight Range:</strong> <span class="<?php echo e(filled($assessment->ideal_weight_range ?? null) ? '' : 'empty'); ?>"><?php echo e($assessment->ideal_weight_range ?? 'Not recorded.'); ?></span></p>
                        <p><strong>Xray / MRI / CT Scan Notes:</strong> <span class="<?php echo e(filled($important['xrays_notes'] ?? null) ? '' : 'empty'); ?>"><?php echo e($important['xrays_notes'] ?? 'Not recorded.'); ?></span></p>
                        <p><strong>Laboratory Result Notes:</strong> <span class="<?php echo e(filled($important['lab_results_notes'] ?? null) ? '' : 'empty'); ?>"><?php echo e($important['lab_results_notes'] ?? 'Not recorded.'); ?></span></p>
                        <p><strong>Blood Pressure:</strong> <span class="<?php echo e(filled($important['blood_pressure'] ?? null) ? '' : 'empty'); ?>"><?php echo e($important['blood_pressure'] ?? 'Not recorded.'); ?></span></p>
                        <p><strong>Blood Pressure / ECG / EEG Notes:</strong> <span class="<?php echo e(filled($important['bp_ecg_eeg_notes'] ?? null) ? '' : 'empty'); ?>"><?php echo e($important['bp_ecg_eeg_notes'] ?? 'Not recorded.'); ?></span></p>
                    </div>

                    <?php if(!empty($attachments)): ?>
                        <div class="report-attachments">
                            <?php $__currentLoopData = $attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="report-attachment">
                                    <div><?php echo e($file['name'] ?? 'Attached file'); ?></div>
                                    <?php if(!empty($file['path'])): ?>
                                        <a href="<?php echo e(asset('storage/' . $file['path'])); ?>" target="_blank" class="btn btn-sm btn-outline-primary">Open</a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="report-block">
                    <div class="report-block-title">Interpretation of Findings</div>

                    <div class="report-writing">
                        <p><strong>Short-term goals:</strong> <span class="<?php echo e(filled($assessment->short_term_goals ?? null) ? '' : 'empty'); ?>"><?php echo e($assessment->short_term_goals ?? 'Not recorded.'); ?></span></p>
                        <p><strong>Long-term goals:</strong> <span class="<?php echo e(filled($assessment->long_term_goals ?? null) ? '' : 'empty'); ?>"><?php echo e($assessment->long_term_goals ?? 'Not recorded.'); ?></span></p>
                        <p><strong>Additional notes:</strong> <span class="<?php echo e(filled($assessment->additional_notes ?? null) ? '' : 'empty'); ?>"><?php echo e($assessment->additional_notes ?? 'Not recorded.'); ?></span></p>
                    </div>

                    <div class="mt-3">
                        <strong>Clinical Problems</strong>
                        <?php if(!empty($clinicalProblems)): ?>
                            <ol class="report-list">
                                <?php $__currentLoopData = $clinicalProblems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($item); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ol>
                        <?php else: ?>
                            <p class="report-writing mt-2"><span class="empty">Not recorded.</span></p>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3">
                        <strong>Treatment Principles</strong>
                        <?php if(!empty($principles)): ?>
                            <ul class="report-list">
                                <?php $__currentLoopData = $principles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($item); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php else: ?>
                            <p class="report-writing mt-2"><span class="empty">Not recorded.</span></p>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3">
                        <strong>Means of Treatment</strong>
                        <?php if(!empty($means)): ?>
                            <ul class="report-list">
                                <?php $__currentLoopData = $means; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($item); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php else: ?>
                            <p class="report-writing mt-2"><span class="empty">Not recorded.</span></p>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3">
                        <strong>Treatment Plan</strong>
                        <?php if(!empty($plans)): ?>
                            <ul class="report-list">
                                <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($item); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php else: ?>
                            <p class="report-writing mt-2"><span class="empty">Not recorded.</span></p>
                        <?php endif; ?>
                    </div>

                    <div class="mt-3">
                        <strong>Recommendations</strong>
                        <?php if(!empty($recommendations)): ?>
                            <ul class="report-list">
                                <?php $__currentLoopData = $recommendations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($item); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php else: ?>
                            <p class="report-writing mt-2"><span class="empty">Not recorded.</span></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="report-sheet-actions">
                    <a href="<?php echo e(route('physiotherapy.assessments.edit', $patient)); ?>" class="btn btn-outline-secondary">Edit Assessment</a>
                </div>
            </div>
        </section>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="report-empty">
            No patient medical history found.
        </div>
    <?php endif; ?>

    <?php if($patients->hasPages()): ?>
        <div><?php echo e($patients->links('pagination::bootstrap-5')); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\physio-fit2\resources\views\physiotherapy\assessments\medical-history.blade.php ENDPATH**/ ?>