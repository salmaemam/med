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
         Schema::table('user_details', function (Blueprint $table) {
            // Drop the foreign keys first
     /*        $table->dropForeign(['specialization_section_id']);
            $table->dropForeign(['specialization_sub_section_id']);

            // Then drop the columns
            $table->dropColumn(['specialization_section_id', 'specialization_sub_section_id']);
       */  });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_details', function (Blueprint $table) {
            //
        });
    }
};
