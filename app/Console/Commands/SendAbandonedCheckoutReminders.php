<?php

namespace App\Console\Commands;

use App\Mail\AbandonedCheckoutReminder1Mail;
use App\Mail\AbandonedCheckoutReminder2Mail;
use App\Models\CourseRegistration;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendAbandonedCheckoutReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Timing is controlled by two constants you can freely adjust:
     *   REMINDER_1_AFTER_MINUTES  — minutes after registration to send first reminder  (default: 180 = 3 hours)
     *   REMINDER_2_AFTER_MINUTES  — minutes after registration to send second reminder (default: 1200 = 20 hours)
     *
     * The second reminder is only ever sent if the first one has already been sent.
     * Both reminders are skipped if payment_status is 'paid', 'completed', or 'abandoned'.
     * Each reminder is sent at most once per registration — guaranteed by the timestamp columns.
     */
    protected $signature = 'registrations:send-reminders';

    protected $description = 'Send up to 2 abandoned-checkout reminder emails to users who registered but did not complete payment';

    // ─── Adjust these two numbers (in minutes) to change when reminders go out ─
    const REMINDER_1_AFTER_MINUTES = 3;   // 3 hours
    const REMINDER_2_AFTER_MINUTES = 1200;  // 20 hours
    // ──────────────────────────────────────────────────────────────────────────

    public function handle(): void
    {
        $this->sendReminder1();
        $this->sendReminder2();
    }

    /**
     * Send the first reminder:
     * Registration is REMINDER_1_AFTER_MINUTES old, no payment, reminder 1 not yet sent.
     */
    protected function sendReminder1(): void
    {
        $registrations = CourseRegistration::where('payment_status', 'pending')
            ->whereNull('reminder_1_sent_at')
            ->where('created_at', '<=', now()->subMinutes(self::REMINDER_1_AFTER_MINUTES))
            ->where('created_at', '>', now()->subMinutes(self::REMINDER_2_AFTER_MINUTES))
            ->with('course')
            ->get();

        $count = 0;

        foreach ($registrations as $registration) {
            try {
                Mail::to($registration->email)->send(new AbandonedCheckoutReminder1Mail($registration));
                $registration->update(['reminder_1_sent_at' => now()]);
                $count++;
            } catch (\Throwable $e) {
                Log::error('Failed to send checkout reminder 1', [
                    'registration_id' => $registration->id,
                    'email'           => $registration->email,
                    'error'           => $e->getMessage(),
                ]);
            }
        }

        $this->info("Reminder 1 sent to {$count} registrant(s).");
    }

    /**
     * Send the second reminder:
     * Registration is REMINDER_2_AFTER_MINUTES old, no payment, reminder 1 was sent, reminder 2 not yet sent.
     */
    protected function sendReminder2(): void
    {
        $registrations = CourseRegistration::where('payment_status', 'pending')
            ->whereNotNull('reminder_1_sent_at')
            ->whereNull('reminder_2_sent_at')
            ->where('created_at', '<=', now()->subMinutes(self::REMINDER_2_AFTER_MINUTES))
            ->where('created_at', '>', now()->subMinutes(1440)) // stop before abandon runs (1440 min = 24 hrs)
            ->with('course')
            ->get();

        $count = 0;

        foreach ($registrations as $registration) {
            try {
                Mail::to($registration->email)->send(new AbandonedCheckoutReminder2Mail($registration));
                $registration->update(['reminder_2_sent_at' => now()]);
                $count++;
            } catch (\Throwable $e) {
                Log::error('Failed to send checkout reminder 2', [
                    'registration_id' => $registration->id,
                    'email'           => $registration->email,
                    'error'           => $e->getMessage(),
                ]);
            }
        }

        $this->info("Reminder 2 sent to {$count} registrant(s).");
    }
}
