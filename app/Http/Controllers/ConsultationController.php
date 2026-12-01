<?php

namespace App\Http\Controllers;

use App\Jobs\SendConsultationEmailsJob;
use App\Models\Consultation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    /**
     * Show the free consultation booking page.
     */
    public function index()
    {
        $interests = Consultation::interestLabels();

        // Build available time slots: 10:00 AM – 3:00 PM in 30-minute increments
        $slots = [];
        $start = Carbon::createFromTime(10, 0);
        $end   = Carbon::createFromTime(15, 0);

        while ($start <= $end) {
            $slots[$start->format('H:i')] = $start->format('g:i A');
            $start->addMinutes(30);
        }

        return view('consultation', compact('interests', 'slots'));
    }

    /**
     * Store a new consultation request.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'         => ['required', 'string', 'max:120'],
            'email'             => ['required', 'email', 'max:180'],
            'phone'             => ['required', 'string', 'max:30'],
            'consultation_date' => [
                'required',
                'date',
                'after_or_equal:today',          // no past dates
            ],
            'consultation_time' => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) {
                    // Must be between 10:00 and 15:00 inclusive
                    $time = Carbon::createFromFormat('H:i', $value);
                    $open  = Carbon::createFromTime(10, 0);
                    $close = Carbon::createFromTime(15, 0);

                    if ($time->lt($open) || $time->gt($close)) {
                        $fail('Consultation time must be between 10:00 AM and 3:00 PM.');
                    }
                },
            ],
            'interest'          => ['required', 'in:' . implode(',', array_keys(Consultation::interestLabels()))],
            'message'           => ['nullable', 'string', 'max:1000'],
            'referral_source'   => ['nullable', 'string', 'max:60'],
        ], [
            'consultation_date.after_or_equal' => 'Please choose a future date for your consultation.',
            'consultation_time.date_format'    => 'Please select a valid consultation time.',
            'interest.in'                      => 'Please select a valid area of interest.',
        ]);

        $consultation = Consultation::create($validated);

        // Dispatch the email job to the queue
        SendConsultationEmailsJob::dispatch($consultation)->onQueue('emails');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your consultation has been booked! Check your email for confirmation.',
            ]);
        }

        return redirect()
            ->route('consultation')
            ->with('success', 'Your consultation has been booked! We\'ll send a confirmation to ' . $validated['email'] . '.');
    }
}