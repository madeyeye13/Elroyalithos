<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Payment Received</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #8B5CF6;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #8B5CF6;
            margin-bottom: 10px;
        }
        .notification-icon {
            font-size: 48px;
            color: #3B82F6;
            margin-bottom: 15px;
        }
        .amount {
            font-size: 32px;
            font-weight: bold;
            color: #10B981;
            margin: 20px 0;
        }
        .details {
            background-color: #F3F4F6;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding: 5px 0;
        }
        .detail-label {
            font-weight: 600;
            color: #6B7280;
        }
        .detail-value {
            font-weight: 500;
            color: #111827;
        }
        .alert {
            background-color: #FEF3C7;
            border: 1px solid #F59E0B;
            color: #92400E;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #E5E7EB;
            color: #6B7280;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🍳 ElRoyalithos - Admin</div>
            <div class="notification-icon">🔔</div>
            <h1>New Payment Received</h1>
        </div>

        <div class="alert">
            <strong>Payment Alert:</strong> A new payment has been processed successfully.
        </div>

        <div class="amount">{{ $formattedAmount }}</div>

        <div class="details">
            <div class="detail-row">
                <span class="detail-label">Student Name:</span>
                <span class="detail-value">{{ $fullName }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Email:</span>
                <span class="detail-value">{{ $email }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Payment Date:</span>
                <span class="detail-value">{{ $paymentDate }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Payment Type:</span>
                <span class="detail-value">{{ $type === 'existing_student' ? 'Existing Student' : 'Custom Payment' }}</span>
            </div>
            
            @if($type === 'existing_student')
                <div class="detail-row">
                    <span class="detail-label">Admission Number:</span>
                    <span class="detail-value">{{ $additionalData['admission_number'] ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Course:</span>
                    <span class="detail-value">{{ $additionalData['course'] ?? 'N/A' }}</span>
                </div>
                @if(isset($additionalData['remaining_balance']))
                    <div class="detail-row">
                        <span class="detail-label">Remaining Balance:</span>
                        <span class="detail-value">
                            @if($additionalData['remaining_balance'] > 0)
                                ₦{{ number_format($additionalData['remaining_balance'], 2) }}
                            @else
                                <span style="color: #10B981; font-weight: bold;">✅ Fully Paid</span>
                            @endif
                        </span>
                    </div>
                @endif
            @elseif($type === 'custom_payment')
                <div class="detail-row">
                    <span class="detail-label">Course Applied For:</span>
                    <span class="detail-value">{{ $additionalData['course_applied_for'] ?? 'N/A' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Reference:</span>
                    <span class="detail-value">{{ $additionalData['payment_reference'] ?? 'N/A' }}</span>
                </div>
            @endif
        </div>

        <div class="footer">
            <p><strong>ElRoyalithos Catering Institution Admin System</strong></p>
            <p style="font-size: 12px; margin-top: 20px;">
                This is an automated notification from the payment system.<br>
                Login to your admin dashboard for more details.
            </p>
        </div>
    </div>
</body>
</html>