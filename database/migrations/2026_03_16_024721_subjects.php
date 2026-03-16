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
         Schema::create('subjects', function (Blueprint $table) {
        $table->id();
        $table->string('Code')->unique();
        $table->string('name');
        $table->string('Description');
        
        
        $table->timestamps();
        $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();


        // $table->foreign('instructor_id')->references('id')->cascadeOnDelete()->cascadeOnUpdate();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
