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
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string("name")->unique();
            $table->foreignId("city_id")->references("id")->on("cities")->onDelete("cascade");
            $table->foreignId("store_id")->references("id")->on("users")->onDelete("cascade");
            $table->boolean("is_published")->default(1);
            $table->foreignId("package_id")->references("id")->on("packages")->onDelete("cascade");
            $table->string("Hospitality");
            $table->string("notes");
            $table->timestamp("start_at");
            $table->timestamp("end_at");
            $table->string("lat");
            $table->string("lng");
            $table->string("address");
            $table->String("status");
            $table->decimal("package_price");
            $table->decimal("tax_in_value");
            $table->string("rejection_reason")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
