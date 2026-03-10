
@extends('layouts.app')

@section('title', $course->meta_title)

@section('content')

    
    <style>
        

        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
        }

        .hover-lift {
            transition: transform 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
        }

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
        .stagger-3 { animation-delay: 0.3s; }
        .stagger-4 { animation-delay: 0.4s; }

        .modal-overlay {
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            transform: scale(0.9);
            opacity: 0;
            transition: all 0.3s ease;
        }

        .modal-content.show {
            transform: scale(1);
            opacity: 1;
        }

        .radio-checked {
            background-color: #a22a72;
            border-color: #a22a72;
        }

        .checkbox-checked {
            background-color: #a22a72;
            border-color: #a22a72;
        }

        .promo-banner {
            background: linear-gradient(135deg, #ff6b6b, #feca57, #48cae4, #f38ba8);
            background-size: 300% 300%;
            animation: gradientShift 4s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .pulse-glow {
            animation: pulseGlow 2s ease-in-out infinite alternate;
        }

        @keyframes pulseGlow {
            from { box-shadow: 0 0 20px rgba(227, 31, 33, 0.4); }
            to { box-shadow: 0 0 30px rgba(227, 31, 33, 0.8), 0 0 40px rgba(227, 31, 33, 0.4); }
        }

        .course-outline ol {
        counter-reset: item;
        padding-left: 0;
        margin: 0;
        }
        
        .course-outline ol li {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1rem;
            counter-increment: item;
        }
        
        .course-outline ol li:before {
            content: counter(item);
            flex-shrink: 0;
            width: 1.5rem;
            height: 1.5rem;
            background: linear-gradient(135deg, #a22a72 0%, #e31f21 100%);
            color: white;
            font-size: 0.875rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.75rem;
            border-radius: 2px;
        }
        
        .course-outline ul {
            padding-left: 0;
            margin: 0;
        }
        
        .course-outline ul li {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        
        .course-outline ul li:before {
            content: "â€¢";
            flex-shrink: 0;
            width: 1.5rem;
            height: 1.5rem;
            background: linear-gradient(135deg, #a22a72 0%, #e31f21 100%);
            color: white;
            font-size: 0.875rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.75rem;
            border-radius: 2px;
        }
    </style>


        <!-- Main Course Section (academy-course-details.blade.php)-->
   <!-- Main Course Section (academy-course-details.blade.php)-->
<section class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        
        <!-- Currency Selector -->
        <div class="fade-in stagger-0 mb-8 flex justify-end">
            <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                <label for="currencySelector" class="block text-sm font-medium text-gray-700 mb-2 font-poppins">
                    Select Currency:
                </label>
                <select id="currencySelector" class="border border-gray-300 rounded-md px-3 py-2 bg-white text-gray-900 font-poppins focus:ring-2 focus:ring-purple-500 focus:border-purple-500" onchange="switchCurrency()">
                    @foreach(App\Models\Currency::active()->get() as $currency)
                        <option value="{{ $currency->id }}" {{ session('currency_id') == $currency->id || (!session('currency_id') && $currency->is_default) ? 'selected' : '' }}>
                            {{ $currency->code }} ({{ $currency->symbol }}) - {{ $currency->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Course Header -->
        <div class="fade-in stagger-1 grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 mb-16">
            <!-- Course Image -->
            <div class="relative overflow-hidden">
                {!! $course->getResponsiveImageHtml('w-full h-80 lg:h-96 object-cover hover-lift') !!}
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
            </div>
            
            <!-- Course Info -->
            <div class="space-y-6">
                <h1 class="font-playfair text-2xl md:text-4xl lg:text-4xl font-semibold text-gradient-brand leading-tight">
                    {{ $course->title }}
                </h1>
                
                <div class="text-gray-500 text-base md:text-lg leading-relaxed font-poppins description">
                    {!! $course->description !!}
                </div>
                
                <div class="grid grid-cols-2 gap-4 pt-4">
                    <div class="text-center p-4 bg-white border border-gray-200">
                        <div class="text-xl font-bold brand-purple font-playfair">{{ $course->duration_weeks }} Weeks</div>
                        <div class="text-sm text-gray-500 font-poppins">Duration</div>
                    </div>
                    <div class="text-center p-4 bg-white border border-gray-200">
                        <div class="text-xl font-bold brand-red font-playfair">
                            {{ $course->has_certificate ? 'Certificate' : 'Completion' }}
                        </div>
                        <div class="text-sm text-gray-500 font-poppins">
                            {{ $course->has_certificate ? 'Completion' : 'Award' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Course Details Grid -->
        <div class="fade-in stagger-2 grid grid-cols-1 lg:grid-cols-3 gap-8 mb-20">
            <!-- Course Outline -->
            <div class="lg:col-span-2 bg-white border border-gray-200 p-8">
                <h2 class="font-playfair text-3xl font-bold brand-purple mb-6">Course Outline</h2>
                
                @if($course->outline && is_array($course->outline))
                    <ul class="space-y-4 font-poppins">
                        @foreach($course->outline as $index => $item)
                            <li class="flex items-start space-x-3">
                                <span class="flex-shrink-0 w-6 h-6 bg-gradient-brand text-white text-sm flex items-center justify-center font-semibold">{{ $index + 1 }}</span>
                                <span class="text-gray-600">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                @elseif($course->outline)
                    <!-- Handle HTML formatted outline from database -->
                    <div class="course-outline font-poppins">
                        {!! $course->outline !!}
                    </div>
                @else
                    <p class="text-gray-500 font-poppins">Course outline will be provided upon enrollment.</p>
                @endif
                
                <div class="mt-8 p-4 bg-gray-50 border-l-4 border-brand-purple">
                    <p class="text-gray-700 font-poppins">
                        <strong class="brand-purple">Note:</strong> Students collaborate together on practical cooking sessions, 
                        fostering teamwork and real-world experience in professional kitchen environments.
                    </p>
                </div>
            </div>

            <!-- Pricing Packages -->
            <div class="bg-white border border-gray-200 p-8">
                <h2 class="font-playfair text-3xl font-bold brand-red mb-6">Course Packages</h2>
                
                <div id="pricingContent" class="space-y-6 font-poppins">
                    <!-- Pricing content will be loaded here via JavaScript -->
                </div>
                
                <!-- Package comparison note -->
                <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-blue-800 font-poppins text-sm">
                        <strong>💡 Tip:</strong> Choose your preferred package at checkout. Both packages include expert training and career support.
                    </p>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="fade-in stagger-3 text-center bg-white border border-gray-200 p-12 mb-16">
            <h2 class="font-playfair text-2xl font-semibold brand-purple mb-4">Ready to Transform Your Culinary Career?</h2>
            <p class="text-gray-600 text-base mb-8 max-w-2xl mx-auto font-poppins">
                Join hundreds of successful chefs who have elevated their skills with our comprehensive culinary program. 
                Start your journey towards becoming a professional chef today.
            </p>
            <a href="{{ route('academy.course.checkout', $course->slug) }}" 
               class="inline-block bg-gradient-brand hover:bg-gradient-brand-reverse text-white font-medium py-4 px-8 rounded-md text-base transition-all duration-300 transform hover:scale-105 font-poppins">
                Choose Your Package & Apply Now
            </a>
        </div>
    </div>
</section>

<!-- Other Courses Section -->
@if(isset($relatedCourses) && $relatedCourses->count() > 0)
<section class="bg-white py-16 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="fade-in stagger-4 text-center mb-12">
            <h2 class="font-playfair text-2xl md:text-3xl font-semibold text-gradient-brand mb-4">Related Courses</h2>
            <p class="text-gray-600 text-base font-poppins max-w-2xl mx-auto">
                Explore our comprehensive range of culinary and hospitality courses to build your complete skill set
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($relatedCourses as $relatedCourse)
            <div class="bg-gray-50 border border-gray-200 overflow-hidden hover-lift">
                {!! $relatedCourse->getResponsiveImageHtml('w-full h-48 object-cover') !!}
                <div class="p-6">
                    <h3 class="font-playfair text-xl font-bold brand-purple mb-2">{{ $relatedCourse->title }}</h3>
                    <p class="text-gray-600 mb-4 font-poppins">{{ $relatedCourse->short_description ?: Str::limit($relatedCourse->description, 80) }}</p>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm text-gray-500 font-poppins">{{ $relatedCourse->duration_weeks }} Weeks</span>
                        <span class="font-semibold brand-red font-poppins" id="related-course-price-{{ $relatedCourse->id }}">
                            <!-- Price will be updated via JavaScript -->
                        </span>
                    </div>
                    <a href="{{ route('academy.course.details', $relatedCourse->slug) }}" 
                       class="block text-center bg-gray-100 hover:bg-gray-200 text-gray-800 py-2 px-4 rounded transition-colors duration-200">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<script>
    // Course data
    const courseId = {{ $course->id }};
    let currentCurrency = {{ session('currency_id') ?? App\Models\Currency::getDefault()->id }};
    
    // Load pricing data on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadPricingData(currentCurrency);
        updateRelatedCoursesPricing(currentCurrency);
    });

    // Switch currency function
    async function switchCurrency() {
        const selector = document.getElementById('currencySelector');
        const newCurrencyId = selector.value;
        
        try {
            // Update session currency
            const response = await fetch('/api/set-currency', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    currency_id: newCurrencyId
                })
            });

            if (response.ok) {
                currentCurrency = newCurrencyId;
                loadPricingData(newCurrencyId);
                updateRelatedCoursesPricing(newCurrencyId);
            }
        } catch (error) {
            console.error('Error switching currency:', error);
        }
    }

    // Load pricing data for current currency
    async function loadPricingData(currencyId) {
        try {
            const response = await fetch(`/api/courses/${courseId}/pricing?currency_id=${currencyId}`);
            const data = await response.json();
            
            if (data.success) {
                updatePricingDisplay(data.packages);
            }
        } catch (error) {
            console.error('Error loading pricing data:', error);
        }
    }

    // Update pricing display
    function updatePricingDisplay(packages) {
        const pricingContent = document.getElementById('pricingContent');
        const currencySymbol = packages.currency_symbol;
        
        let html = '';
        
        // Basic Package
        const basic = packages.basic;
        html += `
            <div class="border border-gray-200 rounded-lg p-6 bg-gray-50">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-playfair text-xl font-bold brand-purple">${basic.name}</h3>
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Popular</span>
                </div>
                
                <div class="space-y-3 mb-4">
                    ${basic.has_discount ? `
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Course Fee</span>
                            <div class="text-right">
                                <span class="line-through text-gray-400 text-sm">${currencySymbol}${basic.course_fee.toLocaleString()}</span>
                                <br>
                                <span class="font-semibold text-green-600">${currencySymbol}${basic.effective_course_fee.toLocaleString()}</span>
                            </div>
                        </div>
                    ` : `
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Course Fee</span>
                            <span class="font-semibold">${currencySymbol}${basic.course_fee.toLocaleString()}</span>
                        </div>
                    `}
                    
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Registration Package</span>
                        <span class="font-semibold">${currencySymbol}${basic.registration_fee.toLocaleString()}</span>
                    </div>
                    
                    <hr class="border-gray-200">
                    
                    <div class="flex justify-between items-center text-lg font-bold">
                        <span>Total</span>
                        <span class="brand-purple">${currencySymbol}${basic.total.toLocaleString()}</span>
                    </div>
                </div>
                
                <div class="space-y-2 mb-4">
                    <h4 class="font-semibold text-gray-800">Includes:</h4>
                    <ul class="text-sm text-gray-600 space-y-1">
                        ${basic.includes.map(item => `<li>• ${item}</li>`).join('')}
                    </ul>
                </div>
                
                <div class="space-y-2">
                    <h4 class="font-semibold text-gray-800">Additional Costs:</h4>
                    <ul class="text-sm text-gray-600 space-y-1">
                        ${basic.excludes.map(item => `<li>• ${item}</li>`).join('')}
                    </ul>
                    <p class="text-xs text-gray-500 italic">${basic.note}</p>
                </div>
            </div>
        `;
        
        // Premium Package
        const premium = packages.premium;
        html += `
            <div class="border-2 border-purple-300 rounded-lg p-6 bg-gradient-to-br from-purple-50 to-white relative">
                <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                    <span class="bg-gradient-brand text-white text-xs font-bold px-4 py-1 rounded-full">BEST VALUE</span>
                </div>
                
                <div class="flex items-center justify-between mb-4 mt-2">
                    <h3 class="font-playfair text-xl font-bold brand-purple">${premium.name}</h3>
                    <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded">All-Inclusive</span>
                </div>
                
                <div class="space-y-3 mb-4">
                    ${premium.has_discount ? `
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Package Fee</span>
                            <div class="text-right">
                                <span class="line-through text-gray-400 text-sm">${currencySymbol}${premium.package_fee.toLocaleString()}</span>
                                <br>
                                <span class="font-semibold text-green-600">${currencySymbol}${premium.total.toLocaleString()}</span>
                            </div>
                        </div>
                        <div class="bg-green-50 border border-green-200 p-2 rounded">
                            <p class="text-sm text-green-700 font-medium">💰 You Save ${currencySymbol}${(premium.package_fee - premium.total).toLocaleString()} with this package!</p>
                        </div>
                    ` : `
                        <div class="flex justify-between items-center text-lg font-bold">
                            <span>Package Fee</span>
                            <span class="brand-purple">${currencySymbol}${premium.total.toLocaleString()}</span>
                        </div>
                    `}
                </div>
                
                <div class="space-y-2 mb-4">
                    <h4 class="font-semibold text-gray-800">Everything Included:</h4>
                    <ul class="text-sm text-gray-600 space-y-1">
                        ${premium.includes.map(item => `<li>• ${item}</li>`).join('')}
                    </ul>
                </div>
                
                <div class="space-y-2">
                    <h4 class="font-semibold text-gray-800">Optional Add-on:</h4>
                    <ul class="text-sm text-gray-600 space-y-1">
                        ${premium.excludes.map(item => `<li>• ${item}</li>`).join('')}
                    </ul>
                    <p class="text-xs text-gray-500 italic">${premium.note}</p>
                </div>
            </div>
        `;
        
        // Hostel Information (if available)
        if (packages.hostel_fee > 0) {
            html += `
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                    <h3 class="font-playfair text-lg font-bold text-yellow-800 mb-3">Hostel Accommodation</h3>
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-yellow-700">Accommodation Fee</span>
                        <span class="font-bold text-lg text-yellow-800">${currencySymbol}${packages.hostel_fee.toLocaleString()}</span>
                    </div>
                    <p class="text-sm text-yellow-700">
                        Optional hostel accommodation available for both packages. 
                        Add this during checkout if needed.
                    </p>
                </div>
            `;
        }
        
        // Payment options note
        html += `
            <div class="bg-gray-100 border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-800 mb-2">Payment Options</h4>
                <p class="text-sm text-gray-600 mb-2">
                    • Pay 70% upfront, balance later<br>
                    • Full payment discount available<br>
                    • Flexible payment plans
                </p>
                <p class="text-xs text-gray-500 italic">
                    Payment details and options will be available at checkout
                </p>
            </div>
        `;
        
        pricingContent.innerHTML = html;
    }

    // Update related courses pricing
    async function updateRelatedCoursesPricing(currencyId) {
        const relatedCourseElements = document.querySelectorAll('[id^="related-course-price-"]');
        
        for (const element of relatedCourseElements) {
            const courseId = element.id.replace('related-course-price-', '');
            
            try {
                const response = await fetch(`/api/courses/${courseId}/pricing?currency_id=${currencyId}`);
                const data = await response.json();
                
                if (data.success) {
                    const basicPrice = data.packages.basic.total;
                    const currencySymbol = data.packages.currency_symbol;
                    element.textContent = `${currencySymbol}${basicPrice.toLocaleString()}`;
                }
            } catch (error) {
                console.error(`Error updating price for course ${courseId}:`, error);
            }
        }
    }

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
        observer.observe(el);
    });

    // Add interactive hover effects
    document.querySelectorAll('.hover-lift').forEach(el => {
        el.addEventListener('mouseenter', () => {
            el.style.transform = 'translateY(-5px)';
        });
        
        el.addEventListener('mouseleave', () => {
            el.style.transform = 'translateY(0)';
        });
    });
</script>


@endsection