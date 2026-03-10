<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('course_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            
            // Student Information
            $table->string('admission_number')->unique()->nullable(); // Will be generated after payment
            $table->string('full_name');
            $table->string('email');
            $table->date('date_of_birth');
            $table->string('phone_number');
            $table->string('qualification')->nullable();
            
            // Location Information
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            
            // Course Related
            $table->enum('culinary_skills', ['yes', 'no']);
            $table->enum('referral_source', ['instagram', 'facebook', 'tiktok', 'google', 'friend', 'others'])->nullable();
            $table->date('training_start_date');
            
            // Payment Information
            $table->enum('payment_type', ['full', 'upfront']); // 70% or full payment
            $table->boolean('include_hostel')->default(false);
            $table->decimal('course_fee', 10, 2); // Original course fee at time of registration
            $table->decimal('discounted_price', 10, 2)->nullable(); // Discounted price if applicable
            $table->decimal('registration_fee', 10, 2);
            $table->decimal('hostel_fee', 10, 2)->nullable();
            $table->decimal('total_amount', 10, 2); // Final amount to be paid
            $table->decimal('amount_to_pay', 10, 2); // Amount student needs to pay (70% or full)
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('balance_amount', 10, 2)->default(0); // Remaining amount if upfront payment
            
            // Paystack Integration
            $table->string('paystack_reference')->unique()->nullable();
            $table->string('paystack_access_code')->nullable();
            $table->json('paystack_response')->nullable(); // Store full Paystack response
            
            // Payment Status
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            $table->enum('admission_status', ['pending', 'admitted', 'cancelled'])->default('pending');
            $table->timestamp('payment_completed_at')->nullable();
            $table->timestamp('admitted_at')->nullable();
            
            // Additional Information
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable(); // Store additional data as needed
            
            $table->timestamps();
            
            // Indexes
            $table->index(['course_id', 'admission_status']);
            $table->index(['email', 'course_id']);
            $table->index('paystack_reference');
            $table->index('admission_number');
            $table->index('payment_status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('course_registrations');
    }
};