<?php

namespace App\Jobs;

use App\Mail\ConsultationAdminNotificationMail;
use App\Mail\ConsultationConfirmationMail;
use App\Models\Consultation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendConsultationEmailsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60; // seconds between retries

    public function __construct(public Consultation $consultation) {}

    public function handle(): void
    {
        // 1. Confirmation email to the person who booked
        Mail::to($this->consultation->email)
            ->send(new ConsultationConfirmationMail($this->consultation));

        // 2. Admin notification email
        Mail::to(config('mail.admin_email', 'royalithos@gmail.com'))
            ->send(new ConsultationAdminNotificationMail($this->consultation));
    }

    public function failed(\Throwable $exception): void
    {
        // Optionally log or notify on permanent failure
        \Illuminate\Support\Facades\Log::error('SendConsultationEmailsJob failed', [
            'consultation_id' => $this->consultation->id,
            'error'           => $exception->getMessage(),
        ]);
    }
}