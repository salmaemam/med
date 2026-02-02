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
        Schema::create('admin_notfications', function (Blueprint $table) {
            $table->id();
              // عناوين الإشعار
            $table->string('title_ar', 50); // الحد الأقصى 50 حرف
            $table->string('title_en', 50);

            // محتوى الإشعار
            $table->string('content_ar', 100);
            $table->string('content_en', 100);

            // نوع المرسل إليه (يمكن اختيار أكثر من قيمة، خزنه JSON)
            $table->string('recipient_type')->nullable();

            // اسم المستخدم المستلم (يمكن اختيار أكثر من اسم أو الكل، خزنه JSON)
            $table->json('recipient_user_ids')->nullable();

            // الحالة (مثلاً: active, sent, draft)
            $table->string('status')->default('active');

            // بيانات إضافية أي شيء نهاية أو خيارات مستقبلية، مخزن JSON
            $table->json('extra_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_notfications');
    }
};
