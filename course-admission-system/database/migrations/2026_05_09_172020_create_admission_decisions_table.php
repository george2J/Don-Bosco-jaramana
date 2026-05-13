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
        Schema::create('admission_decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')
            ->unique()
            ->constrained('course_applications')
            ->cascadeOnDelete()
            ->index();
            $table->enum("decision", [
                "accepted",
                "rejected",
                "waiting_list",
                "follow_up"
            ])->default("waiting_list");
            $table->text("reason")->nullable();
            $table->text("notes")->nullable();
            $table->timestamp("decided_at")->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admission_decisions');
    }
};
