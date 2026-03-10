<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Newsletter Subscription</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2>New Newsletter Subscription</h2>
        
        <p>A new user has subscribed to the newsletter:</p>
        
        <ul>
            <li><strong>Email:</strong> {{ $subscriber->email }}</li>
            <li><strong>Name:</strong> {{ $subscriber->name ?? 'Not provided' }}</li>
            <li><strong>Subscribed at:</strong> {{ $subscriber->subscribed_at->format('M j, Y g:i A') }}</li>
            <li><strong>IP Address:</strong> {{ $subscriber->ip_address }}</li>
        </ul>
        
        <p>Total active subscribers: {{ \App\Models\NewsletterSubscriber::active()->count() }}</p>
    </div>
</body>
</html>
