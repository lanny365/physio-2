<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE admissions
            MODIFY admission_type ENUM('in_patient', 'out_patient') NOT NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE admissions
            MODIFY admission_type ENUM('inward', 'outward') NOT NULL
        ");
    }
};
