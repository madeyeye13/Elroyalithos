@extends('layouts.app')

@section('title', 'El Royalithos | Course Checkout')
@section('content')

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

        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }

        .form-input {
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #a22a72;
        }

        .form-select {
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        .form-select:focus {
            outline: none;
            border-color: #a22a72;
        }

        .required-field::after {
            content: "*";
            color: #e31f21;
            margin-left: 4px;
        }
    </style>


        <!---academy-course-checkout.blade.php--->


    <!---academy-course-checkout.blade.php--->

<!---academy-course-checkout.blade.php--->

<body class="bg-gradient-to-br from-gray-50 via-white to-gray-100 min-h-screen">
    <div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="fade-in stagger-1 text-center mb-12">
                <h1 class="font-playfair text-4xl md:text-5xl lg:text-6xl font-bold text-gradient-brand mb-4">
                    Checkout
                </h1>
                <p class="text-gray-600 text-lg font-poppins">
                    Complete your registration for {{ $course->title }}
                </p>
            </div>

            <!-- Currency Selector -->
            <div class="fade-in stagger-1 mb-8 flex justify-center">
                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                    <label for="currencySelector" class="block text-sm font-semibold text-gray-800 mb-2 font-poppins">
                        Select Currency
                    </label>
                    <select id="currencySelector" class="px-4 py-2 border border-gray-300 rounded-md font-poppins focus:ring-2 focus:ring-brand-purple focus:border-transparent">
                        @foreach($availableCurrencies as $currency)
                            <option value="{{ $currency->id }}" 
                                    data-code="{{ $currency->code }}" 
                                    data-symbol="{{ $currency->symbol }}"
                                    {{ $currency->id == $currentCurrency->id ? 'selected' : '' }}>
                                {{ $currency->name }} ({{ $currency->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Main Content -->
            <div class="fade-in stagger-2 flex flex-col lg:flex-row gap-8 lg:gap-6">

                <!-- Course Details -->
                <div class="flex-1 bg-white border border-gray-200 p-6 lg:p-8 h-fit">
                    <h2 class="font-playfair text-2xl lg:text-3xl font-bold brand-purple mb-6">Course Summary</h2>
                    
                    <!-- Course Image -->
                    <div class="mb-6">
                        <img src="{{ $course->image ? asset('storage/' . $course->image) : 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400&h=250&fit=crop' }}" 
                             alt="{{ $course->title }}" 
                             class="w-full h-48 object-cover rounded-lg">
                    </div>

                    <!-- Course Info -->
                    <div class="space-y-4 mb-6">
                        <h3 class="font-playfair text-xl font-bold brand-purple">{{ $course->title }}</h3>
                        <p class="text-gray-600 text-sm font-poppins leading-relaxed">
                            {{ $course->short_description ?: Str::limit(strip_tags($course->description), 120) }}
                        </p>
                    </div>

                    <!-- Course Details -->
                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600 font-poppins">Duration</span>
                            <span class="font-semibold brand-purple font-poppins">{{ $course->duration_weeks }} Weeks</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-gray-600 font-poppins">Certificate</span>
                            <span class="font-semibold brand-red font-poppins">
                                {{ $course->has_certificate ? 'Included' : 'Completion Award' }}
                            </span>
                        </div>
                    </div>

                    <!-- Package Selection -->
                    <div class="mb-6">
                        <h4 class="font-semibold text-gray-800 mb-4 font-poppins">Select Package</h4>
                        <div class="space-y-3" id="packageSelection">
                            <!-- Basic Package -->
                            <label class="flex items-start space-x-3 cursor-pointer p-4 border-2 border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-200 package-option" data-package="basic">
                                <input type="radio" name="package_type" value="basic" class="w-5 h-5 mt-1 text-brand-purple border-2 border-gray-300" checked onchange="updatePackageSelection()">
                                <div class="flex-1">
                                    <div class="flex justify-between items-start">
                                        <span class="font-medium text-gray-800 font-poppins">Basic Package</span>
                                        <div class="text-right" id="basicPackagePrice">
                                            @php
                                                $basicPricing = $pricingPackages['basic'];
                                                $hasBasicDiscount = isset($basicPricing['has_discount']) && $basicPricing['has_discount'];
                                                $originalBasicTotal = ($basicPricing['course_fee'] ?? 0) + ($basicPricing['registration_fee'] ?? 0);
                                                $discountedBasicTotal = $basicPricing['total'];
                                                // Ensure the higher value is always shown as strikethrough (original price)
                                                if ($hasBasicDiscount && $originalBasicTotal < $discountedBasicTotal) {
                                                    [$originalBasicTotal, $discountedBasicTotal] = [$discountedBasicTotal, $originalBasicTotal];
                                                }
                                            @endphp
                                            
                                            @if($hasBasicDiscount)
                                                <span class="text-gray-500 line-through text-sm block">{{ $currentCurrency->formatPrice($originalBasicTotal) }}</span>
                                                <span class="font-bold brand-purple font-poppins text-green-600">{{ $currentCurrency->formatPrice($discountedBasicTotal) }}</span>
                                            @else
                                                <span class="font-bold brand-purple font-poppins">{{ $currentCurrency->formatPrice($basicPricing['total']) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    @if($hasBasicDiscount)
                                    <div class="mb-2">
                                        <span class="inline-block bg-green-100 text-green-800 text-xs font-medium px-2 py-1 rounded-full">
                                            DISCOUNTED
                                        </span>
                                    </div>
                                    @endif
                                    
                                    <div class="text-sm text-gray-600 font-poppins mt-2">
                                        <div class="mb-2">
                                            <strong>Includes:</strong>
                                            <ul class="list-disc list-inside ml-2">
                                                @foreach($pricingPackages['basic']['includes'] as $item)
                                                    <li>{{ $item }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        @if(!empty($pricingPackages['basic']['excludes']))
                                        <div>
                                            <strong>Additional Costs:</strong>
                                            <ul class="list-disc list-inside ml-2 text-red-600">
                                                @foreach($pricingPackages['basic']['excludes'] as $item)
                                                    <li>{{ $item }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        @endif
                                    </div>
                                    @if($pricingPackages['basic']['note'])
                                    <div class="text-xs text-blue-600 font-poppins mt-2 bg-blue-50 p-2 rounded">
                                        <strong>Note:</strong> {{ $pricingPackages['basic']['note'] }}
                                    </div>
                                    @endif
                                </div>
                            </label>
                            
                            <!-- Premium Package -->
                            <label class="flex items-start space-x-3 cursor-pointer p-4 border-2 border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-200 package-option" data-package="premium">
                                <input type="radio" name="package_type" value="premium" class="w-5 h-5 mt-1 text-brand-purple border-2 border-gray-300" onchange="updatePackageSelection()">
                                <div class="flex-1">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <span class="font-medium text-gray-800 font-poppins">Premium All-Inclusive Package</span>
                                            <span class="inline-block bg-green-100 text-green-800 text-xs font-medium px-2 py-1 rounded-full ml-2">RECOMMENDED</span>
                                        </div>
                                        <div class="text-right" id="premiumPackagePrice">
                                            @php
                                                $premiumPricing = $pricingPackages['premium'];
                                                $hasPremiumDiscount = isset($premiumPricing['has_discount']) && $premiumPricing['has_discount'];
                                                $originalPremiumTotal = $premiumPricing['package_fee'] ?? 0;
                                                $discountedPremiumTotal = $premiumPricing['total'];
                                                // Ensure the higher value is always shown as strikethrough (original price)
                                                if ($hasPremiumDiscount && $originalPremiumTotal < $discountedPremiumTotal) {
                                                    [$originalPremiumTotal, $discountedPremiumTotal] = [$discountedPremiumTotal, $originalPremiumTotal];
                                                }
                                            @endphp
                                            
                                            @if($hasPremiumDiscount)
                                                <span class="text-gray-500 line-through text-sm block">{{ $currentCurrency->formatPrice($originalPremiumTotal) }}</span>
                                                <span class="font-bold brand-purple font-poppins text-green-600">{{ $currentCurrency->formatPrice($discountedPremiumTotal) }}</span>
                                            @else
                                                <span class="font-bold brand-purple font-poppins">{{ $currentCurrency->formatPrice($premiumPricing['total']) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    @if($hasPremiumDiscount)
                                    <div class="mb-2">
                                        <span class="inline-block bg-green-100 text-green-800 text-xs font-medium px-2 py-1 rounded-full">
                                            SPECIAL OFFER
                                        </span>
                                    </div>
                                    @endif
                                    
                                    <div class="text-sm text-gray-600 font-poppins mt-2">
                                        <div class="mb-2">
                                            <strong>Includes:</strong>
                                            <ul class="list-disc list-inside ml-2 text-green-700">
                                                @foreach($pricingPackages['premium']['includes'] as $item)
                                                    <li>{{ $item }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        @if(!empty($pricingPackages['premium']['excludes']))
                                        <div>
                                            <strong>Additional Costs:</strong>
                                            <ul class="list-disc list-inside ml-2 text-red-600">
                                                @foreach($pricingPackages['premium']['excludes'] as $item)
                                                    <li>{{ $item }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        @endif
                                    </div>
                                    @if($pricingPackages['premium']['note'])
                                    <div class="text-xs text-green-600 font-poppins mt-2 bg-green-50 p-2 rounded">
                                        <strong>Note:</strong> {{ $pricingPackages['premium']['note'] }}
                                    </div>
                                    @endif
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Hostel Option -->
                    @if($course->has_hostel_option && $pricingPackages['hostel_fee'] > 0)
                    <div class="mb-6">
                        <label class="flex items-start space-x-3 cursor-pointer p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                            <input type="checkbox" id="hostelCheckbox" class="w-5 h-5 mt-1 text-brand-purple border-2 border-gray-300 form-input" onchange="updateTotal()">
                            <div class="flex-1">
                                <span class="font-medium text-gray-800 font-poppins">Include Hostel Accommodation</span>
                                <div class="text-sm text-gray-500 font-poppins mt-1" id="hostelFeeDisplay">
                                    {{ $currentCurrency->formatPrice($pricingPackages['hostel_fee']) }} additional fee
                                </div>
                                <div class="text-xs text-gray-400 font-poppins mt-1">
                                    Comfortable accommodation during your training period
                                </div>
                            </div>
                        </label>
                    </div>
                    @endif

                    <!-- Total -->
                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-lg font-semibold text-gray-800 font-poppins">Total Fee:</span>
                            <span class="text-2xl font-bold text-gradient-brand font-poppins" id="totalFee">
                                {{ $currentCurrency->formatPrice($pricingPackages['basic']['total']) }}
                            </span>
                        </div>
                        <div class="text-sm text-gray-500 font-poppins">
                            <span>70% Upfront: </span>
                            <span class="font-semibold brand-purple" id="upfrontAmount">
                                {{ $currentCurrency->formatPrice(round($pricingPackages['basic']['total'] * 0.7, 2)) }}
                            </span>
                        </div>
                    </div>

                    <!-- Currency Info Display -->
                    <div class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-sm text-blue-800 font-poppins">
                                Prices shown in <strong id="currentCurrencyDisplay">{{ $currentCurrency->name }} ({{ $currentCurrency->code }})</strong>
                            </span>
                        </div>
                        @if($currentCurrency->code !== 'NGN')
                        <div class="mt-2 text-xs text-blue-600 font-poppins">
                            * Payment will be processed through Paystack and converted to NGN at current exchange rates
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Registration Form -->
                <div class="flex-1 bg-white border border-gray-200 p-6 lg:p-8">
                    <h2 class="font-playfair text-2xl lg:text-3xl font-bold brand-red mb-8">Registration Details</h2>
                    
                    <!-- Currency Loading Indicator -->
                    <div id="currencyLoader" class="hidden mb-6 flex items-center justify-center p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-blue-800 font-poppins">Updating prices...</span>
                    </div>

                    <!-- Error Messages -->
                    <div id="errorContainer" class="hidden mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">There were errors with your submission:</h3>
                                <div class="mt-2 text-sm text-red-700" id="errorList"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Success Message -->
                    <div id="successContainer" class="hidden mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800" id="successMessage"></p>
                            </div>
                        </div>
                    </div>
                    
                    <form id="registrationForm" class="space-y-6">
                        @csrf
                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                        <input type="hidden" name="currency_id" id="selectedCurrencyId" value="{{ $currentCurrency->id }}">
                        <input type="hidden" name="package_type" id="selectedPackageType" value="basic">
                        
                        <!-- Full Name -->
                        <div>
                            <label for="full_name" class="block text-sm font-semibold text-gray-800 mb-2 font-poppins required-field">
                                Full Name
                            </label>
                            <input type="text" id="full_name" name="full_name" required 
                                   class="w-full px-4 py-3 form-input font-poppins" 
                                   placeholder="Enter your full name">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-800 mb-2 font-poppins required-field">
                                Email Address
                            </label>
                            <input type="email" id="email" name="email" required 
                                   class="w-full px-4 py-3 form-input font-poppins" 
                                   placeholder="Enter your email address">
                        </div>

                        <!-- Date of Birth -->
                        <div>
                            <label for="date_of_birth" class="block text-sm font-semibold text-gray-800 mb-2 font-poppins required-field">
                                Date of Birth
                            </label>
                            <input type="date" id="date_of_birth" name="date_of_birth" required 
                                   class="w-full px-4 py-3 form-input font-poppins"
                                   max="{{ date('Y-m-d', strtotime('-16 years')) }}">
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label for="phone_number" class="block text-sm font-semibold text-gray-800 mb-2 font-poppins required-field">
                                Phone Number
                            </label>
                            <input type="tel" id="phone_number" name="phone_number" required 
                                   class="w-full px-4 py-3 form-input font-poppins" 
                                   placeholder="Enter your phone number">
                        </div>

                        <!-- Qualification -->
                        <div>
                            <label for="qualification" class="block text-sm font-semibold text-gray-800 mb-2 font-poppins">
                                Qualification (Optional)
                            </label>
                            <select id="qualification" name="qualification" 
                                    class="w-full px-4 py-3 form-select font-poppins appearance-none">
                                <option value="">Select your qualification</option>
                                <option value="national-diploma">National Diploma</option>
                                <option value="higher-national-diploma">Higher National Diploma</option>
                                <option value="bachelor-sciences">Bachelor of Sciences</option>
                                <option value="bachelor-arts">Bachelor of Arts</option>
                                <option value="bachelor-education">Bachelor of Education</option>
                                <option value="masters">Masters Degree</option>
                                <option value="others">Others</option>
                            </select>
                        </div>

                        <!-- Location Fields -->
                        <div class="grid grid-cols-1 min-[728px]:grid-cols-3 gap-4">
                            <!-- State -->
                            <div>
                                <label for="state" class="block text-sm font-semibold text-gray-800 mb-2 font-poppins">
                                    State (Optional)
                                </label>
                                <input type="text" id="state" name="state" 
                                       class="w-full px-4 py-3 form-input font-poppins" 
                                       placeholder="Enter your state">
                            </div>

                            <!-- City -->
                            <div>
                                <label for="city" class="block text-sm font-semibold text-gray-800 mb-2 font-poppins">
                                    City (Optional)
                                </label>
                                <input type="text" id="city" name="city" 
                                       class="w-full px-4 py-3 form-input font-poppins" 
                                       placeholder="Enter your city">
                            </div>

                            <!-- Country -->
                            <div>
                                <label for="country" class="block text-sm font-semibold text-gray-800 mb-2 font-poppins">
                                    Country (Optional)
                                </label>
                                <input type="text" id="country" name="country" 
                                       class="w-full px-4 py-3 form-input font-poppins" 
                                       placeholder="Enter your country" value="Nigeria">
                            </div>
                        </div>

                        <!-- Culinary Skills -->
                        <div>
                            <label for="culinary_skills" class="block text-sm font-semibold text-gray-800 mb-2 font-poppins required-field">
                                Do you have any culinary skills?
                            </label>
                            <select id="culinary_skills" name="culinary_skills" required 
                                    class="w-full px-4 py-3 form-select font-poppins appearance-none">
                                <option value="">Select an option</option>
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>

                        <!-- How did you find us -->
                        <div>
                            <label for="referral_source" class="block text-sm font-semibold text-gray-800 mb-2 font-poppins">
                                How did you find us? (Optional)
                            </label>
                            <select id="referral_source" name="referral_source" 
                                    class="w-full px-4 py-3 form-select font-poppins appearance-none">
                                <option value="">Select an option</option>
                                <option value="instagram">Instagram</option>
                                <option value="facebook">Facebook</option>
                                <option value="tiktok">TikTok</option>
                                <option value="google">Google</option>
                                <option value="friend">A Friend</option>
                                <option value="website">Your Website</option>
                                <option value="others">Others</option>
                            </select>
                        </div>

                        <!-- Training Start Date -->
                        <div>
                            <label for="training_start_date" class="block text-sm font-semibold text-gray-800 mb-2 font-poppins required-field">
                                Training Start Date
                            </label>
                            <input type="date" id="training_start_date" name="training_start_date" required 
                                   class="w-full px-4 py-3 form-input font-poppins"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        </div>

                        <!-- Payment Option -->
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="font-semibold text-gray-800 mb-4 font-poppins">Payment Option</h3>
                            <div class="space-y-3">
                                <label class="flex items-center space-x-3 cursor-pointer p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                    <input type="radio" name="payment_type" value="full" class="w-5 h-5 text-brand-purple border-2 border-gray-300" checked onchange="updatePaymentAmounts()">
                                    <div class="flex-1">
                                        <span class="font-medium text-gray-800 font-poppins">Full Payment</span>
                                        <div class="text-sm text-gray-500 font-poppins" id="fullPaymentAmount">
                                            {{ $currentCurrency->formatPrice($pricingPackages['basic']['total']) }}
                                        </div>
                                    </div>
                                </label>
                                
                                <label class="flex items-center space-x-3 cursor-pointer p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                    <input type="radio" name="payment_type" value="upfront" class="w-5 h-5 text-brand-purple border-2 border-gray-300" onchange="updatePaymentAmounts()">
                                    <div class="flex-1">
                                        <span class="font-medium text-gray-800 font-poppins">70% Upfront Payment</span>
                                        <div class="text-sm text-gray-500 font-poppins" id="upfrontPaymentAmount">
                                            {{ $currentCurrency->formatPrice(round($pricingPackages['basic']['total'] * 0.7, 2)) }}
                                        </div>
                                        <div class="text-xs text-gray-400 font-poppins mt-1">Remaining 30% to be paid before course completion</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-6">
                            <button type="submit" id="submitBtn"
                                    class="w-full bg-gradient-brand hover:bg-gradient-brand-reverse text-white font-bold py-4 px-6 text-lg font-poppins transition-all duration-300 transform hover:scale-105">
                                <span id="submitText">Proceed to Payment</span>
                                <span id="loadingText" class="hidden">Processing...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <script>
    // Global variables
    let pricingPackages = @json($pricingPackages);
    let currentCurrency = {
        id: {{ $currentCurrency->id }},
        code: '{{ $currentCurrency->code }}',
        symbol: '{{ $currentCurrency->symbol }}',
        name: '{{ $currentCurrency->name }}'
    };
    let availableCurrencies = @json($availableCurrencies);
    let currentTotal = 0;
    let includeHostel = false;
    let selectedPackage = 'basic';

    console.log('Initial pricing packages:', pricingPackages);

    // Initialize on page load
    function initializePackageData() {
        selectedPackage = 'basic'; // Default package
        updatePackageSelection();
        updateCurrencyInfo();
    }

    // Update package selection and visual indicators
    function updatePackageSelection() {
        const packageInputs = document.querySelectorAll('input[name="package_type"]');
        const packageOptions = document.querySelectorAll('.package-option');
        
        // Get selected package
        for (let input of packageInputs) {
            if (input.checked) {
                selectedPackage = input.value;
                break;
            }
        }

        // Update hidden form field
        document.getElementById('selectedPackageType').value = selectedPackage;

        // Update visual styling
        packageOptions.forEach(option => {
            const isSelected = option.dataset.package === selectedPackage;
            if (isSelected) {
                option.classList.remove('border-gray-200');
                option.classList.add('border-brand-purple', 'bg-purple-50');
            } else {
                option.classList.add('border-gray-200');
                option.classList.remove('border-brand-purple', 'bg-purple-50');
            }
        });

        console.log('Package selected:', selectedPackage);
        
        // Update pricing display
        updateDisplayPrices();
    }

    // Currency switcher
    document.getElementById('currencySelector').addEventListener('change', function() {
        const selectedCurrencyId = this.value;
        const selectedOption = this.options[this.selectedIndex];
        
        // Show loading indicator
        showCurrencyLoader(true);
        
        // Switch currency via AJAX
        fetch('{{ route("currency.switch") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('[name="_token"]').value,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                currency_id: selectedCurrencyId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update current currency
                currentCurrency = data.currency;
                document.getElementById('selectedCurrencyId').value = currentCurrency.id;
                
                // Update pricing for new currency
                updatePackagePricing(selectedCurrencyId);
            } else {
                showError('Failed to switch currency. Please try again.');
                // Revert selector
                this.value = currentCurrency.id;
            }
        })
        .catch(error => {
            console.error('Currency switch error:', error);
            showError('Currency switch failed. Please try again.');
            // Revert selector
            this.value = currentCurrency.id;
        })
        .finally(() => {
            showCurrencyLoader(false);
        });
    });

    // Update package pricing for new currency
    // Update package pricing for new currency
    function updatePackagePricing(currencyId) {
        fetch('{{ route("course.calculate.pricing", $course->slug) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('[name="_token"]').value,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                currency_id: currencyId,
                package_type: selectedPackage,
                include_hostel: includeHostel,
                payment_type: getSelectedPaymentType()
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Pricing data received:', data);
            
            // Update pricing packages with new currency data
            if (data.breakdown) {
                // Update basic package pricing
                pricingPackages.basic.course_fee = parseFloat(data.breakdown.basic_course_fee) || pricingPackages.basic.course_fee;
                pricingPackages.basic.registration_fee = parseFloat(data.breakdown.basic_registration_fee) || pricingPackages.basic.registration_fee;
                pricingPackages.basic.total = parseFloat(data.breakdown.basic_total) || pricingPackages.basic.total;
                pricingPackages.basic.discounted_price = parseFloat(data.breakdown.basic_discounted_price) || 0;
                pricingPackages.basic.has_discount = data.breakdown.basic_has_discount || false;
                
                // Update premium package pricing
                pricingPackages.premium.package_fee = parseFloat(data.breakdown.premium_package_fee) || pricingPackages.premium.package_fee;
                pricingPackages.premium.total = parseFloat(data.breakdown.premium_total) || pricingPackages.premium.total;
                pricingPackages.premium.discounted_price = parseFloat(data.breakdown.premium_discounted_price) || 0;
                pricingPackages.premium.has_discount = data.breakdown.premium_has_discount || false;
                
                // Update hostel fee
                pricingPackages.hostel_fee = parseFloat(data.breakdown.hostel_fee) || pricingPackages.hostel_fee;
                
                // Update currency info
                pricingPackages.currency = {
                    code: data.currency_code,
                    symbol: data.currency_symbol,
                    name: data.currency_name
                };
            }
            
            console.log('Updated pricing packages:', pricingPackages);
            
            // Update all display elements
            updateDisplayPrices();
            updateCurrencyInfo();
        })
        .catch(error => {
            console.error('Pricing update error:', error);
            showError('Failed to update pricing. Please try again.');
        });
    }

    // Update all display prices
    function updateDisplayPrices() {
        console.log('Updating display prices...', {
            selectedPackage,
            includeHostel,
            pricingPackages
        });

        // Get selected package data
        const packageData = pricingPackages[selectedPackage];
        if (!packageData) {
            console.error('Package data not found for:', selectedPackage);
            return;
        }

        let packageTotal = parseFloat(packageData.total) || 0;
        let hostelFee = parseFloat(pricingPackages.hostel_fee) || 0;
        
        // Calculate total with hostel if selected
        currentTotal = packageTotal + (includeHostel ? hostelFee : 0);
        
        // Calculate upfront amount (70%)
        const upfrontAmount = currentTotal > 0 ? Math.round(currentTotal * 0.7 * 100) / 100 : 0;
        
        console.log('Price calculation:', {
            packageTotal,
            hostelFee,
            includeHostel,
            currentTotal,
            upfrontAmount
        });

        // Update basic package price with discount display
        const basicPackagePrice = document.getElementById('basicPackagePrice');
        if (basicPackagePrice) {
            const basicData = pricingPackages.basic;
            if (basicData.has_discount && parseFloat(basicData.discounted_price) > 0) {
                // Use parseFloat explicitly to avoid string concatenation from decimal-cast DB values
                const basicOriginal = parseFloat(basicData.course_fee) + parseFloat(basicData.registration_fee || 0);
                const basicDiscounted = parseFloat(basicData.total) || 0;
                // Always show the higher value as strikethrough (original) and lower as prominent (discounted)
                const basicStrikethrough = basicOriginal > basicDiscounted ? basicOriginal : basicDiscounted;
                const basicProminent = basicOriginal > basicDiscounted ? basicDiscounted : basicOriginal;
                basicPackagePrice.innerHTML = `
                    <span class="text-gray-500 line-through text-sm">${formatPrice(basicStrikethrough)}</span>
                    <span class="text-green-600 font-bold">${formatPrice(basicProminent)}</span>
                `;
            } else {
                basicPackagePrice.textContent = formatPrice(parseFloat(basicData.total) || 0);
            }
        }

        // Update premium package price with discount display
        const premiumPackagePrice = document.getElementById('premiumPackagePrice');
        if (premiumPackagePrice) {
            const premiumData = pricingPackages.premium;
            if (premiumData.has_discount && parseFloat(premiumData.discounted_price) > 0) {
                // Use parseFloat explicitly to avoid string concatenation from decimal-cast DB values
                const premiumOriginal = parseFloat(premiumData.package_fee) || 0;
                const premiumDiscounted = parseFloat(premiumData.total) || 0;
                // Always show the higher value as strikethrough (original) and lower as prominent (discounted)
                const premiumStrikethrough = premiumOriginal > premiumDiscounted ? premiumOriginal : premiumDiscounted;
                const premiumProminent = premiumOriginal > premiumDiscounted ? premiumDiscounted : premiumOriginal;
                premiumPackagePrice.innerHTML = `
                    <span class="text-gray-500 line-through text-sm">${formatPrice(premiumStrikethrough)}</span>
                    <span class="text-green-600 font-bold">${formatPrice(premiumProminent)}</span>
                `;
            } else {
                premiumPackagePrice.textContent = formatPrice(parseFloat(premiumData.total) || 0);
            }
        }

        // Update other price displays
        const hostelFeeDisplay = document.getElementById('hostelFeeDisplay');
        const totalFeeDisplay = document.getElementById('totalFee');
        const upfrontAmountDisplay = document.getElementById('upfrontAmount');
        const fullPaymentAmount = document.getElementById('fullPaymentAmount');
        const upfrontPaymentAmount = document.getElementById('upfrontPaymentAmount');
        
        if (hostelFeeDisplay) {
            hostelFeeDisplay.textContent = formatPrice(hostelFee) + ' additional fee';
        }
        if (totalFeeDisplay) {
            totalFeeDisplay.textContent = formatPrice(currentTotal);
        }
        if (upfrontAmountDisplay) {
            upfrontAmountDisplay.textContent = formatPrice(upfrontAmount);
        }
        if (fullPaymentAmount) {
            fullPaymentAmount.textContent = formatPrice(currentTotal);
        }
        if (upfrontPaymentAmount) {
            upfrontPaymentAmount.textContent = formatPrice(upfrontAmount);
        }
    }

    // Update currency info display
    function updateCurrencyInfo() {
        const currencyDisplay = document.getElementById('currentCurrencyDisplay');
        if (currencyDisplay) {
            currencyDisplay.textContent = `${currentCurrency.name} (${currentCurrency.code})`;
        }
    }

    // Format price with current currency
    // Enhanced format price function
    function formatPrice(amount) {
        // Ensure amount is a valid number
        const numericAmount = parseFloat(amount) || 0;
        
        // For whole numbers, don't show decimals
        const options = {
            minimumFractionDigits: numericAmount % 1 === 0 ? 0 : 2,
            maximumFractionDigits: 2
        };
        
        return currentCurrency.symbol + numericAmount.toLocaleString('en-US', options);
    }

    // Show/hide currency loader
    function showCurrencyLoader(show) {
        const loader = document.getElementById('currencyLoader');
        if (loader) {
            if (show) {
                loader.classList.remove('hidden');
            } else {
                loader.classList.add('hidden');
            }
        }
    }

    // Get selected payment type
    function getSelectedPaymentType() {
        const paymentTypeInputs = document.querySelectorAll('input[name="payment_type"]');
        for (let input of paymentTypeInputs) {
            if (input.checked) {
                return input.value;
            }
        }
        return 'full';
    }

    // Update total when hostel option changes
    function updateTotal() {
        const hostelCheckbox = document.getElementById('hostelCheckbox');
        includeHostel = hostelCheckbox && hostelCheckbox.checked;
        console.log('Hostel selection changed:', includeHostel);
        updateDisplayPrices();
    }

    // Update payment amounts when payment type changes
    function updatePaymentAmounts() {
        console.log('Payment type changed to:', getSelectedPaymentType());
        updateDisplayPrices();
    }

    // Error handling functions
    function showError(message, errors = null) {
        const errorContainer = document.getElementById('errorContainer');
        const errorList = document.getElementById('errorList');
        const successContainer = document.getElementById('successContainer');
        
        if (successContainer) {
            successContainer.classList.add('hidden');
        }
        
        let errorHtml = '<p>' + message + '</p>';
        if (errors) {
            errorHtml += '<ul class="mt-1 list-disc list-inside">';
            Object.keys(errors).forEach(key => {
                errors[key].forEach(error => {
                    errorHtml += '<li>' + error + '</li>';
                });
            });
            errorHtml += '</ul>';
        }
        
        if (errorList) {
            errorList.innerHTML = errorHtml;
        }
        if (errorContainer) {
            errorContainer.classList.remove('hidden');
            // Scroll to error
            errorContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    function showSuccess(message) {
        const successContainer = document.getElementById('successContainer');
        const successMessage = document.getElementById('successMessage');
        const errorContainer = document.getElementById('errorContainer');
        
        if (errorContainer) {
            errorContainer.classList.add('hidden');
        }
        if (successMessage) {
            successMessage.textContent = message;
        }
        if (successContainer) {
            successContainer.classList.remove('hidden');
            // Scroll to success
            successContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    function toggleSubmitButton(loading = false) {
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const loadingText = document.getElementById('loadingText');
        
        if (submitBtn) {
            if (loading) {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
                if (submitText) submitText.classList.add('hidden');
                if (loadingText) loadingText.classList.remove('hidden');
            } else {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
                if (submitText) submitText.classList.remove('hidden');
                if (loadingText) loadingText.classList.add('hidden');
            }
        }
    }

    // Form submission
    document.getElementById('registrationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        console.log('Form submission started with data:', {
            selectedPackage,
            includeHostel,
            paymentType: getSelectedPaymentType(),
            currentTotal,
            currencyId: currentCurrency.id
        });
        
        toggleSubmitButton(true);
        
        // Get form data
        const formData = new FormData(this);
        
        // Add package and hostel options
        formData.set('package_type', selectedPackage);
        formData.append('include_hostel', includeHostel ? '1' : '0');
        
        // Ensure currency_id is set
        formData.set('currency_id', currentCurrency.id);
        
        // Submit to Laravel backend
        fetch('{{ route("course.registration.store", $course->slug) }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Registration response:', data);
            
            if (data.success) {
                let successMsg = data.message;
                if (currentCurrency.code !== 'NGN') {
                    successMsg += ` Payment will be processed in NGN through Paystack.`;
                }
                showSuccess(successMsg);
                
                // Redirect to payment after short delay
                setTimeout(() => {
                    if (data.payment_data && data.payment_data.authorization_url) {
                        window.location.href = data.payment_data.authorization_url;
                    } else {
                        // Fallback redirect
                        window.location.href = '{{ route("academy") }}';
                    }
                }, 2000);
            } else {
                showError(data.message, data.errors);
                toggleSubmitButton(false);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('An error occurred. Please try again.');
            toggleSubmitButton(false);
        });
    });

    // Add scroll-triggered animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    document.querySelectorAll('.fade-in').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
        observer.observe(el);
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, initializing...');
        initializePackageData();
    });
</script>
</body>

@endsection