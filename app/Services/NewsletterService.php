<?php

namespace App\Services;

use App\Models\NewsletterSubscriber;
use App\Mail\NewsletterEmail;
use App\Mail\NewsletterSubscriptionConfirmation;
use App\Mail\NewsletterAdminNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use App\Jobs\SendNewsletterJob;

class NewsletterService
{
    public function subscribe(string $email, ?string $name = null, ?string $ipAddress = null, ?string $userAgent = null): array
    {
        // Check if already subscribed
        $existingSubscriber = NewsletterSubscriber::where('email', $email)->first();
        
        if ($existingSubscriber && $existingSubscriber->is_active) {
            return [
                'success' => false,
                'message' => 'You are already subscribed to our newsletter!'
            ];
        }
        
        if ($existingSubscriber && !$existingSubscriber->is_active) {
            $existingSubscriber->resubscribe();
            $subscriber = $existingSubscriber;
        } else {
            $subscriber = NewsletterSubscriber::create([
                'email' => $email,
                'name' => $name,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
            ]);
        }
        
        try {
            // Send confirmation email
            Mail::to($subscriber->email)->send(new NewsletterSubscriptionConfirmation($subscriber));
            
            // Send admin notification
            $adminEmail = config('mail.admin_email', 'admin@example.com');
            if ($adminEmail) {
                Mail::to($adminEmail)->send(new NewsletterAdminNotification($subscriber));
            }
            
            return [
                'success' => true,
                'message' => 'Thanks for subscribing! Check your email for confirmation.',
                'subscriber' => $subscriber
            ];
        } catch (\Exception $e) {
            Log::error('Newsletter subscription email failed: ' . $e->getMessage());
            
            return [
                'success' => true,
                'message' => 'Successfully subscribed to our newsletter!',
                'subscriber' => $subscriber
            ];
        }
    }
    
    /**
     * Send newsletter using queue for better performance
     */
    public function sendNewsletterAsync(string $subject, string $content): array
    {
        $subscribers = NewsletterSubscriber::active()->get();
        
        if ($subscribers->isEmpty()) {
            return [
                'success' => false,
                'message' => 'No active subscribers found.'
            ];
        }
        
        // Queue newsletter jobs in batches of 50
        $batches = $subscribers->chunk(50);
        $totalSubscribers = $subscribers->count();
        
        foreach ($batches as $batch) {
            SendNewsletterJob::dispatch($subject, $content, $batch->toArray());
        }
        
        return [
            'success' => true,
            'message' => "Newsletter queued for {$totalSubscribers} subscribers.",
            'stats' => [
                'queued' => $totalSubscribers,
                'batches' => $batches->count()
            ]
        ];
    }
    
    /**
     * Send newsletter immediately (synchronous) - use for small lists or testing
     */
    public function sendNewsletterNow(string $subject, string $content): array
    {
        $subscribers = NewsletterSubscriber::active()->get();
        
        if ($subscribers->isEmpty()) {
            return [
                'success' => false,
                'message' => 'No active subscribers found.'
            ];
        }
        
        $sent = 0;
        $failed = 0;
        
        // Process in chunks to avoid memory issues
        $subscribers->chunk(10)->each(function ($chunk) use ($subject, $content, &$sent, &$failed) {
            foreach ($chunk as $subscriber) {
                try {
                    Mail::to($subscriber->email)->send(new NewsletterEmail($subject, $content, $subscriber));
                    $sent++;
                    
                    // Small delay to avoid overwhelming mail server
                    usleep(100000); // 0.1 second delay
                } catch (\Exception $e) {
                    Log::error("Failed to send newsletter to {$subscriber->email}: " . $e->getMessage());
                    $failed++;
                }
            }
        });
        
        return [
            'success' => true,
            'message' => "Newsletter sent to {$sent} subscribers." . ($failed > 0 ? " {$failed} failed." : ""),
            'stats' => [
                'sent' => $sent,
                'failed' => $failed,
                'total' => $subscribers->count()
            ]
        ];
    }
    
    /**
     * Send newsletter to specific subscribers
     */
    public function sendNewsletterToList(string $subject, string $content, array $subscriberIds): array
    {
        $subscribers = NewsletterSubscriber::active()->whereIn('id', $subscriberIds)->get();
        
        if ($subscribers->isEmpty()) {
            return [
                'success' => false,
                'message' => 'No active subscribers found for the specified IDs.'
            ];
        }
        
        $sent = 0;
        $failed = 0;
        
        foreach ($subscribers as $subscriber) {
            try {
                Mail::to($subscriber->email)->send(new NewsletterEmail($subject, $content, $subscriber));
                $sent++;
            } catch (\Exception $e) {
                Log::error("Failed to send newsletter to {$subscriber->email}: " . $e->getMessage());
                $failed++;
            }
        }
        
        return [
            'success' => true,
            'message' => "Newsletter sent to {$sent} subscribers." . ($failed > 0 ? " {$failed} failed." : ""),
            'stats' => [
                'sent' => $sent,
                'failed' => $failed,
                'total' => $subscribers->count()
            ]
        ];
    }
    
    public function getSubscriberStats(): array
    {
        return [
            'total' => NewsletterSubscriber::count(),
            'active' => NewsletterSubscriber::active()->count(),
            'inactive' => NewsletterSubscriber::inactive()->count(),
            'today' => NewsletterSubscriber::whereDate('subscribed_at', today())->count(),
            'this_week' => NewsletterSubscriber::where('subscribed_at', '>=', now()->startOfWeek())->count(),
            'this_month' => NewsletterSubscriber::where('subscribed_at', '>=', now()->startOfMonth())->count(),
        ];
    }
}