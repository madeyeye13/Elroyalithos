@extends('auth.layout')

@section('title', 'Forgot Password')

@section('content')
<div class="text-center mb-8">
    <h2 class="text-3xl font-bold text-gray-900 font-playfair">Forgot Password?</h2>
    <p class="text-gray-600 mt-2">Enter your email address and we'll send you a password reset link</p>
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

<!-- Success Messages -->
@if (session('status'))
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6 alert-auto-hide">
        <div class="flex">
            <svg class="w-5 h-5 text-green-400 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-green-700 text-sm">{{ session('status') }}</p>
        </div>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}" class="space-y-6">
    @csrf
    
    <!-- Email -->
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
        <input 
            type="email" 
            id="email" 
            name="email" 
            value="{{ old('email') }}" 
            required 
            autofocus
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none input-focus transition-all duration-200 @error('email') border-red-500 @enderror"
            placeholder="Enter your email address"
        >
        @error('email')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Submit Button -->
    <button 
        type="submit" 
        class="w-full bg-gradient-brand text-white py-3 px-4 rounded-lg font-semibold hover:bg-gradient-brand-reverse transition-all duration-200 transform hover:scale-105 shadow-lg"
    >
        Send Password Reset Link
    </button>
</form>

<!-- Back to Login -->
<div class="text-center mt-8 pt-6 border-t border-gray-200">
    <p class="text-gray-600">
        Remember your password? 
        <a href="{{ route('login') }}" class="brand-purple hover:text-brand-red font-semibold transition-colors">
            Back to Login
        </a>
    </p>
</div>

<!-- Additional Help -->
<div class="mt-6 text-center">
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-400 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <div class="text-left">
                <p class="text-blue-700 text-sm font-medium">Need help?</p>
                <p class="text-blue-600 text-sm mt-1">If you don't receive the email within a few minutes, check your spam folder or contact support.</p>
            </div>
        </div>
    </div>
</div>
@endsection