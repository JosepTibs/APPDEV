<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100);
            $table->string('contact_number', 20);
            $table->string('email_address');
            $table->string('physical_address');
            $table->string('avatar');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at');
            
            // STI Discriminator
            $table->string('profile_type', 20); // 'student', 'staff', 'parent'
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
