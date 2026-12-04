<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>Subscription Confirmed - El Royalithos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="max-w-md w-full space-y-8">
            <div class="text-center">
                <div class="mx-auto h-12 w-12" style="color:#a22a72">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold text-gray-900">You're Subscribed!</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Thank you for confirming. You'll now receive updates, tips and news from El Royalithos Catering Institute.
                </p>
            </div>

            <div class="bg-white shadow rounded-lg p-6 text-center">
                <p class="text-gray-700 mb-6">
                    <strong>{{ $subscriber->email }}</strong> has been added to our mailing list.
                </p>
                <div class="space-y-3">
                    <a href="{{ url('/academy') }}" class="w-full flex justify-center py-2 px-4 rounded-md text-sm font-medium text-white" style="background:#a22a72">
                        Explore Our Courses
                    </a>
                    <a href="{{ url('/blog') }}" class="w-full flex justify-center py-2 px-4 rounded-md text-sm font-medium" style="color:#a22a72;border:1px solid #a22a72">
                        Read Our Blog
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
