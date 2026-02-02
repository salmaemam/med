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
        Schema::create('financial_transactions', function (Blueprint $table) {
            $table->id(); 

         
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name');
            $table->string('mobile_number');

    
            $table->enum('user_type', [
                'individual',   
                'store',      

            ]);
            $table->morphs('transactionable');
    
        
            $table->decimal('original_price', 10, 2);      // المبلغ الأساسي بدون ضريبة
            $table->decimal('tax_in_value', 10, 2);       // قيمة الضريبة %15
            $table->decimal('total_price', 10, 2);     // إجمالي المبلغ شامل الضريبة
            $table->decimal('system_profit', 10, 2);    // صافي ربح النظام

            $table->string('status')->default('success');
        
            $table->timestamp('transaction_date')->useCurrent();
            $table->string('payment_method')->nullable();
            $table->timestamp('transaction_id')->useCurrent();

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('financial_report');
    }
};
