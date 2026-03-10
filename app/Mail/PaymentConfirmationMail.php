<?php
// app/Mail/PaymentConfirmationMail.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $fullName;
    public $amount;
    public $type;
    public $additionalData;

    /**
     * Create a new message instance.
     */
    public function __construct($fullName, $amount, $type, $additionalData = [])
    {
        $this->fullName = $fullName;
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
            subject: 'Payment Confirmation - Culinary Academy',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-confirmation',
            with: [
                'fullName' => $this->fullName,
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