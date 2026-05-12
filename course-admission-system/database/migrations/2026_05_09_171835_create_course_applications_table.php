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
        Schema::create('course_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')
            ->constrained()
            ->cascadeOnDelete();
            $table->string("full_name");
            $table->string("phone");
            $table->unsignedTinyInteger("age")->nullable();
            $table->string("email")->nullable();
            $table->string("city");
            $table->string("education")->nullable();
            $table->text("experience")->nullable();
            $table->text("reason");
            $table->text("availability")->nullable();
            $table->text("notes")->nullable();
            $table->enum("status", [
                "new",
                "under_review",
                "eligible_for_interview",
                "contacted",
                "interview_scheduled",
                "interview_completed",
                "accepted",
                "rejected",
                "waiting_list",
                "cancelled"
            ])->default("new");
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_applications');
    }
};
