<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->string('preferred_billing_mode')->nullable()->after('discount_override_note');
            $table->foreignId('preferred_billing_range_id')->nullable()->after('preferred_billing_mode')->constrained('billing_ranges')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropConstrainedForeignId('preferred_billing_range_id');
            $table->dropColumn('preferred_billing_mode');
        });
    }
};
