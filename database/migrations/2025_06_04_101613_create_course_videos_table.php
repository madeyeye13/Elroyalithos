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
        Schema::create('course_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_module_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('video_url');
            $table->string('video_type')->default('mp4'); // mp4, youtube, vimeo, etc.
            $table->integer('duration')->default(0); // in seconds
            $table->integer('order_index');
            $table->string('thumbnail')->nullable();
            $table->boolean('is_preview')->default(false); // free preview
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['course_module_id', 'order_index']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_videos');
    }
};
