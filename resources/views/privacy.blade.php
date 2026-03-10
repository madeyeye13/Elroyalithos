@extends('layouts.app')

@section('title', 'El Royalithos | Privacy Policy')

@section('content')
<style>
    .privacy-container {
        max-width: 100%;
        margin: 0 auto;
        background: white;
        padding: 20px;
    }

    .privacy-header {
        border-bottom: 3px solid #c52445;
        padding-bottom: 20px;
        margin-bottom: 30px;
    }

    .privacy-title {
        font-family: 'Inter', sans-serif;
        font-size: 24px;
        font-weight: 700;
        color: #c52445;
        margin-bottom: 10px;
    }

    .last-updated {
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        color: #6b7280;
        font-style: italic;
    }

    .privacy-intro {
        font-family: 'Inter', sans-serif;
        line-height: 1.7;
        color: #4b5563;
        margin-bottom: 30px;
    }

    .privacy-section {
        margin-bottom: 35px;
    }

    .section-title {
        font-family: 'Inter', sans-serif;
        font-size: 20px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid #f3f4f6;
    }

    .subsection {
        margin-bottom: 20px;
    }

    .subsection-title {
        font-family: 'Inter', sans-serif;
        font-size: 16px;
        color: #374151;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .privacy-text {
        font-family: 'Inter', sans-serif;
        line-height: 1.7;
        margin-bottom: 12px;
        color: #4b5563;
        text-align: justify;
    }

    .info-list {
        font-family: 'Inter', sans-serif;
        line-height: 1.7;
        color: #4b5563;
        margin: 15px 0 15px 25px;
    }

    .info-list li {
        margin-bottom: 8px;
    }

    .highlight-box {
        background-color: #fef2f2;
        border-left: 4px solid #c52445;
        padding: 15px;
        margin: 20px 0;
        border-radius: 4px;
    }

    .highlight-box .privacy-text {
        margin-bottom: 0;
        color: #991b1b;
    }

    .contact-box {
        background-color: #f9fafb;
        border: 2px solid #e5e7eb;
        padding: 20px;
        margin: 25px 0;
        border-radius: 8px;
    }

    .contact-box .privacy-text {
        margin-bottom: 8px;
    }

    .privacy-footer {
        margin-top: 40px;
        padding-top: 20px;
        border-top: 2px solid #f3f4f6;
        text-align: center;
        color: #6b7280;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
    }

    @media (min-width: 728px) {
        .privacy-container {
            max-width: 720px;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(197, 36, 69, 0.1);
        }

        .privacy-title {
            font-size: 32px;
        }

        .section-title {
            font-size: 24px;
        }

        .subsection-title {
            font-size: 18px;
        }

        .privacy-text {
            font-size: 16px;
        }
    }

    @media (min-width: 1024px) {
        .privacy-container {
            max-width: 900px;
            padding: 50px 60px;
        }

        .privacy-title {
            font-size: 36px;
        }

        .privacy-section {
            margin-bottom: 45px;
        }
    }
</style>

<div class="privacy-container">
    <header class="privacy-header">
        <h1 class="privacy-title">Privacy Policy</h1>
        <p class="last-updated">Last Updated: {{ date('F d, Y') }}</p>
    </header>

    <div class="privacy-content">
        <p class="privacy-intro">At El Royalithos Catering Institute, your privacy matters to us. We understand that you're trusting us with your personal information, and we take that responsibility seriously. This privacy policy explains what information we collect, why we collect it, and how we protect it. We've written this in plain language because we believe you deserve to understand exactly what happens with your data.</p>

        <div class="privacy-section">
            <h2 class="section-title">What Information We Collect</h2>
            
            <div class="subsection">
                <h3 class="subsection-title">Personal Information You Give Us</h3>
                <p class="privacy-text">When you register for our courses or get in touch with us, we'll ask for some basic information to help us serve you better. This typically includes:</p>
                <ul class="info-list">
                    <li>Your full name</li>
                    <li>Email address</li>
                    <li>Phone number</li>
                    <li>Home address</li>
                    <li>Date of birth</li>
                    <li>Emergency contact information</li>
                    <li>Payment details (processed securely through our payment partners)</li>
                    <li>Any dietary restrictions or allergies (important for a catering institute!)</li>
                </ul>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">Information We Collect Automatically</h3>
                <p class="privacy-text">When you visit our website, we automatically collect some technical information to help us improve your experience. This includes things like your IP address, browser type, the pages you visit, and how long you spend on them. We use this to understand how people use our site and make it better.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">Photos and Videos</h3>
                <p class="privacy-text">During classes and events, we sometimes take photos or videos for promotional purposes, social media, or our portfolio. We'll always let you know when we're filming, and you can opt out at any time. If you prefer not to be featured in our marketing materials, just let us know—we completely understand.</p>
            </div>
        </div>

        <div class="privacy-section">
            <h2 class="section-title">How We Use Your Information</h2>
            
            <p class="privacy-text">We're not in the business of selling your data. Here's what we actually do with the information you share:</p>
            
            <div class="subsection">
                <h3 class="subsection-title">To Provide Our Services</h3>
                <p class="privacy-text">We use your contact information to communicate with you about classes, schedules, cancellations, and any important updates. We need your payment information to process course fees, and we keep track of your attendance and progress throughout your training.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">To Improve Your Experience</h3>
                <p class="privacy-text">We look at how students interact with our courses and website to figure out what's working and what could be better. This helps us create better training programs and make our website easier to use.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">To Keep You Informed</h3>
                <p class="privacy-text">We'll send you important information about your courses, upcoming events, new programs we're offering, and special promotions. Don't worry—if you find our emails too frequent, you can always unsubscribe or adjust your preferences.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">For Safety and Legal Reasons</h3>
                <p class="privacy-text">Your emergency contact information is there in case something happens during class. We also need to keep certain records for legal and regulatory compliance, like attendance records and certification documentation.</p>
            </div>
        </div>

        <div class="privacy-section">
            <h2 class="section-title">How We Protect Your Information</h2>
            
            <p class="privacy-text">We take security seriously. Your personal information is stored on secure servers with encryption, and we limit access to only those staff members who need it to do their jobs. Our payment processing is handled by trusted, secure payment providers who meet industry standards.</p>
            
            <p class="privacy-text">That said, no system is 100% foolproof. While we do everything we can to protect your data, we can't guarantee absolute security. If we ever experience a data breach that affects your information, we'll let you know right away.</p>
        </div>

        <div class="privacy-section">
            <h2 class="section-title">Who We Share Your Information With</h2>
            
            <p class="privacy-text">We don't sell your personal information to anyone. Period. However, there are a few situations where we might need to share it:</p>
            
            <div class="subsection">
                <h3 class="subsection-title">Service Providers</h3>
                <p class="privacy-text">We work with trusted partners who help us run our business—like payment processors, email service providers, and our website hosting company. These partners only get the information they need to do their job, and they're required to keep it confidential.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">Legal Requirements</h3>
                <p class="privacy-text">If we're legally required to share information (like in response to a court order or government request), we will. We'll always try to notify you first unless we're legally prevented from doing so.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">With Your Permission</h3>
                <p class="privacy-text">Sometimes we might want to share your success story or testimonial. We'll always ask your permission first, and you're free to say no.</p>
            </div>
        </div>

        <div class="privacy-section">
            <h2 class="section-title">Your Rights and Choices</h2>
            
            <p class="privacy-text">Your information belongs to you. Here's what you can do with it:</p>
            
            <div class="subsection">
                <h3 class="subsection-title">Access Your Information</h3>
                <p class="privacy-text">You can ask us for a copy of the personal information we have about you. We'll provide it in a format that's easy to understand.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">Update or Correct Information</h3>
                <p class="privacy-text">If your contact details change or you spot an error in your records, just let us know and we'll update it.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">Delete Your Information</h3>
                <p class="privacy-text">You can request that we delete your personal information. Keep in mind that we might need to keep some records for legal or administrative purposes (like certification records or financial transactions), but we'll delete everything we don't legally need to keep.</p>
            </div>

            <div class="subsection">
                <h3 class="subsection-title">Opt Out of Marketing</h3>
                <p class="privacy-text">Not interested in promotional emails? No problem. Every marketing email we send has an unsubscribe link at the bottom. Click it, and we'll stop sending you promotional content (though we'll still send important information about your courses).</p>
            </div>
        </div>

        <div class="privacy-section">
            <h2 class="section-title">Cookies and Tracking</h2>
            
            <p class="privacy-text">Our website uses cookies—small files that are stored on your device to help the site remember you and work properly. We use them to keep you logged in, remember your preferences, and understand how people use our website.</p>
            
            <p class="privacy-text">You can set your browser to refuse cookies, but this might affect how well our website works for you. Some features might not function properly without cookies enabled.</p>
        </div>

        <div class="privacy-section">
            <h2 class="section-title">Children's Privacy</h2>
            
            <p class="privacy-text">While we welcome students of all ages, our website and online registration are not intended for children under 13. If you're under 18, please have a parent or guardian help you with registration. If we discover we've accidentally collected information from a child under 13, we'll delete it immediately.</p>
        </div>

        <div class="privacy-section">
            <h2 class="section-title">How Long We Keep Your Information</h2>
            
            <p class="privacy-text">We keep your information for as long as you're an active student and for a reasonable period afterward. Some information (like certification records and financial transactions) we're required by law to keep for several years. Once we no longer need your information, we'll securely delete or anonymize it.</p>
        </div>

        <div class="privacy-section">
            <h2 class="section-title">Changes to This Policy</h2>
            
            <p class="privacy-text">We might update this privacy policy from time to time to reflect changes in our practices or legal requirements. When we make significant changes, we'll let you know via email or by posting a notice on our website. The "Last Updated" date at the top will always tell you when the most recent changes were made.</p>
        </div>

        <div class="highlight-box">
            <p class="privacy-text"><strong>Your Trust Matters:</strong> We're committed to being transparent about how we handle your information. If anything in this policy is unclear, please don't hesitate to ask us about it.</p>
        </div>

        <div class="privacy-section">
            <h2 class="section-title">Questions or Concerns?</h2>
            
            <p class="privacy-text">If you have any questions about this privacy policy, want to exercise any of your rights, or have concerns about how we're handling your information, we're here to help.</p>
            
            <div class="contact-box">
                <p class="privacy-text"><strong>Contact Us:</strong></p>
                <p class="privacy-text">El Royalithos Catering Institute</p>
                <p class="privacy-text">Email: royalithos@gmail.com</p>
                <p class="privacy-text">Phone: 0802 334 3712</p>
                <p class="privacy-text">Address: 64, Ire-Akari Estate Road Oludegun bus stop Isolo, Lagos</p>
            </div>
            
            <p class="privacy-text">We'll do our best to respond to your questions or concerns within a reasonable timeframe, usually within 24hours.</p>
        </div>
    </div>

    
</div>
@endsection