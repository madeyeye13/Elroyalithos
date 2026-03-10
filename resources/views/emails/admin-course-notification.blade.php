<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Course Purchase - {{ $course->title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .content {
            padding: 30px;
        }
        .purchase-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #28a745;
        }
        .customer-info {
            background: #e8f5e8;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .payment-info {
            background: #fff3cd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid #ffc107;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .info-value {
            color: #333;
        }
        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #28a745;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .alert {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .stats-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        @media (max-width: 600px) {
            .info-row {
                flex-direction: column;
            }
            .info-label {
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💰 New Course Purchase!</h1>
            <p>A customer has successfully purchased a course</p>
        </div>
        
        <div class="content">
            <div class="alert">
                <strong>🎉 Great news!</strong> You've got a new student enrolled in your courses.
            </div>
            
            <div class="purchase-info">
                <h3>📚 Course Details</h3>
                <div class="info-row">
                    <span class="info-label">Course Title:</span>
                    <span class="info-value">{{ $course->title }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Course ID:</span>
                    <span class="info-value">#{{ $course->id }}</span>
                </div>
                @if($course->description)
                <div class="info-row">
                    <span class="info-label">Description:</span>
                    <span class="info-value">{{ Str::limit($course->description, 100) }}</span>
                </div>
                @endif
            </div>
            
            <div class="customer-info">
                <h3>👤 Customer Information</h3>
                <div class="info-row">
                    <span class="info-label">Full Name:</span>
                    <span class="info-value">{{ $user->name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $user->email }}</span>
                </div>
                @if($enrollment->phone)
                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">{{ $enrollment->phone }}</span>
                </div>
                @endif
                <div class="info-row">
                    <span class="info-label">Customer ID:</span>
                    <span class="info-value">#{{ $user->id }}</span>
                </div>
            </div>
            
            <div class="payment-info">
                <h3>💳 Payment Details</h3>
                <div class="info-row">
                    <span class="info-label">Amount Paid:</span>
                    <span class="info-value amount">{{ $currency }} {{ number_format($paymentAmount, 2) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Reference:</span>
                    <span class="info-value">{{ $enrollment->payment_reference }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Payment Status:</span>
                    <span class="info-value" style="color: #28a745; font-weight: bold;">✅ COMPLETED</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Purchase Date:</span>
                    <span class="info-value">{{ $enrollment->enrolled_at->format('M d, Y \a\t h:i A') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Enrollment ID:</span>
                    <span class="info-value">#{{ $enrollment->id }}</span>
                </div>
            </div>
            
            <div class="stats-section">
                <h4>📈 Quick Stats</h4>
                <p><strong>Total Course Enrollments:</strong> {{ $course->enrollments()->where('payment_status', 'completed')->count() }} students</p>
                <p><strong>Course Rating:</strong> 
                    @if($course->average_rating)
                        ⭐ {{ number_format($course->average_rating, 1) }}/5 ({{ $course->reviews()->count() }} reviews)
                    @else
                        No reviews yet
                    @endif
                </p>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <p>The customer has been sent their welcome email with login credentials and course access.</p>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>Admin Notification</strong></p>
            <p>This email was automatically generated when a course purchase was completed.</p>
            <p>Date: {{ now()->format('M d, Y \a\t h:i A T') }}</p>
        </div>
    </div>
</body>
</html>