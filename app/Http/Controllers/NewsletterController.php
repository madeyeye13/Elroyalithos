<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\NewsletterSubscriptionConfirmation;
use App\Mail\NewsletterAdminNotification;
use App\Mail\NewsletterEmail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        // ── Bot checks ──────────────────────────────────────────────────────
        // 1) Honeypot: a hidden "website" field real visitors never see or fill in.
        // 2) Timing: the form reports how long the visitor was on the page; real people
        //    take a few seconds, bots post instantly or don't send it at all.
        // Bots get a normal-looking reply so they don't learn they were blocked.
        // `elapsed` = milliseconds the visitor spent on the page before submitting (sent by the form).
        $elapsedSeconds = $request->has('elapsed') ? ((int) $request->input('elapsed')) / 1000 : -1;

        if (filled($request->input('website')) || $elapsedSeconds < 3) {
            Log::info('Newsletter sign-up blocked as bot', [
                'email' => $request->input('email'),
                'ip' => $request->ip(),
                'reason' => filled($request->input('website')) ? 'honeypot' : 'timing',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Almost done! Please check your email and click the link to confirm your subscription.',
            ]);
        }

        $validator = Validator::make($request->all(), [
            'email' => 'required|email:rfc|max:255',
            'name' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid email address.',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = strtolower(trim($request->email));

        $subscriber = NewsletterSubscriber::where('email', $email)->first();

        if ($subscriber && $subscriber->is_active && $subscriber->confirmed_at) {
            return response()->json([
                'success' => false,
                'message' => 'You are already subscribed to our newsletter!'
            ], 409);
        }

        if (!$subscriber) {
            $subscriber = NewsletterSubscriber::create([
                'email' => $email,
                'name' => $request->name,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'is_active' => false, // becomes active only after the email link is clicked
            ]);
        }

        // Don't resend the confirmation more than once an hour to the same address
        if ($subscriber->confirmation_sent_at && $subscriber->confirmation_sent_at->gt(now()->subHour())) {
            return response()->json([
                'success' => true,
                'message' => 'We have already sent you a confirmation email. Please check your inbox (and spam folder).',
            ]);
        }

        $subscriber->forceFill([
            'confirm_token' => $subscriber->confirm_token ?: Str::random(48),
            'confirmation_sent_at' => now(),
        ])->save();

        try {
            Mail::to($subscriber->email)->send(new NewsletterSubscriptionConfirmation($subscriber));
        } catch (\Exception $e) {
            Log::error('Newsletter confirmation email failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Almost done! Please check your email and click the link to confirm your subscription.',
        ]);
    }

    /**
     * Confirmation link from the email (double opt-in).
     */
    public function confirm(string $token)
    {
        $subscriber = NewsletterSubscriber::where('confirm_token', $token)->first();

        if (!$subscriber) {
            abort(404, 'This confirmation link is invalid or has expired.');
        }

        $isNew = !$subscriber->confirmed_at;

        $subscriber->forceFill([
            'is_active' => true,
            'confirmed_at' => $subscriber->confirmed_at ?? now(),
            'unsubscribed_at' => null,
            'spam_flagged_at' => null,
        ])->save();

        if ($isNew) {
            try {
                $adminEmail = config('mail.admin_email');
                if ($adminEmail) {
                    Mail::to($adminEmail)->send(new NewsletterAdminNotification($subscriber));
                }
            } catch (\Exception $e) {
                Log::error('Newsletter admin notification failed: ' . $e->getMessage());
            }
        }

        return view('newsletter.confirmed', compact('subscriber'));
    }

    public function unsubscribe($token)
    {
        $subscriber = NewsletterSubscriber::where('unsubscribe_token', $token)->first();
        
        if (!$subscriber) {
            abort(404, 'Invalid unsubscribe link.');
        }
        
        if (!$subscriber->is_active) {
            return view('newsletter.already-unsubscribed', compact('subscriber'));
        }
        
        $subscriber->unsubscribe();
        
        return view('newsletter.unsubscribed', compact('subscriber'));
    }

    public function sendNewsletter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $subscribers = NewsletterSubscriber::active()->get();
        
        if ($subscribers->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No active subscribers found.'
            ], 404);
        }

        $sent = 0;
        $failed = 0;

        foreach ($subscribers as $subscriber) {
            try {
                Mail::to($subscriber->email)->send(new NewsletterEmail(
                    $request->subject,
                    $request->content,
                    $subscriber
                ));
                $sent++;
            } catch (\Exception $e) {
                Log::error("Failed to send newsletter to {$subscriber->email}: " . $e->getMessage());
                $failed++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Newsletter sent to {$sent} subscribers. {$failed} failed.",
            'stats' => [
                'sent' => $sent,
                'failed' => $failed,
                'total' => $subscribers->count()
            ]
        ]);
    }
}