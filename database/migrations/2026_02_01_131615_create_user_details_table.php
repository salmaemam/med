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
        Schema::create('user_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
         //   $table->string('profile_logo')->nullable();
            $table->string('professional_title');
            $table->string('medical_license_number');
            $table->date('license_issue_date');
            $table->date('license_expiry_date');
            $table->string('license_image');
            $table->string('hospital_name');
            $table->string('hospital_license_number');
            $table->string("nationalId")->nullable();

            //$table->string('signature')->nullable();
            $table->foreignId('specialization_section_id')->constrained('sections');
            $table->foreignId('specialization_sub_section_id')->constrained('sub_sections');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_details');
    }
};
