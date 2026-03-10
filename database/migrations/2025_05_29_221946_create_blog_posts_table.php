<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            
            // Basic Information
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt');
            $table->longText('content');
            $table->string('featured_image')->nullable();
            $table->json('gallery_images')->nullable(); // For multiple images
            
            // Author Information
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade');
            $table->string('author_name'); // Denormalized for performance
            $table->string('author_avatar')->nullable();
            $table->text('author_bio')->nullable();
            
            // Category & Tags
            $table->foreignId('category_id')->constrained('blog_categories');
            $table->json('tags')->nullable(); // Store as JSON array
            
            // SEO Fields
            $table->string('meta_title', 60)->nullable();
            $table->text('meta_description')->nullable(); // 150-160 chars recommended
            $table->json('meta_keywords')->nullable(); // Array of keywords
            $table->string('canonical_url')->nullable();
            $table->json('structured_data')->nullable(); // JSON-LD structured data
            
            // Open Graph / Social Media
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->enum('og_type', ['article', 'blog', 'website'])->default('article');
            
            // Twitter Card
            $table->enum('twitter_card_type', ['summary', 'summary_large_image'])->default('summary_large_image');
            $table->string('twitter_title')->nullable();
            $table->text('twitter_description')->nullable();
            $table->string('twitter_image')->nullable();
            
            // Content Analysis
            $table->integer('reading_time')->nullable(); // in minutes
            $table->integer('word_count')->nullable();
            $table->decimal('readability_score', 5, 2)->nullable(); // Flesch Reading Ease
            
            // Publishing
            $table->enum('status', ['draft', 'published', 'scheduled', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            
            // Engagement Metrics
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('likes_count')->default(0);
            $table->unsignedBigInteger('shares_count')->default(0);
            $table->unsignedBigInteger('comments_count')->default(0);
            
            // SEO Performance
            $table->decimal('bounce_rate', 5, 2)->nullable();
            $table->integer('avg_time_on_page')->nullable(); // in seconds
            $table->json('search_rankings')->nullable(); // Track keyword rankings
            
            // Content Flags
            $table->boolean('is_featured')->default(false);
            $table->boolean('allows_comments')->default(true);
            $table->boolean('is_evergreen')->default(false); // Timeless content
            
            // Timestamps
            $table->timestamps();
            $table->timestamp('last_modified_at')->nullable();
            
            // Indexes for Performance
            $table->index(['status', 'published_at']);
            $table->index(['category_id', 'status']);
            $table->index(['author_id', 'status']);
            $table->index(['is_featured', 'published_at']);
            $table->index('views_count');
            $table->fullText(['title', 'excerpt', 'content']); // Full-text search
        });

        Schema::create('blog_post_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blog_post_id')->constrained()->onDelete('cascade');
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('referrer')->nullable();
            $table->json('utm_parameters')->nullable(); // UTM tracking
            $table->integer('session_duration')->nullable(); // in seconds
            $table->timestamp('viewed_at');
            
            $table->index(['blog_post_id', 'viewed_at']);
            $table->index('ip_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_posts');
    }
};
