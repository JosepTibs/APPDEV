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
        //
        Schema::create('subject_enrolled', function (Blueprint $table) {
        $table->id();
        $table->foreignId('enrollment_id')->constrained('enrollments')->cascadeOnDelete();
        $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
        $table->foreignId('subject_schedule')->constrained('subject_schedules')->cascadeOnDelete();
        $table->decimal('first quarter grade', 5, 2)->nullable();
        $table->decimal('second quarter grade', 5, 2)->nullable();
        $table->decimal('third quarter grade', 5, 2)->nullable();
        $table->decimal('fourth quarter grade', 5, 2)->nullable();
        $table->decimal('General Average', 5, 2)->nullable();
        $table->enum('status',['enrolled', 'completed','dropped','incomplete','failed'])->default('enrolled'); 
        $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
