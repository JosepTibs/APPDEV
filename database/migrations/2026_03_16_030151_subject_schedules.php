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
        Schema::create('subject_schedules', function (Blueprint $table) {
        $table->id();
        $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
        $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
        $table->enum('day_of_week',['M-T','TH-F', 'SAT', 'SUN', 'M-T-TH-F']);      
        $table->time('start_time');
        $table->time('end_time');
        $table->foreignId('section_id')->constrained('sections')->cascadeOnDelete();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('subject_schedules');
    }
};
