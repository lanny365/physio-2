<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('entry_date');
            $table->string('reference');
            $table->text('description');
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('credit', 15, 2)->default(0);
            $table->string('account_type'); // asset, liability, equity, income, expense
            $table->string('status')->default('posted'); // draft, posted
            $table->timestamps();
            
            $table->index(['entry_date', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('journal_entries');
    }
};
