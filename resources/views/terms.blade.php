@extends('layouts.app')

@section('title', 'El Royalithos | Terms and Conditions')

@section('content')
<style>
    .terms-container {
        max-width: 100%;
        margin: 0 auto;
        background: white;
        padding: 20px;
    }

    .terms-header {
        border-bottom: 3px solid #c52445;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }

    .terms-title {
        font-family: 'Inter', sans-serif;
        font-size: 24px;
        font-weight: 700;
        color: #c52445;
        margin-bottom: 10px;
    }

    .last-updated {
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        color: #6b7280;
        font-style: italic;
    }

    .terms-intro {
        font-family: 'Inter', sans-serif;
        line-height: 1.7;
        color: #4b5563;
        margin-bottom: 30px;
    }

    .terms-section {
        margin-bottom: 35px;
    }

    .section-title {
        font-family: 'Inter', sans-serif;
        font-size: 20px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid #f3f4f6;
    }

    .subsection {
        margin-bottom: 20px;
    }

    .subsection-title {
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        color: #374151;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .terms-text {
        font-family: 'Inter', sans-serif;
        line-height: 1.7;
        margin-bottom: 12px;
        color: #4b5563;
        text-align: justify;
    }

    .highlight-box {
        background-color: #fef2f2;
        border-left: 4px solid #c52445;
        padding: 15px;
        margin: 20px 0;
        border-radius: 4px;
    }

    .highlight-box .terms-text {
        margin-bottom: 0;
        color: #991b1b;
    }

    .terms-footer {
        margin-top: 40px;
        padding-top: 20px;
        border-top: 2px solid #f3f4f6;
        text-align: center;
        color: #6b7280;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
    }

    @media (min-width: 728px) {
        .terms-container {
            max-width: 720px;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(197, 36, 69, 0.1);
        }

        .terms-title {
            font-size: 32px;
        }

        .section-title {
            font-size: 24px;
        }

        .subsection-title {
            font-size: 18px;
        }

        .terms-text {
            font-size: 16px;
        }
    }

    @media (min-width: 1024px) {
        .terms-container {
            max-width: 900px;
            padding: 50px 60px;
        }

        .terms-title {
            font-size: 36px;
        }

        .terms-section {
            margin-bottom: 45px;
        }
    }
</style>

<div class="terms-container">
    <header class="terms-header">
        <h1 class="terms-title">Terms and Conditions</h1>
        <p class="last-updated">Last Updated: {{ date('F d, Y') }}</p>
    </header>

    <div class="terms-content">
        <p class="terms-intro">Welcome! We want to make sure you understand how our payment system works and what your rights are. Please take a few minutes to read through these terms carefully before making any payments.</p>

        <div class="terms-section">
            <h2 class="section-title">Payment Terms</h2>
            
            <div class="subsection">
                <h3 class="subsection-title">How to Pay</h3>
                <p class="terms-text">You can make payments through any of the payment options we've set up on our website. We've tried to keep things simple and secure for you.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">When Your Payment Goes Through</h3>
                <p class="terms-text">Once you submit your payment, we'll process it right away. You won't have to wait around wondering if it went through.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">Payment Confirmation</h3>
                <p class="terms-text">After we receive your payment, we'll send you a confirmation email. Make sure to check your inbox (and spam folder, just in case) for this confirmation. It's your receipt that everything went smoothly.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">About Late Payments</h3>
                <p class="terms-text">We get it—life happens. But if your payment comes in late, we may need to charge additional fees. We'll always try to work with you, so please reach out if you're having trouble making a payment on time.</p>
            </div>
        </div>

        <div class="terms-section">
            <h2 class="section-title">Our Refund Policy</h2>
            
            <div class="subsection">
                <h3 class="subsection-title">Who Can Get a Refund?</h3>
                <p class="terms-text">If you haven't attended any classes or practical sessions yet, you're eligible for a refund. Once you've started attending, we won't be able to process refunds since you've already begun receiving our services.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">How to Request a Refund</h3>
                <p class="terms-text">If you need a refund, please send us a written request to our administration office. You'll need to do this within 14 days of making your payment. The sooner you let us know, the smoother the process will be.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">Processing Time</h3>
                <p class="terms-text">We'll process your refund within 30 days after we receive your request. We know that's not instant, but we need time to handle the paperwork and banking procedures properly.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">Refund Amount</h3>
                <p class="terms-text">You'll receive 80% of what you paid. We keep 20% to cover administrative costs and processing fees. We wish we could refund the full amount, but there are real costs involved in setting up your enrollment and processing payments.</p>
            </div>

            <div class="highlight-box">
                <p class="terms-text"><strong>Important:</strong> Remember, you must request your refund within 14 days of payment and before attending any sessions.</p>
            </div>
        </div>

        <div class="terms-section">
            <h2 class="section-title">Cancellation Policy</h2>
            
            <div class="subsection">
                <h3 class="subsection-title">If We Need to Cancel</h3>
                <p class="terms-text">Sometimes things come up that are beyond our control. We might need to cancel or reschedule a course due to instructor illness, weather, or other unforeseen circumstances. If this happens, we'll let you know as soon as possible and work with you to find a solution.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">If You Need to Cancel</h3>
                <p class="terms-text">Changed your mind? That's okay. If you cancel your registration, you can request a refund following the refund policy outlined above. Just remember the 14-day window and make sure you haven't attended any sessions yet.</p>
            </div>
        </div>

        <div class="terms-section">
            <h2 class="section-title">Important Disclaimer</h2>
            
            <div class="subsection">
                <h3 class="subsection-title">Technical Issues</h3>
                <p class="terms-text">We use reliable payment systems, but technology isn't perfect. While we do our best to ensure smooth transactions, we can't be held responsible for issues caused by payment processing errors, internet problems, or other technical glitches beyond our control. If something goes wrong, please contact us immediately so we can help sort it out.</p>
            </div>
        </div>

        <div class="terms-section">
            <h2 class="section-title">Questions?</h2>
            <p class="terms-text">If anything here is unclear or you have questions about our policies, please don't hesitate to reach out to our administration office. We're here to help and want to make sure you're comfortable with everything before you enroll.</p>
        </div>
    </div>

   
</div>
@endsection