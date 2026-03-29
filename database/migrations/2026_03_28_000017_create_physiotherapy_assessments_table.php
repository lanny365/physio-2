<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('physiotherapy_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('physiotherapist_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->json('history_of_present_complaints')->nullable();
            $table->json('family_and_social_history')->nullable();
            $table->json('medical_history')->nullable();
            $table->json('general_observation')->nullable();
            $table->json('local_observation')->nullable();
            $table->json('upper_limb_range_of_motion')->nullable();
            $table->json('palpation')->nullable();
            $table->json('tests_and_measurement')->nullable();
            $table->json('functional_assessment_with_assistance')->nullable();
            $table->json('functional_assessment_without_assistance')->nullable();
            $table->string('bmi_result_category')->nullable();
            $table->string('ideal_weight_range')->nullable();
            $table->json('important_medical_information')->nullable();
            $table->json('clinical_problems')->nullable();
            $table->json('treatment_principles')->nullable();
            $table->text('short_term_goals')->nullable();
            $table->text('long_term_goals')->nullable();
            $table->json('means_of_treatment')->nullable();
            $table->json('treatment_plan')->nullable();
            $table->json('recommendations')->nullable();
            $table->text('additional_notes')->nullable();
            $table->timestamps();

            $table->unique('patient_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('physiotherapy_assessments');
    }
};
