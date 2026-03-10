<?php

namespace App\Mail;

use App\Models\CourseRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AbandonedCheckoutReminder1Mail extends Mailable
{
    use Queueable, SerializesModels;

    public CourseRegistration $registration;

    public function __construct(CourseRegistration $registration)
    {
        $this->registration = $registration;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'You left something behind — ' . $this->registration->course->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.abandoned-checkout-reminder-1',
            with: [
                'registration' => $this->registration,
                'course'       => $this->registration->course,
                'checkoutUrl'  => route('academy.course.checkout', $this->registration->course->slug),
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
