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

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid email address.',
                'errors' => $validator->errors()
            ], 422);
        }

        $email = $request->email;
        
        // Check if already subscribed
        $existingSubscriber = NewsletterSubscriber::where('email', $email)->first();
        
        if ($existingSubscriber) {
            if ($existingSubscriber->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are already subscribed to our newsletter!'
                ], 409);
            } else {
                // Reactivate subscription
                $existingSubscriber->resubscribe();
                $subscriber = $existingSubscriber;
            }
        } else {
            // Create new subscription
            $subscriber = NewsletterSubscriber::create([
                'email' => $email,
                'name' => $request->name,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        try {
            // Send confirmation email to subscriber
            Mail::to($subscriber->email)->send(new NewsletterSubscriptionConfirmation($subscriber));
            
            // Send notification to admin
            $adminEmail = config('mail.admin_email', 'contact@previewyoursite.site');
            Mail::to($adminEmail)->send(new NewsletterAdminNotification($subscriber));
            
            return response()->json([
                'success' => true,
                'message' => 'Thanks for subscribing! Check your email for confirmation.'
            ]);
            
        } catch (\Exception $e) {
            // Log the error but still return success since subscription was saved
            Log::error('Newsletter subscription email failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => true,
                'message' => 'Successfully subscribed to our newsletter!'
            ]);
        }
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