<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('expense_name');
            $table->text('description')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('category'); // medical, utilities, staff, transport, etc
            $table->date('expense_date');
            $table->string('payment_method'); // cash, bank, check
            $table->string('reference_number')->nullable();
            $table->string('status')->default('posted'); // draft, posted
            $table->timestamps();
            
            $table->index(['expense_date', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('expenses');
    }
};
