<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /* Run the migrations.
     */
    public function up(): void
    {
        Schema::table('interview_questions', function (Blueprint $table) {
            $table->boolean('is_scored')->default(false)->after('type');
            $table->json('options_with_scores')->nullable()->after('is_scored');
        });

        Schema::table('course_applications', function (Blueprint $table) {
            $table->integer('total_score')->default(0)->after('status');
        });
    }

    /* Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_applications', function (Blueprint $table) {
            $table->dropColumn('total_score');
        });

        Schema::table('interview_questions', function (Blueprint $table) {
            $table->dropColumn(['is_scored', 'options_with_scores']);
        });
    }
};
