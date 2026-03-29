<?php

namespace App\Http\Controllers;

use App\Models\BillingRange;
use App\Models\Patient;
use App\Models\PhysiotherapyAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhysioAssessmentController extends Controller
{
    protected function branchId()
    {
        return auth()->user()->branch_id;
    }

    protected function isBranchScoped()
    {
        return !auth()->user()->isSuperAdmin() && !auth()->user()->isAdmin() && $this->branchId();
    }

    protected function validationRules(): array
    {
        return [
            'history_of_present_complaints.detail_of_onset' => 'nullable|string',
            'history_of_present_complaints.symptoms_and_location' => 'nullable|string',
            'history_of_present_complaints.effect_on_lifestyle' => 'nullable|string',
            'history_of_present_complaints.treatment_so_far' => 'nullable|string',
            'history_of_present_complaints.effect_of_treatment' => 'nullable|string',
            'family_and_social_history.occupational_demands' => 'nullable|string',
            'family_and_social_history.position_in_family' => 'nullable|string',
            'family_and_social_history.recreational_activities' => 'nullable|string',
            'family_and_social_history.social_habit' => 'nullable|string',
            'family_and_social_history.accommodation' => 'nullable|string',
            'family_and_social_history.similar_history_in_family' => 'nullable|string',
            'medical_history.serious_illness_and_admission' => 'nullable|string',
            'medical_history.surgical_operation' => 'nullable|string',
            'medical_history.prevailing_condition' => 'nullable|string',
            'medical_history.current_medication_and_treatment' => 'nullable|string',
            'medical_history.previous_physiotherapy' => 'nullable|string',
            'general_observation.appearance' => 'nullable|string',
            'general_observation.mental_state' => 'nullable|string',
            'general_observation.communication' => 'nullable|string',
            'general_observation.ambulation' => 'nullable|string',
            'general_observation.posture' => 'nullable|string',
            'general_observation.others' => 'nullable|string',
            'local_observation.skin_condition' => 'nullable|string',
            'local_observation.contour_alignment' => 'nullable|string',
            'local_observation.deformity' => 'nullable|string',
            'local_observation.swelling' => 'nullable|string',
            'local_observation.respiratory_movement' => 'nullable|string',
            'local_observation.others' => 'nullable|string',
            'upper_limb_range_of_motion.resting_position_standing' => 'nullable|string',
            'upper_limb_range_of_motion.resting_position_sitting' => 'nullable|string',
            'upper_limb_range_of_motion.overhead_movement' => 'nullable|string',
            'upper_limb_range_of_motion.hands_behind_neck' => 'nullable|string',
            'upper_limb_range_of_motion.supination_with_arms_straight' => 'nullable|string',
            'upper_limb_range_of_motion.index_finger_to_mouth' => 'nullable|string',
            'upper_limb_range_of_motion.external_rotation' => 'nullable|string',
            'upper_limb_range_of_motion.hand_behind_back' => 'nullable|string',
            'palpation.muscle_tone' => 'nullable|string',
            'palpation.tenderness' => 'nullable|string',
            'palpation.swelling' => 'nullable|string',
            'palpation.skin_texture' => 'nullable|string',
            'tests_and_measurement.range_of_joint_movement' => 'nullable|string',
            'tests_and_measurement.muscle_power' => 'nullable|string',
            'tests_and_measurement.weight_height_bmi' => 'nullable|string',
            'tests_and_measurement.sensory_test' => 'nullable|string',
            'tests_and_measurement.respiratory_and_limb_circumference' => 'nullable|string',
            'tests_and_measurement.height_and_limb_circumference' => 'nullable|string',
            'tests_and_measurement.deformatory' => 'nullable|string',
            'tests_and_measurement.other_tests' => 'nullable|string',
            'functional_assessment_with_assistance.sitting' => 'nullable|string',
            'functional_assessment_with_assistance.standing' => 'nullable|string',
            'functional_assessment_with_assistance.walking' => 'nullable|string',
            'functional_assessment_with_assistance.dressing' => 'nullable|string',
            'functional_assessment_with_assistance.stair_climbing' => 'nullable|string',
            'functional_assessment_with_assistance.feeding' => 'nullable|string',
            'functional_assessment_with_assistance.occupational_postures' => 'nullable|string',
            'functional_assessment_without_assistance.sitting' => 'nullable|string',
            'functional_assessment_without_assistance.standing' => 'nullable|string',
            'functional_assessment_without_assistance.walking' => 'nullable|string',
            'functional_assessment_without_assistance.dressing' => 'nullable|string',
            'functional_assessment_without_assistance.stair_climbing' => 'nullable|string',
            'functional_assessment_without_assistance.feeding' => 'nullable|string',
            'functional_assessment_without_assistance.occupational_postures' => 'nullable|string',
            'bmi_result_category' => 'nullable|string|max:255',
            'ideal_weight_range' => 'nullable|string|max:255',
            'important_medical_information.xrays' => 'nullable|boolean',
            'important_medical_information.lab_results' => 'nullable|boolean',
            'important_medical_information.bp_ecg_eeg' => 'nullable|boolean',
            'important_medical_information.xrays_notes' => 'nullable|string',
            'important_medical_information.lab_results_notes' => 'nullable|string',
            'important_medical_information.bp_ecg_eeg_notes' => 'nullable|string',
            'important_medical_information.blood_pressure' => 'nullable|string|max:255',
            'important_medical_information.xrays_files' => 'nullable|array',
            'important_medical_information.xrays_files.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'important_medical_information.lab_results_files' => 'nullable|array',
            'important_medical_information.lab_results_files.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'important_medical_information.bp_ecg_eeg_files' => 'nullable|array',
            'important_medical_information.bp_ecg_eeg_files.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'clinical_problems' => 'nullable|array',
            'clinical_problems.*' => 'nullable|string|max:255',
            'treatment_principles' => 'nullable|array',
            'treatment_principles.*' => 'nullable|string|max:255',
            'short_term_goals' => 'nullable|string',
            'long_term_goals' => 'nullable|string',
            'means_of_treatment' => 'nullable|array',
            'means_of_treatment.*' => 'nullable|string|max:255',
            'treatment_plan' => 'nullable|array',
            'treatment_plan.*' => 'nullable|string|max:255',
            'recommendations' => 'nullable|array',
            'recommendations.*' => 'nullable|string|max:255',
            'additional_notes' => 'nullable|string',
        ];
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->get('search'));

        $patients = Patient::with(['branch', 'physiotherapyAssessment'])
            ->where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('patient_name', 'like', '%' . $search . '%')
                        ->orWhere('card_number', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('patient_name')
            ->paginate(15)
            ->withQueryString();

        return view('physiotherapy.assessments.index', compact('patients', 'search'));
    }

    public function medicalHistory(Request $request)
    {
        $search = trim((string) $request->get('search'));

        $patients = Patient::with(['branch', 'physiotherapyAssessment'])
            ->where('is_active', true)
            ->whereHas('physiotherapyAssessment')
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('patient_name', 'like', '%' . $search . '%')
                        ->orWhere('card_number', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('patient_name')
            ->paginate(15)
            ->withQueryString();

        return view('physiotherapy.assessments.medical-history', compact('patients', 'search'));
    }

    public function billing(Request $request)
    {
        $search = trim((string) $request->get('search'));

        $patients = Patient::with(['branch', 'wallet', 'activeAdmission', 'preferredBillingRange'])
            ->where('is_active', true)
            ->when($this->isBranchScoped(), fn ($q) => $q->where('branch_id', $this->branchId()))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('patient_name', 'like', '%' . $search . '%')
                        ->orWhere('card_number', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('patient_name')
            ->paginate(15)
            ->withQueryString();

        $billingRanges = BillingRange::where('is_active', true)
            ->with('branch')
            ->when($this->isBranchScoped(), fn ($q) => $q->where(function ($sub) {
                $sub->where('branch_id', $this->branchId())->orWhereNull('branch_id');
            }))
            ->orderBy('minimum_amount')
            ->get();

        return view('physiotherapy.assessments.billing', compact('patients', 'search', 'billingRanges'));
    }

    public function assignBilling(Request $request, Patient $patient)
    {
        abort_if($this->isBranchScoped() && $patient->branch_id !== $this->branchId(), 403);

        $validated = $request->validate([
            'preferred_billing_mode' => 'nullable|in:standard,range_billing',
            'preferred_billing_range_id' => 'nullable|exists:billing_ranges,id',
        ]);

        if (($validated['preferred_billing_mode'] ?? null) === 'range_billing' && empty($validated['preferred_billing_range_id'])) {
            return back()->withErrors([
                'preferred_billing_range_id' => 'Select a billing range for range billing patients.',
            ])->withInput();
        }

        if (($validated['preferred_billing_mode'] ?? null) !== 'range_billing') {
            $validated['preferred_billing_range_id'] = null;
        }

        $patient->update($validated);

        return back()->with('success', 'Patient billing setup updated successfully.');
    }

    public function create(Patient $patient)
    {
        abort_if($this->isBranchScoped() && $patient->branch_id !== $this->branchId(), 403);

        if ($patient->physiotherapyAssessment) {
            return redirect()->route('physiotherapy.assessments.edit', $patient);
        }

        $assessment = new PhysiotherapyAssessment([
            'clinical_problems' => array_fill(0, 4, ''),
            'treatment_principles' => array_fill(0, 4, ''),
            'means_of_treatment' => array_fill(0, 4, ''),
            'treatment_plan' => array_fill(0, 4, ''),
            'recommendations' => array_fill(0, 4, ''),
        ]);

        return view('physiotherapy.assessments.form', [
            'patient' => $patient->load('branch'),
            'assessment' => $assessment,
            'formAction' => route('physiotherapy.assessments.store', $patient),
            'formMethod' => 'POST',
            'pageTitle' => 'New Physiotherapy Assessment',
        ]);
    }

    public function store(Request $request, Patient $patient)
    {
        abort_if($this->isBranchScoped() && $patient->branch_id !== $this->branchId(), 403);

        $validated = $request->validate($this->validationRules());
        $validated['important_medical_information'] = $this->processImportantMedicalInformationUploads(
            $request,
            $patient,
            $validated['important_medical_information'] ?? [],
            []
        );

        $validated['physiotherapist_id'] = auth()->id();
        $validated['branch_id'] = $patient->branch_id;

        PhysiotherapyAssessment::updateOrCreate(
            ['patient_id' => $patient->id],
            array_merge($validated, ['patient_id' => $patient->id])
        );

        return redirect()->route('physiotherapy.assessments.index')
            ->with('success', 'Physiotherapy assessment saved successfully.');
    }

    public function edit(Patient $patient)
    {
        abort_if($this->isBranchScoped() && $patient->branch_id !== $this->branchId(), 403);

        $assessment = $patient->physiotherapyAssessment;

        abort_if(!$assessment, 404);

        return view('physiotherapy.assessments.form', [
            'patient' => $patient->load('branch'),
            'assessment' => $assessment,
            'formAction' => route('physiotherapy.assessments.update', $patient),
            'formMethod' => 'PUT',
            'pageTitle' => 'Edit Physiotherapy Assessment',
        ]);
    }

    public function update(Request $request, Patient $patient)
    {
        abort_if($this->isBranchScoped() && $patient->branch_id !== $this->branchId(), 403);

        $assessment = $patient->physiotherapyAssessment;

        abort_if(!$assessment, 404);

        $validated = $request->validate($this->validationRules());
        $validated['important_medical_information'] = $this->processImportantMedicalInformationUploads(
            $request,
            $patient,
            $validated['important_medical_information'] ?? [],
            $assessment->important_medical_information ?? []
        );
        $validated['physiotherapist_id'] = auth()->id();
        $validated['branch_id'] = $patient->branch_id;

        $assessment->update($validated);

        return redirect()->route('physiotherapy.assessments.index')
            ->with('success', 'Physiotherapy assessment updated successfully.');
    }

    protected function processImportantMedicalInformationUploads(
        Request $request,
        Patient $patient,
        array $importantMedicalInformation,
        array $existingImportantMedicalInformation
    ): array {
        $importantMedicalInformation = array_merge($existingImportantMedicalInformation, $importantMedicalInformation);

        foreach (['xrays', 'lab_results', 'bp_ecg_eeg'] as $section) {
            $files = $request->file("important_medical_information.{$section}_files", []);
            $existingFiles = $existingImportantMedicalInformation["{$section}_attachments"] ?? [];

            if (!is_array($existingFiles)) {
                $existingFiles = [];
            }

            $storedFiles = collect($files)->filter()->map(function ($file) use ($patient, $section) {
                return [
                    'name' => $file->getClientOriginalName(),
                    'path' => $file->store("physiotherapy-assessments/{$patient->id}/{$section}", 'public'),
                ];
            })->all();

            $importantMedicalInformation["{$section}_attachments"] = array_values(array_merge($existingFiles, $storedFiles));
            unset($importantMedicalInformation["{$section}_files"]);
        }

        return $importantMedicalInformation;
    }
}
