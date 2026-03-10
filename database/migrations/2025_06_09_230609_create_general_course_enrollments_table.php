<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('general_course_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('general_course_id')->constrained('general_courses')->onDelete('cascade');
            $table->foreignId('general_course_access_code_id')->constrained('general_course_access_codes')->onDelete('cascade');
            $table->timestamp('enrolled_at');
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'general_course_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('general_course_enrollments');
    }
};
