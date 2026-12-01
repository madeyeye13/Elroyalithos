<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adds per-course package mode (single package vs Basic + Premium),
     * a uniform fee line, and a custom "includes" list for single-package courses.
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'package_mode')) {
                $table->string('package_mode', 20)->default('both')->after('duration_weeks');
            }
            if (!Schema::hasColumn('courses', 'uniform_fee')) {
                $table->decimal('uniform_fee', 12, 2)->default(0)->after('registration_fee');
            }
            if (!Schema::hasColumn('courses', 'package_name')) {
                $table->string('package_name')->nullable()->after('package_mode');
            }
            if (!Schema::hasColumn('courses', 'package_includes')) {
                $table->json('package_includes')->nullable()->after('package_name');
            }
        });

        Schema::table('course_prices', function (Blueprint $table) {
            if (!Schema::hasColumn('course_prices', 'uniform_fee')) {
                $table->decimal('uniform_fee', 12, 2)->default(0)->after('registration_fee');
            }
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            foreach (['package_mode', 'uniform_fee', 'package_name', 'package_includes'] as $column) {
                if (Schema::hasColumn('courses', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('course_prices', function (Blueprint $table) {
            if (Schema::hasColumn('course_prices', 'uniform_fee')) {
                $table->dropColumn('uniform_fee');
            }
        });
    }
};
