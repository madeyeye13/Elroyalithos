<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeVideoUrlNullableInCourseVideos extends Migration
{
    public function up()
    {
        Schema::table('course_videos', function (Blueprint $table) {
            $table->string('video_url')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('course_videos', function (Blueprint $table) {
            $table->string('video_url')->nullable(false)->change();
        });
    }
}
