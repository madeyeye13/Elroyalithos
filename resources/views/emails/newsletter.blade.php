<!-- resources/views/emails/newsletter.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subscriber->name ?? 'Newsletter' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: linear-gradient(135deg, #dc2626, #ef4444);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        
        .content {
            background: white;
            padding: 30px;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .content h2 {
            color: #dc2626;
            margin-top: 0;
        }
        
        .content p {
            margin-bottom: 16px;
        }
        
        .content ul {
            padding-left: 20px;
        }
        
        .content li {
            margin-bottom: 8px;
        }
        
        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 12px;
        }
        
        .unsubscribe {
            color: #999;
            font-size: 11px;
            margin-top: 20px;
        }
        
        .unsubscribe a {
            color: #dc2626;
            text-decoration: none;
        }
        
        .unsubscribe a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 600px) {
            .container {
                padding: 10px;
            }
            
            .header, .content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🍽️ {{ config('app.name', 'Culinary Newsletter') }}</h1>
        </div>
        
        <div class="content">
            <h2>Hello {{ $subscriber->name ?? 'Food Lover' }}!</h2>
            
            {!! $emailContent !!}
            
            <hr style="border: none; height: 1px; background-color: #eee; margin: 30px 0;">
            
            <p style="color: #666; font-size: 14px;">
                <strong>Happy cooking!</strong><br>
                The {{ config('app.name', 'Culinary') }} Team
            </p>
        </div>
        
        <div class="footer">
            <p class="unsubscribe">
                Don't want to receive these emails? 
                <a href="{{ $subscriber->unsubscribe_url }}">Unsubscribe here</a>
            </p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>