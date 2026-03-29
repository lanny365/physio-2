<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patient_wallets', function (Blueprint $table) {
            $table->foreignId('liability_gl_account_id')->nullable()->after('patient_id')->constrained('gl_accounts')->nullOnDelete();
            $table->foreignId('income_gl_account_id')->nullable()->after('liability_gl_account_id')->constrained('gl_accounts')->nullOnDelete();
            $table->decimal('recognized_debit_amount', 15, 2)->default(0)->after('bank_balance');
        });

        Schema::create('patient_wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_wallet_id')->constrained('patient_wallets')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->foreignId('liability_gl_account_id')->nullable()->constrained('gl_accounts')->nullOnDelete();
            $table->foreignId('income_gl_account_id')->nullable()->constrained('gl_accounts')->nullOnDelete();
            $table->date('transaction_date');
            $table->string('transaction_type');
            $table->string('source')->nullable();
            $table->string('reference')->nullable();
            $table->string('channel')->nullable();
            $table->text('description')->nullable();
            $table->decimal('deposit_amount', 15, 2)->default(0);
            $table->decimal('withdrawal_amount', 15, 2)->default(0);
            $table->decimal('net_effect', 15, 2)->default(0);
            $table->timestamps();

            $table->index(['patient_id', 'transaction_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_wallet_transactions');

        Schema::table('patient_wallets', function (Blueprint $table) {
            $table->dropConstrainedForeignId('liability_gl_account_id');
            $table->dropConstrainedForeignId('income_gl_account_id');
            $table->dropColumn('recognized_debit_amount');
        });
    }
};
