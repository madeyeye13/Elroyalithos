<?php

namespace App\Jobs;

use App\Mail\NewsletterEmail;
use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendNewsletterJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300; // 5 minutes timeout
    public $tries = 3; // Retry 3 times on failure

    protected string $subject;
    protected string $content;
    protected array $subscribers;

    public function __construct(string $subject, string $content, array $subscribers)
    {
        $this->subject = $subject;
        $this->content = $content;
        $this->subscribers = $subscribers;
    }

    public function handle(): void
    {
        $sent = 0;
        $failed = 0;

        foreach ($this->subscribers as $subscriberData) {
            try {
                // Reconstruct subscriber model from array data
                $subscriber = new NewsletterSubscriber($subscriberData);
                $subscriber->id = $subscriberData['id'];
                $subscriber->exists = true;

                Mail::to($subscriber->email)->send(new NewsletterEmail(
                    $this->subject,
                    $this->content,
                    $subscriber
                ));
                
                $sent++;
                
                // Small delay to be gentle on mail server
                usleep(50000); // 0.05 seconds
                
            } catch (\Exception $e) {
                Log::error("Failed to send newsletter to {$subscriberData['email']}: " . $e->getMessage());
                $failed++;
            }
        }

        Log::info("Newsletter batch completed: {$sent} sent, {$failed} failed");
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Newsletter job failed: ' . $exception->getMessage());
    }
}