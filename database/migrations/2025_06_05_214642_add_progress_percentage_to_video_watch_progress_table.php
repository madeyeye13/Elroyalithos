<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProgressPercentageToVideoWatchProgressTable extends Migration
{
    public function up()
    {
        Schema::table('video_watch_progress', function (Blueprint $table) {
           $table->decimal('progress_percentage', 5, 2)->default(0.00)->after('course_video_id');

            // Replace 'last_column_name' with the actual last column in your table,
            // or remove ->after(...) if unsure
        });
    }

    public function down()
    {
        Schema::table('video_watch_progress', function (Blueprint $table) {
            $table->dropColumn('progress_percentage');
        });
    }
}
