@extends('auth.layout')

@section('title', 'Sign Up')

@section('content')
<div class="text-center mb-8">
    <h2 class="text-3xl font-bold text-gray-900 font-playfair">Create Account</h2>
    <p class="text-gray-600 mt-2">Join thousands of learners on their journey</p>
</div>

<!-- Error Messages -->
@if ($errors->any())
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6 alert-auto-hide">
        <div class="flex">
            <svg class="w-5 h-5 text-red-400 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            <div>
                @foreach ($errors->all() as $error)
                    <p class="text-red-700 text-sm">{{ $error }}</p>
                @endforeach
            </div>
        </div>
    </div>
@endif

<form method="POST" action="{{ route('register') }}" class="space-y-6">
    @csrf
    
    <!-- Full Name -->
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
        <input 
            type="text" 
            id="name" 
            name="name" 
            value="{{ old('name') }}" 
            required 
            autofocus
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-200 @error('name') border-red-500 @enderror"
            placeholder="Enter your full name"
        >
        @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Email -->
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            value="{{ old('email') }}" 
            required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-200 @error('email') border-red-500 @enderror"
            placeholder="Enter your email address"
        >
        @error('email')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Phone (Optional) -->
    <div>
        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
            Phone Number 
            <span class="text-gray-400 text-xs">(Optional)</span>
        </label>
        <input 
            type="tel" 
            id="phone" 
            name="phone" 
            value="{{ old('phone') }}"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-200 @error('phone') border-red-500 @enderror"
            placeholder="Enter your phone number"
        >
        @error('phone')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Password -->
    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
        <div class="relative">
            <input 
                type="password" 
                id="password" 
                name="password" 
                required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-200 pr-12 @error('password') border-red-500 @enderror"
                placeholder="Create a strong password"
            >
            <button 
                type="button" 
                onclick="togglePassword('password')" 
                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
            >
                <svg id="eye-open-1" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                <svg id="eye-closed-1" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                </svg>
            </button>
        </div>
        @error('password')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
        <p class="text-gray-500 text-xs mt-1">Password must be at least 8 characters long</p>
    </div>

    <!-- Confirm Password -->
    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
        <div class="relative">
            <input 
                type="password" 
                id="password_confirmation" 
                name="password_confirmation" 
                required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-200 pr-12"
                placeholder="Confirm your password"
            >
            <button 
                type="button" 
                onclick="togglePassword('password_confirmation')" 
                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700"
            >
                <svg id="eye-open-2" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                <svg id="eye-closed-2" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Terms and Conditions -->
    <div class="flex items-start">
        <input 
            type="checkbox" 
            id="terms" 
            name="terms" 
            required
            class="rounded border-gray-300 text-brand-purple shadow-sm focus:border-brand-purple focus:ring focus:ring-brand-purple focus:ring-opacity-50 mt-1"
        >
        <label for="terms" class="ml-3 text-sm text-gray-600">
            I agree to the 
            <a href="#" class="brand-purple hover:text-brand-red transition-colors">Terms of Service</a> 
            and 
            <a href="#" class="brand-purple hover:text-brand-red transition-colors">Privacy Policy</a>
        </label>
    </div>

    <!-- Submit Button -->
    <button 
        type="submit" 
        class="w-full bg-gradient-brand text-white py-3 px-4 rounded-lg font-semibold hover:bg-gradient-brand-reverse transition-all duration-200 transform hover:scale-105 shadow-lg"
    >
        Create Account
    </button>
</form>

<!-- Sign In Link -->
<div class="text-center mt-8 pt-6 border-t border-gray-200">
    <p class="text-gray-600">
        Already have an account? 
        <a href="{{ route('login') }}" class="brand-purple hover:text-brand-red font-semibold transition-colors">
            Sign in here
        </a>
    </p>
</div>

<script>
function togglePassword(inputId) {
    const passwordInput = document.getElementById(inputId);
    const eyeOpen = document.getElementById('eye-open-' + (inputId === 'password' ? '1' : '2'));
    const eyeClosed = document.getElementById('eye-closed-' + (inputId === 'password' ? '1' : '2'));
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
    } else {
        passwordInput.type = 'password';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
    }
}
</script>
@endsection