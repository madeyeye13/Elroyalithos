<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('general_course_access_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('general_course_id')->constrained('general_courses')->onDelete('cascade');
            $table->string('code')->unique();
            $table->integer('max_uses')->default(20);
            $table->integer('current_uses')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('general_course_access_codes');
    }
};
