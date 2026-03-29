<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('ward_id')->constrained('wards')->onDelete('cascade');
            $table->enum('admission_type', ['in_patient', 'out_patient']); // patient billing options
            $table->dateTime('admission_date');
            $table->dateTime('discharge_date')->nullable();
            $table->text('admission_notes')->nullable();
            $table->string('status')->default('active'); // active, discharged, cancelled
            $table->timestamps();
            
            $table->index(['patient_id', 'admission_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('admissions');
    }
};
