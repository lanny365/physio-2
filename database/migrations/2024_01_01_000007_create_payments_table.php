<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('cashier_id')->constrained('users')->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->enum('payment_type', ['cash', 'bank_transfer', 'pos']); // cash, bank, or pos
            $table->string('payment_reference')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('completed'); // pending, completed, failed
            $table->timestamps();
            
            $table->index(['patient_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
};
