<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->integer('age');
            $table->enum('sex', ['M', 'F', 'Other']);
            $table->string('address');
            $table->string('card_number')->nullable()->unique();
            $table->date('date_opened');
            $table->date('birthday');
            $table->string('profile_picture')->nullable();
            $table->string('phone_number');
            $table->string('email')->nullable();
            $table->text('diagnosis')->nullable();
            $table->string('next_of_kin_name');
            $table->string('next_of_kin_address');
            $table->string('next_of_kin_phone');
            $table->string('next_of_kin_email')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('patients');
    }
};
