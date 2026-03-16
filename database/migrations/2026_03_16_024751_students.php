<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_number', 50)->unique();
            $table->string('grade_level', 50);
            $table->string('emergency_contact_number', 20)->nullable();
            $table->string('LRN', 100)->nullable();
            $table->date('birthdate')->nullable();
            $table->string('sex', 10)->nullable();
            $table->string('birthplace_province', 100)->nullable();
            $table->string('birthplace_town', 100)->nullable();
            $table->string('birthplace_barangay', 100)->nullable();
            $table->string('mother_name', 100)->nullable();
            $table->string('father_name', 100)->nullable();
            $table->string('guardian_name', 100)->nullable();
            $table->string('guardian_relationship', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
