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
        Schema::create('subscription_extentions', function (Blueprint $table) {
            $table->id();
            $table->foreignId("subscription_id")->references("id")->on("user_subscriptions")->cascadeOnDelete();
            $table->string("extention_days");
            $table->string("extention_reason")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_extentions');
    }
};
