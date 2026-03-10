<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Already Unsubscribed - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="text-center">
                <div class="mx-auto h-12 w-12 text-yellow-500">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">Already Unsubscribed</h2>
                <p class="mt-2 text-sm text-gray-600">
                    This email address has already been unsubscribed from our newsletter.
                </p>
            </div>
            
            <div class="bg-white shadow rounded-lg p-6">
                <div class="text-center">
                    <p class="text-gray-700 mb-4">
                        <strong>{{ $subscriber->email }}</strong> was unsubscribed on {{ $subscriber->unsubscribed_at->format('M j, Y') }}.
                    </p>
                    
                    <p class="text-sm text-gray-500 mb-6">
                        If you want to receive our newsletter again, please visit our website and subscribe.
                    </p>
                    
                    <a href="{{ config('app.url') }}" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Return to Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>