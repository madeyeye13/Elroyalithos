<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Course Access - {{ $course->title }}</title>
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
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 New Course Added!</h1>
        <p>Your new course is ready</p>
    </div>
    
    <div class="content">
        <p>Hi {{ $user->name }},</p>
        
        <p>Great news! You have successfully purchased and gained access to:</p>
        
        <div class="course-info">
            <h3>{{ $course->title }}</h3>
            <p>{{ $course->description ?? 'Get ready to continue your learning journey!' }}</p>
        </div>
        
        <p>Since you already have an account with us, simply log in with your existing credentials to access your new course.</p>
        
        <div style="text-align: center;">
            <a href="{{ $dashboardUrl }}" class="button">Access Your Dashboard</a>
        </div>
        
        <h4>What's Next?</h4>
        <ul>
            <li>Click the button above to access your learning dashboard</li>
            <li>Your new course will be available in your enrolled courses</li>
            <li>Start learning at your own pace</li>
            <li>Track your progress and unlock achievements</li>
        </ul>
        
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