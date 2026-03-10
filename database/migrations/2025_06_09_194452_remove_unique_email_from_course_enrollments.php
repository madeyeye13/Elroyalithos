<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_enrollments', function (Blueprint $table) {
            $table->dropUnique(['email']); // Remove the unique constraint
            $table->index(['email', 'payment_status']); // Add composite index
        });
    }

    public function down(): void
    {
        Schema::table('course_enrollments', function (Blueprint $table) {
            $table->dropIndex('course_enrollments_email_payment_status_index'); // Drop by name
            $table->unique('email'); // Restore unique
        });
    }
};
