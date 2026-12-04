<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Newsletter campaigns that are sent in daily batches
     * (e.g. 100 subscribers today, the next 100 tomorrow ...).
     */
    public function up(): void
    {
        Schema::create('newsletter_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->longText('content');
            $table->unsignedBigInteger('blog_post_id')->nullable()->index();
            $table->unsignedInteger('daily_limit')->default(100);
            $table->unsignedTinyInteger('send_hour')->default(9);
            $table->date('starts_on');
            $table->string('status', 20)->default('scheduled'); // scheduled | paused | completed
            $table->unsignedInteger('total_recipients')->default(0);
            $table->unsignedInteger('sent_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->timestamp('last_sent_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('newsletter_campaign_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('newsletter_campaign_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('newsletter_subscriber_id');
            $table->string('status', 20)->default('pending'); // pending | sent | failed | skipped
            $table->timestamp('sent_at')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();

            $table->unique(['newsletter_campaign_id', 'newsletter_subscriber_id'], 'campaign_subscriber_unique');
            $table->index(['newsletter_campaign_id', 'status'], 'campaign_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_campaign_recipients');
        Schema::dropIfExists('newsletter_campaigns');
    }
};
