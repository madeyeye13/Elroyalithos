<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Course Registration</title>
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
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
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
        .alert-card {
            background: linear-gradient(135deg, #00d2ff 0%, #3a7bd5 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
        }
        .student-info {
            background-color: #f8f9fa;
            border: 2px solid #dee2e6;
            border-radius: 10px;
            padding: 25px;
            margin: 20px 0;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 15px 0;
        }
        .info-item {
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .info-label {
            font-weight: bold;
            color: #495057;
            font-size: 14px;
        }
        .info-value {
            color: #212529;
            font-size: 16px;
            margin-top: 5px;
        }
        .course-details {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .payment-info {
            background-color: #d4edda;
            border: 2px solid #28a745;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
        }
        .payment-info h3 {
            color: #155724;
            margin: 0 0 15px 0;
        }
        .amount {
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
        }
        .stats-card {
            background-color: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .admission-number {
            background-color: #e8f5e8;
            border: 2px solid #28a745;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
            text-align: center;
        }
        .admission-number strong {
            font-size: 20px;
            color: #155724;
            letter-spacing: 1px;
        }
        .footer {
            background-color: #343a40;
            color: white;
            padding: 25px;
            text-align: center;
            font-size: 14px;
        }
        @media (max-width: 600px) {
            .info-grid {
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
            <h1>🚨 New Course Registration!</h1>
            <p>A student has successfully registered and paid</p>
        </div>
        
        <div class="content">
            <div class="alert-card">
                <h2>📚 {{ $course->title }}</h2>
                <p>New student registration received!</p>
            </div>
            
            <div class="admission-number">
                <p><strong>Admission Number:</strong></p>
                <strong>{{ $registration->admission_number }}</strong>
            </div>
            
            <div class="student-info">
                <h3>👨‍🎓 Student Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Full Name</div>
                        <div class="info-value">{{ $registration->full_name }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $registration->email }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Phone Number</div>
                        <div class="info-value">{{ $registration->phone_number }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Date of Birth</div>
                        <div class="info-value">{{ $registration->date_of_birth->format('F j, Y') }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Qualification</div>
                        <div class="info-value">{{ $registration->qualification ?? 'Not specified' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Location</div>
                        <div class="info-value">
                            {{ $registration->city ? $registration->city . ', ' : '' }}
                            {{ $registration->state ? $registration->state . ', ' : '' }}
                            {{ $registration->country ?? 'Not specified' }}
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Culinary Skills</div>
                        <div class="info-value">{{ $registration->culinary_skills === 'yes' ? 'Yes' : 'No' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">How they found us</div>
                        <div class="info-value">{{ $registration->referral_source ?? 'Not specified' }}</div>
                    </div>
                </div>
            </div>
            
            <div class="course-details">
                <h3>📖 Course Details</h3>
                @if($registration->training_start_date)
                <p><strong>Training Start Date:</strong> {{ $registration->training_start_date->format('F j, Y') }}</p>
                @endif
                <p><strong>Duration:</strong> {{ $course->duration_weeks }} Weeks</p>
                <p><strong>Payment Type:</strong> {{ $registration->payment_type_display }}</p>
                <p><strong>Hostel Required:</strong> {{ $registration->include_hostel ? 'Yes' : 'No' }}</p>
            </div>
            
            <div class="payment-info">
                <h3>💰 Payment Information</h3>
                <p><strong>Total Course Fee:</strong> {{ $registration->formatted_total_amount }}</p>
                <p class="amount"><strong>Amount Paid:</strong> {{ $registration->formatted_amount_to_pay }}</p>
                <p><strong>Payment Status:</strong> <span style="color: #28a745;">PAID ✅</span></p>
                <p><strong>Payment Reference:</strong> {{ $registration->paystack_reference }}</p>
                @if($registration->has_balance)
                    <p><strong>Outstanding Balance:</strong> {{ $registration->formatted_balance_amount }}</p>
                @endif
            </div>
            
            @if($registration->has_balance)
            <div class="stats-card">
                <h3>⚠️ Payment Note</h3>
                <p>This student chose the <strong>70% upfront payment</strong> option.</p>
                <p>Outstanding balance of <strong>{{ $registration->formatted_balance_amount }}</strong> 
                   needs to be collected before course completion.</p>
            </div>
            @endif
            
            <div style="background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;">
                <h4>📋 Next Steps:</h4>
                <ul>
                    <li>Add student to the course roster</li>
                    <li>{{ $registration->training_start_date ? 'Prepare course materials for ' . $registration->training_start_date->format('F j, Y') : 'Contact the student to confirm their training start date' }}</li>
                    @if($registration->include_hostel)
                    <li>Arrange hostel accommodation</li>
                    @endif
                    <li>Send course schedule and requirements to student</li>
                    @if($registration->has_balance)
                    <li>Set reminder for outstanding balance collection</li>
                    @endif
                </ul>
            </div>
            
            <p><strong>Registration Time:</strong> {{ $registration->created_at->format('F j, Y \a\t g:i A') }}</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Admin Notification</p>
            <p>This notification was sent to {{ config('mail.admin_email', 'contact@previewyoursite.site') }}</p>
        </div>
    </div>
</body>
</html>