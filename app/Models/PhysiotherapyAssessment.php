<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhysiotherapyAssessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'physiotherapist_id',
        'branch_id',
        'history_of_present_complaints',
        'family_and_social_history',
        'medical_history',
        'general_observation',
        'local_observation',
        'upper_limb_range_of_motion',
        'palpation',
        'tests_and_measurement',
        'functional_assessment_with_assistance',
        'functional_assessment_without_assistance',
        'bmi_result_category',
        'ideal_weight_range',
        'important_medical_information',
        'clinical_problems',
        'treatment_principles',
        'short_term_goals',
        'long_term_goals',
        'means_of_treatment',
        'treatment_plan',
        'recommendations',
        'additional_notes',
    ];

    protected $casts = [
        'history_of_present_complaints' => 'array',
        'family_and_social_history' => 'array',
        'medical_history' => 'array',
        'general_observation' => 'array',
        'local_observation' => 'array',
        'upper_limb_range_of_motion' => 'array',
        'palpation' => 'array',
        'tests_and_measurement' => 'array',
        'functional_assessment_with_assistance' => 'array',
        'functional_assessment_without_assistance' => 'array',
        'important_medical_information' => 'array',
        'clinical_problems' => 'array',
        'treatment_principles' => 'array',
        'means_of_treatment' => 'array',
        'treatment_plan' => 'array',
        'recommendations' => 'array',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function physiotherapist()
    {
        return $this->belongsTo(User::class, 'physiotherapist_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
