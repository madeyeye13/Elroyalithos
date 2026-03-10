<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('short_description');
            $table->text('description');
            $table->string('image')->nullable();
            $table->longText('outline'); // For rich text content
            $table->string('duration_weeks');
            $table->decimal('course_fee', 10, 2);
            $table->decimal('discounted_price', 10, 2);
            $table->decimal('registration_fee', 10, 2);
            $table->decimal('hostel_fee', 10, 2)->nullable();
            $table->boolean('has_certificate')->default(true);
            $table->boolean('has_hostel_option')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            
            // SEO Fields
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            
            // Additional SEO
            $table->string('canonical_url')->nullable();
            $table->json('schema_markup')->nullable(); // JSON-LD structured data
            
            $table->timestamps();
            
            // Indexes
            $table->index(['is_active', 'sort_order']);
            $table->index('slug');
        });
    }

    public function down()
    {
        Schema::dropIfExists('courses');
    }
};
