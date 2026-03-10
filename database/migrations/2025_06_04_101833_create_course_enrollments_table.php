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
        Schema::create('course_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('e_course_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('paid_amount', 10, 2);
            $table->string('paid_currency', 3)->default('NGN'); // Currency user actually paid in
            $table->string('payment_status')->default('pending'); // pending, completed, failed, refunded
            $table->string('payment_reference')->nullable();
            $table->timestamp('enrolled_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('progress_percentage')->default(0);
            $table->json('watched_videos')->nullable(); // Array of watched video IDs
            $table->json('downloaded_resources')->nullable(); // Array of downloaded resource IDs
            $table->timestamps();
            
            $table->unique(['e_course_id', 'user_id']);
            $table->index(['user_id', 'payment_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_enrollments');
    }
};
