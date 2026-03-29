<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->boolean('has_discount_override')->default(false)->after('patient_type');
            $table->decimal('discount_override_amount', 15, 2)->nullable()->after('has_discount_override');
            $table->string('discount_override_note')->nullable()->after('discount_override_amount');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'has_discount_override',
                'discount_override_amount',
                'discount_override_note',
            ]);
        });
    }
};
