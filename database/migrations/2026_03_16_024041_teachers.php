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
         Schema::create('teachers', function (Blueprint $table) {
        $table->id();
        $table->string('teacher_id')->unique();
        $table->string('fname');
        $table->string('mname')->nullable();
        $table->string('lname');
        $table->string('sname')->nullable();
        $table->string('specialization');
        $table->enum('employment_status', ['Part-time', 'Full-time']);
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
