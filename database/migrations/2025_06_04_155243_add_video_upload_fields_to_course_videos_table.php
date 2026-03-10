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
        Schema::table('course_videos', function (Blueprint $table) {
            // Add new columns for video upload functionality
            $table->string('video_source')->default('url')->after('video_url'); // 'url', 'upload', 'embedded'
            $table->string('video_file')->nullable()->after('video_source'); // For uploaded videos
            $table->text('embedded_code')->nullable()->after('video_file'); // For embedded videos
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_videos', function (Blueprint $table) {
            $table->dropColumn(['video_source', 'video_file', 'embedded_code']);
        });
    }
};