<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Double opt-in: new subscribers must click a confirmation link before they receive
     * newsletters. Also records sign-ups switched off as suspected spam.
     */
    public function up(): void
    {
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            if (!Schema::hasColumn('newsletter_subscribers', 'confirm_token')) {
                $table->string('confirm_token', 64)->nullable()->index();
            }
            if (!Schema::hasColumn('newsletter_subscribers', 'confirmed_at')) {
                $table->timestamp('confirmed_at')->nullable();
            }
            if (!Schema::hasColumn('newsletter_subscribers', 'confirmation_sent_at')) {
                $table->timestamp('confirmation_sent_at')->nullable();
            }
            if (!Schema::hasColumn('newsletter_subscribers', 'spam_flagged_at')) {
                $table->timestamp('spam_flagged_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            foreach (['confirm_token', 'confirmed_at', 'confirmation_sent_at', 'spam_flagged_at'] as $column) {
                if (Schema::hasColumn('newsletter_subscribers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
