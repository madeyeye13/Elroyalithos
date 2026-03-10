<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome to Our Newsletter</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #dc2626, #ef4444); color: white; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
        .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
        .btn { display: inline-block; background: #dc2626; color: white; padding: 12px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; }
        .unsubscribe { color: #999; font-size: 11px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🍽️ Welcome to Our Culinary Newsletter!</h1>
            <p>Thanks for joining our foodie community</p>
        </div>
        
        <div class="content">
            <h2>Hello {{ $subscriber->name ?? 'Food Lover' }}!</h2>
            
            <p>Thank you for subscribing to our newsletter! We're excited to have you join our culinary community.</p>
            
            <p>Here's what you can expect from us:</p>
            <ul>
                <li>🥘 <strong>Weekly Recipe Collections</strong> - Discover new and exciting recipes from around the world</li>
                <li>👨‍🍳 <strong>Chef Tips & Techniques</strong> - Professional cooking secrets and kitchen hacks</li>
                <li>🛒 <strong>Seasonal Ingredient Guides</strong> - Make the most of fresh, seasonal produce</li>
                <li>🍷 <strong>Food & Wine Pairings</strong> - Perfect combinations for memorable meals</li>
                <li>📱 <strong>Kitchen Gadget Reviews</strong> - Honest reviews of the latest cooking tools</li>
                <li>🎉 <strong>Exclusive Content</strong> - Subscriber-only recipes and early access to new content</li>
            </ul>
            
            <p>Our newsletter is sent weekly, every Wednesday, so you'll always have fresh inspiration for your weekend cooking adventures!</p>
            
            <p>We respect your inbox and promise to only send you valuable, delicious content. No spam, just pure culinary goodness!</p>
            
            <!-- <div style="text-align: center; margin: 30px 0;">
                <a href="{{ config('app.url') }}" class="btn">Explore Our Recipe Collection</a>
            </div> -->
            
            <p>Happy cooking!<br>
            <strong>ElRoyalithos Team</strong></p>
        </div>
        
        <div class="footer">
            <p class="unsubscribe">
                Don't want to receive these emails? <a href="{{ $subscriber->unsubscribe_url }}">Unsubscribe here</a>
            </p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>