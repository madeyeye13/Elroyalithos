<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('course_enrollments', function (Blueprint $table) {
        $table->integer('current_progress')->default(0); // Adjust the type/default if needed
    });
}

public function down()
{
    Schema::table('course_enrollments', function (Blueprint $table) {
        $table->dropColumn('current_progress');
    });
}
};
