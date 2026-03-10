<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unsubscribed - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div class="text-center">
                <div class="mx-auto h-12 w-12 text-red-500">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">Successfully Unsubscribed</h2>
                <p class="mt-2 text-sm text-gray-600">
                    We're sorry to see you go! You have been successfully unsubscribed from our newsletter.
                </p>
            </div>
            
            <div class="bg-white shadow rounded-lg p-6">
                <div class="text-center">
                    <p class="text-gray-700 mb-4">
                        <strong>{{ $subscriber->email }}</strong> has been removed from our mailing list.
                    </p>
                    
                    <p class="text-sm text-gray-500 mb-6">
                        You will no longer receive newsletter emails from us. If you change your mind, you can always subscribe again on our website.
                    </p>
                    
                    <div class="space-y-3">
                        <a href="{{ config('app.url') }}" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Return to Website
                        </a>
                        
                        <p class="text-xs text-gray-400">
                            Thanks for being part of our community!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>