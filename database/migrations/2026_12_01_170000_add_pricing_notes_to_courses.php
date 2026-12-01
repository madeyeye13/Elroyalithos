<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rich-text notes shown under the fee table on the course page
     * (e.g. "Why choose El Royalithos", important notes).
     */
    public function up(): void
    {
        if (!Schema::hasColumn('courses', 'pricing_notes')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->longText('pricing_notes')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('courses', 'pricing_notes')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->dropColumn('pricing_notes');
            });
        }
    }
};
