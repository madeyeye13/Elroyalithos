<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Registration Confirmation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .content {
            padding: 30px;
        }
        .course-card {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
        }
        .course-card h2 {
            margin: 0 0 10px 0;
            font-size: 24px;
        }
        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 20px 0;
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
        }
        .detail-item {
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .detail-label {
            font-weight: bold;
            color: #495057;
            font-size: 14px;
        }
        .detail-value {
            color: #212529;
            font-size: 16px;
            margin-top: 5px;
        }
        .admission-card {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin: 25px 0;
            text-align: center;
        }
        .admission-number {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0;
            letter-spacing: 2px;
        }
        .payment-summary {
            background-color: #e8f5e8;
            border: 2px solid #28a745;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .payment-summary h3 {
            color: #155724;
            margin: 0 0 15px 0;
        }
        .amount-paid {
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
        }
        .outstanding-balance {
            background-color: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .balance-amount {
            font-size: 20px;
            font-weight: bold;
            color: #856404;
            margin: 10px 0;
        }
        .whatsapp-btn {
            display: inline-block;
            background-color: #25d366;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            margin: 15px 0;
            transition: background-color 0.3s;
        }
        .whatsapp-btn:hover {
            background-color: #128c7e;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 25px;
            text-align: center;
            font-size: 14px;
        }
        .important-note {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .important-note h4 {
            color: #0c5460;
            margin: 0 0 10px 0;
        }
        @media (max-width: 600px) {
            .details-grid {
                grid-template-columns: 1fr;
            }
            .container {
                margin: 10px;
                border-radius: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Registration Confirmed!</h1>
            <p>Welcome to your culinary journey</p>
        </div>
        
        <div class="content">
            <p>Dear <strong>{{ $registration->full_name }}</strong>,</p>
            
            <p>Congratulations! Your registration has been successfully confirmed and payment received. We're excited to have you join us on this amazing culinary journey.</p>
            
            <div class="course-card">
                <h2>{{ $course->title }}</h2>
                <p>{{ $course->short_description ?? 'Transform your passion for cooking into professional skills' }}</p>
            </div>
            
            <div class="admission-card">
                <h3>🎓 Your Admission Details</h3>
                <div class="admission-number">{{ $registration->admission_number }}</div>
                <p><strong>Keep this number safe!</strong> You'll need it when coming for the training.</p>
            </div>
            
            <div class="details-grid">
                @if($registration->training_start_date)
                <div class="detail-item">
                    <div class="detail-label">Training Start Date</div>
                    <div class="detail-value">{{ $registration->training_start_date->format('F j, Y') }}</div>
                </div>
                @endif
                <div class="detail-item">
                    <div class="detail-label">Duration</div>
                    <div class="detail-value">{{ $course->duration_weeks }} Weeks</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Payment Type</div>
                    <div class="detail-value">{{ $registration->payment_type_display }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Hostel Included</div>
                    <div class="detail-value">{{ $registration->include_hostel ? 'Yes' : 'No' }}</div>
                </div>
            </div>
            
            <div class="payment-summary">
                <h3>💳 Payment Summary</h3>
                <p><strong>Total Course Fee:</strong> {{ $registration->formatted_total_amount }}</p>
                <p class="amount-paid"><strong>Amount Paid:</strong> {{ $registration->formatted_amount_to_pay }}</p>
                @if($registration->payment_type === 'full')
                    <p style="color: #28a745; font-weight: bold;">✅ Full payment completed!</p>
                @endif
            </div>
            
            @if($registration->has_balance)
            <div class="outstanding-balance">
                <h3>📋 Outstanding Balance</h3>
                <div class="balance-amount">{{ $registration->formatted_balance_amount }}</div>
                <p>{{ \App\Models\SiteSetting::get('balance_payment_terms') }}</p>
                <p>Need help with payment? Contact us below:</p>
                <a href="https://wa.me/{{ config('app.whatsapp_number', '2348000000000') }}?text=Hi, I need help with my outstanding balance for {{ $course->title }}. My admission number is {{ $registration->admission_number }}" class="whatsapp-btn" target="_blank">
                    💬 Contact Us on WhatsApp
                </a>
            </div>
            @endif
            
            <div class="important-note">
                <h4>📌 Important Information</h4>
                <ul>
                    <li>Please save your <strong>Admission Number: {{ $registration->admission_number }}</strong></li>
                    @if($registration->training_start_date)
                    <li>Training starts on <strong>{{ $registration->training_start_date->format('F j, Y') }}</strong></li>
                    @else
                    <li>We will contact you with your training start date</li>
                    @endif
                    <li>You'll receive a detailed training schedule closer to the start date</li>
                    <li>{{ $course->has_certificate ? 'Certificate will be awarded upon successful completion' : 'Completion award will be given upon finishing the course' }}</li>
                    @if($registration->include_hostel)
                    <li>Hostel accommodation has been arranged for you</li>
                    @endif
                </ul>
            </div>
            
            <p>Have questions or need assistance? Don't hesitate to reach out to us:</p>
            
            <div style="text-align: center; margin: 25px 0;">
                <a href="https://wa.me/{{ config('app.whatsapp_number', '+2348023343712') }}?text=Hi, I just completed my registration for {{ $course->title }}. My admission number is {{ $registration->admission_number }}" class="whatsapp-btn" target="_blank">
                    💬 Chat with Us on WhatsApp
                </a>
            </div>
            
            <p>We can't wait to see you in class and help you master the art of cooking!</p>
            
            <p>Best regards,<br>
            <strong>ElRoyalithos Team</strong></p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>This email was sent to {{ $registration->email }}</p>
        </div>
    </div>
</body>
</html>