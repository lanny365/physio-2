<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('wards', function (Blueprint $table) {
            $table->id();
            $table->string('ward_name');
            $table->text('description')->nullable();
            $table->integer('capacity'); // number of beds
            $table->decimal('inward_charge', 10, 2); // charge for inward patient
            $table->decimal('outward_charge', 10, 2); // charge for outward patient
            $table->decimal('discount_rate', 5, 2)->default(0); // discount percentage
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('wards');
    }
};
