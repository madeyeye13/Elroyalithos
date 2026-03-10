<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPaymentStatusEnumOnCourseRegistrations extends Migration
{
    public function up(): void
    {
        Schema::table('course_registrations', function (Blueprint $table) {
            $table->enum('payment_status', [
                'pending', 'paid', 'failed', 'processing', 'partial', 'completed'
            ])->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('course_registrations', function (Blueprint $table) {
            $table->enum('payment_status', [
                'pending', 'paid', 'failed'
            ])->default('pending')->change();
        });
    }
}
