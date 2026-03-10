<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Authentication') - El Royalithos</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <meta name="robots" content="noindex, nofollow">

    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        .brand-purple { color: #a22a72; }
        .bg-brand-purple { background-color: #a22a72; }
        .border-brand-purple { border-color: #a22a72; }
        .brand-red { color: #e31f21; }
        .bg-brand-red { background-color: #e31f21; }
        .hover\:text-brand-purple:hover { color: #a22a72; }
        .hover\:bg-brand-purple:hover { background-color: #a22a72; }
        .bg-gradient-brand { background: linear-gradient(to right, #a22a72, #e31f21); }
        .hover\:bg-gradient-brand-reverse:hover { background: linear-gradient(to right, #e31f21, #a22a72); }
        .text-gradient-brand { 
            background: linear-gradient(to right, #a22a72, #e31f21);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .font-inter { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }

        .auth-overlay {
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)), 
                        url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2071&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .modal-enter {
            animation: modalEnter 0.3s ease-out;
        }

        @keyframes modalEnter {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .input-focus:focus {
            border-color: #a22a72;
            box-shadow: 0 0 0 3px rgba(162, 42, 114, 0.1);
        }
    </style>
</head>
<body class="font-inter min-h-screen auth-overlay">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <!-- Back Button -->
                <button onclick="goBack()" class="flex items-center text-white hover:text-gray-300 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back
                </button>
                
                <!-- Brand -->
                <h1 class="text-white font-playfair text-xl font-bold">El Royalithos</h1>
            </div>

            <!-- Modal Content -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 modal-enter">
                @yield('content')
            </div>
        </div>
    </div>

    <script>
        function goBack() {
            if (document.referrer && document.referrer !== window.location.href) {
                window.history.back();
            } else {
                window.location.href = '{{ route("e-learning.index") }}';
            }
        }

        // Auto-hide success/error messages
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-auto-hide');
            alerts.forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            });
        }, 5000);
    </script>
</body>
</html>