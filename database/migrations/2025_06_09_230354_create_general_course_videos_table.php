<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('general_course_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('general_course_id')->constrained('general_courses')->onDelete('cascade');
            $table->foreignId('general_course_module_id')->constrained('general_course_modules')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('video_file')->nullable(); // for uploaded videos
            $table->string('video_url')->nullable(); // for external URLs
            $table->integer('duration')->default(0); // in minutes
            $table->integer('order_index')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('general_course_videos');
    }
};