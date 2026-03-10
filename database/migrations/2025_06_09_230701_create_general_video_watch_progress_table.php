<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('general_video_watch_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('course_video_id')->constrained('general_course_videos')->onDelete('cascade');
            $table->decimal('progress_percentage', 5, 2)->default(0); // 0.00 to 100.00
            $table->integer('watch_time')->default(0); // in seconds
            $table->boolean('is_completed')->default(false);
            $table->timestamp('last_watched_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'course_video_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('general_video_watch_progress');
    }
};
