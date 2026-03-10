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
        // Main e_courses table
        Schema::create('e_courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('extended_description')->nullable();
            $table->string('instructor_name');
            $table->string('instructor_avatar')->nullable();
            $table->string('course_image')->nullable();
            
            // Multi-currency pricing
            $table->decimal('price', 10, 2);
            $table->string('currency', 3)->default('NGN'); // NGN, USD, GBP, EUR, GHS
            $table->decimal('original_price', 10, 2)->nullable();
            $table->string('original_currency', 3)->nullable();
            
            // Store converted prices for performance (updated via exchange rate API)
            $table->json('price_conversions')->nullable(); // {"USD": 25.50, "GBP": 20.30, "EUR": 23.40, "GHS": 290.00}
            
            $table->decimal('rating', 2, 1)->default(0.0);
            $table->integer('rating_count')->default(0);
            $table->integer('total_duration')->default(0); // in minutes
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            
            // SEO Meta fields (will be auto-generated if null)
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('og_image')->nullable();
            $table->text('seo_schema_markup')->nullable(); // JSON-LD structured data
            
            $table->timestamps();
            
            $table->index(['is_active', 'is_featured']);
            $table->index('rating');
            $table->index('currency');
        });

    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('e_courses');
    }
};
