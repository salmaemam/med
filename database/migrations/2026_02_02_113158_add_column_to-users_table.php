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
        Schema::table("users" , function(Blueprint $table){
                $table->foreignId('specialization_section_id')->nullable()->constrained('sections');
            $table->foreignId('specialization_sub_section_id')->nullable()->constrained('sub_sections');
         
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('user_details', function (Blueprint $table) {
            // Recreate the columns
            $table->foreignId('specialization_section_id')->constrained('sections');
            $table->foreignId('specialization_sub_section_id')->constrained('sub_sections');
        });
    }
};
