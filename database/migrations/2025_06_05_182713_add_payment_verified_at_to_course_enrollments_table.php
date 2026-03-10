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
        $table->timestamp('payment_verified_at')->nullable()->after('bio');
    });
}

public function down()
{
    Schema::table('course_enrollments', function (Blueprint $table) {
        $table->dropColumn('payment_verified_at');
    });
}
};
