<?php
// app/Mail/AdminPaymentNotificationMail.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminPaymentNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $fullName;
    public $email;
    public $amount;
    public $type;
    public $additionalData;

    /**
     * Create a new message instance.
     */
    public function __construct($fullName, $email, $amount, $type, $additionalData = [])
    {
        $this->fullName = $fullName;
        $this->email = $email;
        $this->amount = $amount;
        $this->type = $type;
        $this->additionalData = $additionalData;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Payment Received - Culinary Academy',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-payment-notification',
            with: [
                'fullName' => $this->fullName,
                'email' => $this->email,
                'amount' => $this->amount,
                'formattedAmount' => '₦' . number_format($this->amount, 2),
                'type' => $this->type,
                'additionalData' => $this->additionalData,
                'paymentDate' => now()->format('F j, Y \a\t g:i A')
            ]
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}