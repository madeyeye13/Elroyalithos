<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // The apply form no longer asks for a start date, so new registrations leave it empty.
    public function up(): void
    {
        Schema::table('course_registrations', function (Blueprint $table) {
            $table->date('training_start_date')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Left nullable on purpose: making it required again would fail for registrations without a date.
    }
};
