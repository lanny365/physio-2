<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->after('role_id')->constrained('branches')->nullOnDelete();
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->after('id')->constrained('branches')->nullOnDelete();
            $table->string('referrer_name')->nullable()->after('email');
            $table->string('referrer_phone')->nullable()->after('referrer_name');
            $table->string('patient_type')->default('out_patient')->after('next_of_kin_email');
            $table->boolean('receive_sms')->default(false)->after('patient_type');
            $table->boolean('receive_email')->default(false)->after('receive_sms');
        });

        Schema::table('wards', function (Blueprint $table) {
            $table->string('ward_type')->default('shared')->after('ward_name');
        });

        Schema::table('admissions', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->after('id')->constrained('branches')->nullOnDelete();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->after('id')->constrained('branches')->nullOnDelete();
            $table->foreignId('bank_account_id')->nullable()->after('cashier_id')->constrained('bank_accounts')->nullOnDelete();
            $table->foreignId('billing_range_id')->nullable()->after('bank_account_id')->constrained('billing_ranges')->nullOnDelete();
            $table->string('billing_category')->nullable()->after('amount');
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->after('id')->constrained('branches')->nullOnDelete();
            $table->foreignId('gl_account_id')->nullable()->after('user_id')->constrained('gl_accounts')->nullOnDelete();
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->after('id')->constrained('branches')->nullOnDelete();
            $table->foreignId('gl_account_id')->nullable()->after('user_id')->constrained('gl_accounts')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('gl_account_id');
            $table->dropConstrainedForeignId('branch_id');
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('gl_account_id');
            $table->dropConstrainedForeignId('branch_id');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('billing_range_id');
            $table->dropConstrainedForeignId('bank_account_id');
            $table->dropConstrainedForeignId('branch_id');
            $table->dropColumn('billing_category');
        });

        Schema::table('admissions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('branch_id');
        });

        Schema::table('wards', function (Blueprint $table) {
            $table->dropColumn('ward_type');
        });

        Schema::table('patients', function (Blueprint $table) {
            $table->dropConstrainedForeignId('branch_id');
            $table->dropColumn([
                'referrer_name',
                'referrer_phone',
                'patient_type',
                'receive_sms',
                'receive_email',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('branch_id');
        });
    }
};
