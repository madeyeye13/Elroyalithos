<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Registration is About to Expire</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #e31f21 0%, #a22a72 100%);
            color: white;
            padding: 35px 30px;
            text-align: center;
        }
        .header .logo {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 8px;
            opacity: 0.9;
        }
        .header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: bold;
        }
        .header .subheading {
            font-size: 14px;
            opacity: 0.85;
            margin-top: 8px;
        }
        .content {
            padding: 35px 30px;
        }
        .greeting {
            font-size: 18px;
            font-weight: 600;
            color: #a22a72;
            margin-bottom: 15px;
        }
        .message {
            font-size: 15px;
            color: #555;
            margin-bottom: 20px;
            line-height: 1.8;
        }
        .urgency-banner {
            background-color: #fff3cd;
            border-left: 4px solid #e31f21;
            padding: 14px 18px;
            border-radius: 0 6px 6px 0;
            font-size: 14px;
            color: #7a4800;
            margin-bottom: 25px;
            font-weight: 500;
        }
        .course-card {
            background: linear-gradient(135deg, #e31f21 0%, #a22a72 100%);
            color: white;
            padding: 22px 25px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .course-card .label {
            font-size: 12px;
            opacity: 0.85;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }
        .course-card .course-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .course-card .package {
            font-size: 14px;
            opacity: 0.9;
            background: rgba(255,255,255,0.15);
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #888;
            font-weight: 500;
        }
        .detail-value {
            color: #333;
            font-weight: 600;
        }
        .cta-section {
            text-align: center;
            padding: 30px 0 10px;
        }
        .cta-btn {
            display: inline-block;
            background: linear-gradient(135deg, #e31f21 0%, #a22a72 100%);
            color: white;
            text-decoration: none;
            padding: 16px 40px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }
        .cta-subtext {
            font-size: 13px;
            color: #999;
            margin-top: 12px;
        }
        .reassurance {
            background: #f0f9f4;
            border-radius: 8px;
            padding: 16px 20px;
            font-size: 14px;
            color: #2d6a4f;
            margin: 20px 0;
        }
        .reassurance ul {
            margin: 8px 0 0 0;
            padding-left: 20px;
        }
        .reassurance li {
            margin-bottom: 5px;
        }
        .footer {
            background-color: #f9f9f9;
            border-top: 1px solid #eee;
            padding: 20px 30px;
            text-align: center;
            font-size: 12px;
            color: #aaa;
        }
        .footer a {
            color: #a22a72;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">

        <!-- Header -->
        <div class="header">
            <div class="logo">El Royalithos Culinary Academy</div>
            <h1>Your spot is still waiting</h1>
            <div class="subheading">This is your final reminder</div>
        </div>

        <!-- Content -->
        <div class="content">

            <div class="greeting">Hi {{ $registration->full_name }},</div>

            <div class="urgency-banner">
                ⏳ Your registration will expire soon if payment is not completed.
            </div>

            <div class="message">
                This is your last reminder. Your registration for <strong>{{ $course->title }}</strong> is still 
                pending payment. After this, your registration will be cancelled and the spot will be 
                released to other applicants.
                <br><br>
                If you're still interested — and we hope you are — complete your payment now. It only takes a minute.
            </div>

            <!-- Course Card -->
            <div class="course-card">
                <div class="label">Your Selected Course</div>
                <div class="course-name">{{ $course->title }}</div>
                <span class="package">{{ ucfirst($registration->package_type) }} Package</span>
            </div>

            <!-- Registration Details -->
            <div style="background:#f9f9f9; border-radius:8px; padding:18px 20px; margin: 20px 0;">
                <div class="detail-row">
                    <span class="detail-label">Duration</span>
                    <span class="detail-value">{{ $course->duration_weeks }} Weeks</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Payment Option</span>
                    <span class="detail-value">{{ $registration->payment_type === 'upfront' ? '70% Upfront' : 'Full Payment' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Amount Due</span>
                    <span class="detail-value" style="color:#e31f21; font-size:16px;">
                        ₦{{ number_format($registration->amount_to_pay, 0) }}
                    </span>
                </div>
            </div>

            <!-- Reassurance -->
            <div class="reassurance">
                <strong>Why join El Royalithos?</strong>
                <ul>
                    <li>Professional culinary training with certified instructors</li>
                    <li>Hands-on practicals from day one</li>
                    <li>Certificate of completion upon graduation</li>
                    <li>70% upfront payment option available — no need to pay all at once</li>
                </ul>
            </div>

            <!-- CTA -->
            <div class="cta-section">
                <a href="{{ $checkoutUrl }}" class="cta-btn">
                    Secure My Spot Now →
                </a>
                <div class="cta-subtext">This is the last reminder you will receive for this registration.</div>
            </div>

        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                If you've already completed your payment or no longer wish to register, simply ignore this email. 
                We will not send any further reminders.
            </p>
            <p>
                Need help? Contact us on <a href="https://wa.me/2348000000000">WhatsApp</a> or reply to this email.
            </p>
            <p style="margin-top:15px;">
                © {{ date('Y') }} El Royalithos Culinary Academy. All rights reserved.
            </p>
        </div>

    </div>
</body>
</html>
