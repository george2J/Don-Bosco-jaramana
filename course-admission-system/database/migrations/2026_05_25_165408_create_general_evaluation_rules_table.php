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
        Schema::create('general_evaluation_rules', function (Blueprint $table) {
            $table->id();

            // الدورة المرتبط فيها التقييم
            $table->foreignId('course_id')
                ->constrained()
                ->cascadeOnDelete();

            // الحقل الذي سيتم تقييمه
            $table->string('field_name');

            // نوع الشرط
            $table->string('condition_type');

            // القيمة المطلوبة
            $table->string('condition_value');

            // عدد النقاط
            $table->integer('points');

            // هل القاعدة مفعلة؟
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_evaluation_rules');
    }
};
