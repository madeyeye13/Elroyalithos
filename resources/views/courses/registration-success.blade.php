@extends('layouts.app')

@section('title', $registration->course->title . ' - Registration Successful')
@section('content')


<style>
        :root {
            --brand-purple: #8B5CF6;
            --brand-red: #EF4444;
            --brand-gradient: linear-gradient(135deg, #8B5CF6 0%, #EC4899 50%, #EF4444 100%);
            --success-color: #10B981;
            --warning-color: #F59E0B;
            --surface: #FFFFFF;
            --surface-elevated: #F8FAFC;
            --surface-glass: rgba(255, 255, 255, 0.8);
            --border-light: #E2E8F0;
            --border-medium: #CBD5E1;
            --text-primary: #0F172A;
            --text-secondary: #475569;
            --text-muted: #64748B;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

       
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(2deg); }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .success-page {
            background: var(--surface-glass);
            backdrop-filter: blur(20px);
            border-radius: 32px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            position: relative;
        }

        /* Decorative elements */
        .success-page::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--brand-gradient);
        }

        .success-page::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.05) 0%, transparent 70%);
            animation: rotate 30s linear infinite;
            pointer-events: none;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Header Section */
        .header {
            padding: clamp(2rem, 6vw, 4rem) clamp(1.5rem, 4vw, 3rem);
            text-align: center;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.95) 100%);
            position: relative;
            z-index: 1;
        }

        .success-icon {
            width: clamp(64px, 8vw, 96px);
            height: clamp(64px, 8vw, 96px);
            background: linear-gradient(135deg, var(--success-color), #059669);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            font-size: clamp(1.5rem, 3vw, 2.5rem);
            box-shadow: 0 8px 32px rgba(16, 185, 129, 0.3);
            animation: bounce 2s ease-in-out infinite;
            position: relative;
        }

        .success-icon::before {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--success-color), #059669);
            z-index: -1;
            animation: pulse-ring 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        @keyframes pulse-ring {
            0% { transform: scale(0.8); opacity: 1; }
            100% { transform: scale(1.2); opacity: 0; }
        }

        .main-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            background: var(--brand-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .subtitle {
            font-size: clamp(1rem, 2.5vw, 1.375rem);
            color: var(--text-secondary);
            font-weight: 400;
            opacity: 0.8;
        }

        /* Course Section */
        .course-section {
            padding: 0 clamp(1.5rem, 4vw, 3rem);
            margin-bottom: 2rem;
        }

        .course-card {
            background: var(--surface);
            border-radius: 24px;
            padding: clamp(1.5rem, 4vw, 2.5rem);
            text-align: center;
            border: 1px solid var(--border-light);
            box-shadow: var(--shadow-md);
            position: relative;
            overflow: hidden;
        }

        .course-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--brand-gradient);
        }

        .course-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 600;
            color: var(--brand-purple);
            margin-bottom: 0.75rem;
        }

        .course-description {
            color: var(--text-secondary);
            font-size: clamp(0.95rem, 2vw, 1.1rem);
            line-height: 1.6;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Admission Showcase */
        .admission-showcase {
            margin: clamp(1.5rem, 4vw, 3rem) clamp(1.5rem, 4vw, 3rem) 0;
            background: var(--brand-gradient);
            border-radius: 24px;
            padding: clamp(2rem, 5vw, 3.5rem);
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .admission-showcase::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            transform: translateX(-100%);
            animation: shine 3s ease-in-out infinite;
        }

        @keyframes shine {
            0% { transform: translateX(-100%); }
            50% { transform: translateX(100%); }
            100% { transform: translateX(100%); }
        }

        .admission-label {
            font-size: clamp(0.95rem, 2vw, 1.125rem);
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 1rem;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
        }

        .admission-number {
            font-family: 'Inter', sans-serif;
            font-size: clamp(2rem, 6vw, 3.5rem);
            font-weight: 800;
            letter-spacing: 0.1em;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
        }

        .admission-note {
            font-size: clamp(0.9rem, 2vw, 1.05rem);
            opacity: 0.95;
            font-weight: 500;
            position: relative;
            z-index: 1;
        }

        /* Content Grid */
        .content-grid {
            padding: 0 clamp(1.5rem, 4vw, 3rem);
            display: grid;
            gap: clamp(1.5rem, 4vw, 2.5rem);
        }

        @media (min-width: 768px) {
            .content-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .info-card {
            background: var(--surface);
            border-radius: 20px;
            padding: clamp(1.5rem, 4vw, 2rem);
            border: 1px solid var(--border-light);
            box-shadow: var(--shadow-md);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--brand-gradient);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
            border-color: var(--brand-purple);
        }

        .info-card:hover::before {
            transform: scaleX(1);
        }

        .info-card-title {
            font-size: clamp(1.1rem, 2.5vw, 1.25rem);
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .info-list {
            list-style: none;
            space-y: 0.75rem;
        }

        .info-list li {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.5rem 0;
            color: var(--text-secondary);
            font-size: clamp(0.9rem, 2vw, 1rem);
            line-height: 1.6;
        }

        .info-list li::before {
            content: '✓';
            background: var(--success-color);
            color: white;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        /* Details Grid */
        .details-section {
            padding: clamp(1.5rem, 4vw, 3rem);
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.25rem;
        }

        .detail-card {
            background: var(--surface);
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid var(--border-light);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .detail-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--brand-gradient);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .detail-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            border-color: var(--brand-purple);
        }

        .detail-card:hover::before {
            transform: scaleX(1);
        }

        .detail-label {
            font-size: 0.875rem;
            color: var(--text-muted);
            font-weight: 500;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        /* Alert Cards */
        .alert-card {
            margin: clamp(1.5rem, 4vw, 2.5rem) clamp(1.5rem, 4vw, 3rem);
            background: linear-gradient(135deg, #FEF3C7, #FDE68A);
            border: 1px solid var(--warning-color);
            border-radius: 20px;
            padding: clamp(1.5rem, 4vw, 2rem);
            text-align: center;
        }

        .alert-title {
            color: #92400E;
            font-weight: 700;
            margin-bottom: 0.75rem;
            font-size: clamp(1rem, 2.5vw, 1.25rem);
        }

        .alert-text {
            color: #B45309;
            font-weight: 500;
            font-size: clamp(0.9rem, 2vw, 1rem);
        }

        /* Next Steps */
        .next-steps {
            margin: clamp(1.5rem, 4vw, 2.5rem) clamp(1.5rem, 4vw, 3rem);
            background: linear-gradient(135deg, #DBEAFE, #BFDBFE);
            border: 1px solid #3B82F6;
            border-radius: 20px;
            padding: clamp(2rem, 5vw, 2.5rem);
        }

        .next-steps-title {
            color: #1E40AF;
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: clamp(1.1rem, 2.5vw, 1.375rem);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .next-steps-text {
            color: #1D4ED8;
            line-height: 1.7;
            font-size: clamp(0.95rem, 2vw, 1.05rem);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            padding: 0 clamp(1.5rem, 4vw, 3rem);
            margin-bottom: clamp(2rem, 5vw, 3rem);
            flex-wrap: wrap;
        }

        .btn {
            padding: clamp(0.875rem, 2.5vw, 1.25rem) clamp(1.5rem, 4vw, 2.5rem);
            border-radius: 16px;
            text-decoration: none;
            font-weight: 600;
            font-size: clamp(0.95rem, 2vw, 1.05rem);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            min-width: clamp(200px, 30vw, 250px);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.3) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .btn:hover::before {
            transform: translateX(100%);
        }

        .whatsapp-btn {
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.3);
        }

        .whatsapp-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(37, 211, 102, 0.4);
        }

        .home-btn {
            background: var(--brand-gradient);
            color: white;
            box-shadow: 0 8px 25px rgba(139, 92, 246, 0.3);
        }

        .home-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(139, 92, 246, 0.4);
        }

        /* Support Section */
        .support-section {
            background: var(--surface-elevated);
            border-radius: 20px 20px 32px 32px;
            padding: clamp(2rem, 5vw, 2.5rem);
            text-align: center;
            border-top: 1px solid var(--border-light);
            margin-top: clamp(2rem, 5vw, 3rem);
        }

        .support-title {
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1rem;
            font-size: clamp(1.1rem, 2.5vw, 1.25rem);
        }

        .support-text {
            color: var(--text-secondary);
            font-size: clamp(0.9rem, 2vw, 1rem);
            line-height: 1.6;
        }

        /* Responsive Design */
        @media (max-width: 640px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 320px;
            }
            
            .details-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (min-width: 1024px) {
            .details-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        /* Animation entrance */
        .success-page {
            animation: slideInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Scroll animations */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
     <div class="container">
        <div class="success-page">
            <div class="header">
                <div class="success-icon">🎉</div>
                <h1 class="main-title">Registration Successful!</h1>
                <p class="subtitle">Welcome to your culinary journey</p>
            </div>
            
            <div class="course-section">
                <div class="course-card animate-on-scroll">
                    <h2 class="course-title">{{ $registration->course->title }}</h2>
                    <p class="course-description">{{ $registration->course->short_description ?? 'Transform your passion for cooking into professional skills with our comprehensive culinary training program' }}</p>
                </div>
            </div>
            
            <div class="admission-showcase animate-on-scroll">
                <div class="admission-label">🎓 Your Admission Number</div>
                <div class="admission-number">{{ $registration->admission_number }}</div>
                <p class="admission-note"><strong>Keep this number safe!</strong><br>
                You'll need it when coming for the training.</p>
            </div>
            
            <div class="content-grid animate-on-scroll">
                <div class="info-card">
                    <h3 class="info-card-title">📋 Registration Confirmed</h3>
                    <ul class="info-list">
                        <li>Your payment has been successfully processed</li>
                        <li>A confirmation email has been sent to your email address</li>
                        @if($registration->training_start_date)
                        <li>Training starts on <strong>{{ $registration->training_start_date->format('F j, Y') }}</strong></li>
                        @else
                        <li>We will contact you with your training start date</li>
                        @endif
                        <li>{{ $registration->course->has_certificate ? 'Certificate will be awarded upon completion' : 'Completion award will be given upon finishing' }}</li>
                        @if($registration->include_hostel)
                        <li>Hostel accommodation has been arranged for you</li>
                        @endif
                    </ul>
                </div>
                
                <div class="info-card">
                    <h3 class="info-card-title">📚 What's Included</h3>
                    <ul class="info-list">
                        <li>Professional chef uniforms and equipment</li>
                        <li>Access to state-of-the-art kitchen facilities</li>
                        <li>Weekly practical cooking sessions</li>
                        <li>Industry mentor guidance</li>
                        <li>Job placement assistance after graduation</li>
                    </ul>
                </div>
            </div>
            
            <div class="details-section animate-on-scroll">
                <div class="details-grid">
                    <div class="detail-card">
                        <div class="detail-label">Training Duration</div>
                        <div class="detail-value">{{ $registration->course->duration_weeks }} Weeks</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Payment Type</div>
                        <div class="detail-value">{{ $registration->payment_type_display }}</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Amount Paid</div>
                        <div class="detail-value">{{ $registration->formatted_amount_to_pay }}</div>
                    </div>
                    @if($registration->has_balance)
                    <div class="detail-card">
                        <div class="detail-label">Outstanding Balance</div>
                        <div class="detail-value">{{ $registration->formatted_balance_amount }}</div>
                    </div>
                    @else
                    <div class="detail-card">
                        <div class="detail-label">Status</div>
                        <div class="detail-value">Fully Paid</div>
                    </div>
                    @endif
                </div>
            </div>
            
            @if($registration->has_balance)
            <div class="alert-card animate-on-scroll">
                <h4 class="alert-title">💰 Outstanding Balance</h4>
                <p class="alert-text">You have a remaining balance of <strong>{{ $registration->formatted_balance_amount }}</strong> which needs to be paid before course completion.</p>
            </div>
            @endif
            
            <div class="next-steps animate-on-scroll">
                <h4 class="next-steps-title">📞 Next Steps</h4>
                <p class="next-steps-text">
                    We're excited to have you join us! Please click the button below to notify us about your successful registration. 
                    Our team will contact you with additional details about your course schedule and requirements.
                </p>
            </div>
            
            <div class="action-buttons animate-on-scroll">
                <a href="https://wa.me/{{ config('app.whatsapp_number') }}?text={{ urlencode("Hi! I just completed my registration for {$registration->course->title}. My admission number is {$registration->admission_number}. Looking forward to starting my culinary journey!") }}" 
                    class="btn whatsapp-btn" target="_blank">
                    💬 Notify Us on WhatsApp
                </a>
                
                <a href="{{ route('academy') }}" class="btn home-btn">
                    🏠 Back to Academy
                </a>
            </div>
            
            <div class="support-section animate-on-scroll">
                <p class="support-title">Need Help?</p>
                <p class="support-text">
                    Our support team is here to assist you.<br>
                    Email: {{ config('mail.merchant_email', 'royalithos@gmail.com') }} | Phone: {{ config('app.phone_number', '+234 000 000 0000') }}
                </p>
            </div>
        </div>
    </div>

    <script>
        // Scroll animation observer
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });

        // Add subtle parallax effect
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const parallax = document.querySelector('.success-page::after');
            if (parallax) {
                const speed = scrolled * 0.5;
                document.documentElement.style.setProperty('--scroll-offset', `${speed}px`);
            }
        });

        // Add loading state for buttons
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (this.classList.contains('whatsapp-btn') || this.classList.contains('home-btn')) {
                    // Add loading state
                    const originalText = this.innerHTML;
                    this.innerHTML = '<span style="animation: spin 1s linear infinite;">⏳</span> Loading...';
                    this.style.pointerEvents = 'none';
                    
                    // Reset after 2 seconds (simulate loading)
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.style.pointerEvents = 'auto';
                    }, 2000);
                }
            });
        });
    </script>

</body>

@endsection