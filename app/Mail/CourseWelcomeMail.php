<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CourseWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $password;
    public $course;
    public $dashboardUrl;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, $password, $course, $dashboardUrl)
    {
        $this->user = $user;
        $this->password = $password;
        $this->course = $course;
        $this->dashboardUrl = $dashboardUrl;
        
        // Log the mail construction
        Log::info('CourseWelcomeMail constructed', [
            'user_email' => $user->email,
            'course_title' => $course->title,
            'has_password' => !empty($password)
        ]);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        Log::info('Building CourseWelcomeMail', [
            'user_email' => $this->user->email,
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name')
        ]);

        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject('Welcome! Your course is ready - ' . $this->course->title)
                    ->view('emails.course-welcome')
                    ->with([
                        'user' => $this->user,
                        'password' => $this->password,
                        'course' => $this->course,
                        'dashboardUrl' => $this->dashboardUrl,
                    ]);
    }
}