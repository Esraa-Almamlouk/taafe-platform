<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('patient_requests', function (Blueprint $table) {
            //general info
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('id_number');
            $table->date('birthdate');
            $table->string('gender');
            $table->string('marital_status');
            $table->string('employment_status');
            //contact info
            $table->string('primary_phone');
            $table->string('secondary_phone');
            $table->string('city');
            //cancer info
            $table->string('cancer_type');
            $table->string('cancer_stage');
            $table->date('diagnosis_date');
            $table->string('treatment_plan');
            $table->string('request_type');
            $table->binary('medical_reports')->nullable();
            $table->string('status');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_requests');
    }
};
