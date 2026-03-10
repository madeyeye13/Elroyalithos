<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminCourseNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $course;
    public $enrollment;
    public $paymentAmount;
    public $currency;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, $course, $enrollment, $paymentAmount, $currency)
    {
        $this->user = $user;
        $this->course = $course;
        $this->enrollment = $enrollment;
        $this->paymentAmount = $paymentAmount;
        $this->currency = $currency;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject('New Course Purchase - ' . $this->course->title)
                    ->view('emails.admin-course-notification')
                    ->with([
                        'user' => $this->user,
                        'course' => $this->course,
                        'enrollment' => $this->enrollment,
                        'paymentAmount' => $this->paymentAmount,
                        'currency' => $this->currency,
                    ]);
    }
}