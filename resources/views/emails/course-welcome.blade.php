<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to {{ $course->title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .course-info {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
        .credentials {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid #2196f3;
        }
        .button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 14px;
        }
        .important {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 Welcome to Your Course!</h1>
        <p>Thank you for your purchase</p>
    </div>
    
    <div class="content">
        <p>Hi {{ $user->name }},</p>
        
        <p>Congratulations! You have successfully purchased and enrolled in:</p>
        
        <div class="course-info">
            <h3>{{ $course->title }}</h3>
            <p>{{ $course->description ?? 'Get ready to start your learning journey!' }}</p>
        </div>
        
        <div class="important">
            <h4>🔐 Your Account Information</h4>
            <p>We've created your learning account. Here are your login details:</p>
        </div>
        
        <div class="credentials">
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Password:</strong> {{ $password }}</p>
            <p style="color: #d32f2f; font-size: 14px;">
                <strong>Important:</strong> Please save these credentials and change your password after logging in.
            </p>
        </div>
        
        <div style="text-align: center;">
            <a href="{{ $dashboardUrl }}" class="button">Access Your Dashboard</a>
        </div>
        
        <h4>What's Next?</h4>
        <ul>
            <li>Click the button above to access your learning dashboard</li>
            <li>Log in using the credentials provided</li>
            <li>Start learning at your own pace</li>
            <li>Track your progress and unlock achievements</li>
        </ul>
        
        <div class="important">
            <h4>💡 Pro Tips</h4>
            <ul>
                <li>Bookmark your dashboard for easy access</li>
                <li>Set aside dedicated time for learning</li>
                <li>Complete modules in order for the best experience</li>
                <li>Don't hesitate to revisit content as needed</li>
            </ul>
        </div>
        
        <p>If you have any questions or need support, please don't hesitate to contact us.</p>
        
        <p>Happy learning!<br>
        <strong>The Learning Team</strong></p>
    </div>
    
    <div class="footer">
        <p>This email was sent because you purchased a course on our platform.</p>
        <p>If you didn't make this purchase, please contact us immediately.</p>
    </div>
</body>
</html>