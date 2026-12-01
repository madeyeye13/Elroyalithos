@extends('layouts.app')

@section('title', 'El Royalithos | Free Consultation')

@section('content')

<style>
  :root {
    --brand-purple: #a22a72;
    --brand-red:    #e31f21;
    --brand-grad:   linear-gradient(to right, #a22a72, #e31f21);
    --cream:  #F5F0E8;
    --text-dark: #1a1a1a;
    --text-mid:  #4b4b4b;
    --text-muted:#7a6e69;
    --font-1: 'Inter', sans-serif;
    --font-2: 'Poppins', sans-serif;
    --font-3: 'Playfair Display', serif;
  }

  /* ── HERO ── */
  .cs-hero {
    position: relative;
    min-height: 70vh;
    display: flex; align-items: center; justify-content: center;
    background: url('/image/86.jpg') center / cover no-repeat;
    overflow: hidden;
  }
  @media (min-width:1024px) { .cs-hero { min-height: 85vh; } }
  .cs-hero-overlay {
    position: absolute; inset: 0;
    background: rgba(0, 0, 0, 0.55);
  }
  .cs-hero-content {
    position: relative; z-index: 2;
    text-align: center; padding: 100px 24px 0;
    max-width: 760px; margin: 0 auto;
  }
  .cs-breadcrumb {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: var(--font-1); font-size: 12px; letter-spacing: .1em;
    color: rgba(255,255,255,.65); margin-bottom: 40px;
  }
  .cs-breadcrumb a { color: rgba(255,255,255,.65); text-decoration: none; }
  .cs-breadcrumb a:hover { color: #fff; }
  .cs-hero-eyebrow {
    display: inline-flex; align-items: center; gap: 14px; margin-bottom: 20px;
  }
  .cs-hero-eyebrow-line { width: 44px; height: 1px; background: var(--brand-grad); display: block; }
  .cs-hero-eyebrow-text {
    font-family: var(--font-1); font-size: 11px;
    letter-spacing: .28em; text-transform: uppercase; color: rgba(255,255,255,.8);
  }
  .cs-hero-title {
    font-family: var(--font-3); font-size: clamp(48px,8vw,96px);
    font-weight: 400; line-height: .95; color: #fff; margin-bottom: 20px;
  }
  .cs-hero-title em {
    font-style: italic;
    background: var(--brand-grad); -webkit-background-clip: text;
    -webkit-text-fill-color: transparent; background-clip: text;
  }
  .cs-hero-sub {
    font-family: var(--font-2); font-size: clamp(14px,2vw,18px);
    color: rgba(255,255,255,.82); line-height: 1.65; margin-bottom: 36px;
    max-width: 560px; margin-left: auto; margin-right: auto;
  }
  .cs-hero-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(255,255,255,.12); backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,.2);
    padding: 10px 22px;
    font-family: var(--font-1); font-size: 12px; font-weight: 600;
    letter-spacing: .12em; text-transform: uppercase; color: #fff;
  }
  .cs-hero-badge-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: #4ade80; animation: csPulse 2s ease-in-out infinite;
  }
  @keyframes csPulse { 0%,100%{opacity:1; transform:scale(1);} 50%{opacity:.5; transform:scale(1.3);} }

  /* ── TRUST BAR ── */
  .cs-trust { background: #fff; border-bottom: 1px solid rgba(162,42,114,.1); padding: 28px 48px; }
  .cs-trust-inner {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 1px; background: rgba(162,42,114,.1);
  }
  .cs-trust-item {
    background: #fff; padding: 20px 24px;
    display: flex; align-items: center; gap: 14px;
    transition: background .3s;
  }
  .cs-trust-item:hover { background: #fdf5f9; }
  .cs-trust-icon {
    width: 36px; height: 36px; flex-shrink: 0;
    background: var(--brand-grad); border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
  }
  .cs-trust-icon svg {
    width: 16px; height: 16px; stroke: #fff; fill: none;
    stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
  }
  .cs-trust-text { font-family: var(--font-1); font-size: 12px; font-weight: 600; color: var(--text-dark); }
  .cs-trust-sub { font-family: var(--font-2); font-size: 11px; color: var(--text-muted); margin-top: 2px; }

  /* ── MAIN SECTION ── */
  .cs-main { background: var(--cream); padding: 100px 48px; }
  .cs-main-inner {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: 1fr 1.2fr;
    gap: 1px; background: rgba(162,42,114,.12);
  }

  /* Left info panel */
  .cs-info-panel { background: var(--cream); padding: 64px 52px; }
  .cs-label {
    display: inline-flex; align-items: center; gap: 12px; margin-bottom: 20px;
  }
  .cs-label-line { width: 32px; height: 1px; background: var(--brand-purple); }
  .cs-label-text {
    font-family: var(--font-1); font-size: 11px;
    letter-spacing: .25em; text-transform: uppercase; color: var(--brand-purple);
  }
  .cs-info-title {
    font-family: var(--font-3); font-size: clamp(28px,3vw,44px);
    font-weight: 400; line-height: 1.1; color: var(--text-dark); margin-bottom: 20px;
  }
  .cs-info-title em { font-style: italic; color: var(--brand-purple); }
  .cs-info-body {
    font-family: var(--font-2); font-size: 14px; line-height: 1.85;
    color: var(--text-muted); margin-bottom: 40px;
  }

  /* What you get items */
  .cs-what-item {
    display: flex; align-items: flex-start; gap: 16px;
    padding: 18px 0; border-bottom: 1px solid rgba(162,42,114,.1);
  }
  .cs-what-item:first-of-type { border-top: 1px solid rgba(162,42,114,.1); }
  .cs-what-num {
    font-family: var(--font-3); font-size: 28px; font-weight: 300;
    color: rgba(162,42,114,.2); line-height: 1; flex-shrink: 0; width: 36px;
  }
  .cs-what-title {
    font-family: var(--font-3); font-size: 16px; font-weight: 600;
    color: var(--text-dark); margin-bottom: 4px;
  }
  .cs-what-body {
    font-family: var(--font-2); font-size: 13px; line-height: 1.65; color: var(--text-muted);
  }

  /* Hours info */
  .cs-hours {
    margin-top: 36px; padding: 22px 24px;
    background: #fff; border: 1px solid rgba(162,42,114,.15);
    display: flex; gap: 16px; align-items: flex-start;
  }
  .cs-hours-icon {
    width: 36px; height: 36px; flex-shrink: 0; border: 1px solid rgba(162,42,114,.25);
    display: flex; align-items: center; justify-content: center;
  }
  .cs-hours-icon svg {
    width: 16px; height: 16px; stroke: var(--brand-purple); fill: none;
    stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
  }
  .cs-hours-label {
    font-family: var(--font-1); font-size: 10px; letter-spacing: .2em;
    text-transform: uppercase; color: var(--brand-purple); margin-bottom: 5px;
  }
  .cs-hours-val {
    font-family: var(--font-2); font-size: 13px; line-height: 1.65; color: var(--text-mid);
  }

  /* Right form panel */
  .cs-form-panel { background: #fff; padding: 64px 52px; }
  .cs-form-title {
    font-family: var(--font-3); font-size: 28px; font-weight: 600;
    color: var(--brand-purple); margin-bottom: 32px;
  }

  /* Success message */
  .cs-success {
    display: none; padding: 20px 24px;
    background: rgba(162,42,114,.06); border-left: 3px solid var(--brand-purple);
    margin-bottom: 24px;
  }
  .cs-success.active { display: block; }
  .cs-success-title {
    font-family: var(--font-3); font-size: 18px; font-weight: 600;
    color: var(--brand-purple); margin-bottom: 6px;
  }
  .cs-success-body { font-family: var(--font-2); font-size: 13px; color: var(--text-muted); line-height: 1.6; }

  /* Error box */
  .cs-errors {
    display: none; padding: 16px 18px;
    background: rgba(227,31,33,.05); border-left: 3px solid var(--brand-red);
    margin-bottom: 20px;
  }
  .cs-errors.active { display: block; }
  .cs-errors ul { margin: 8px 0 0 16px; }
  .cs-errors li {
    font-family: var(--font-2); font-size: 13px;
    color: #b91c1c; line-height: 1.6;
  }

  /* Field */
  .cs-field { margin-bottom: 20px; }
  .cs-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px; }
  .cs-field-label {
    display: block; font-family: var(--font-1); font-size: 11px; font-weight: 700;
    letter-spacing: .12em; text-transform: uppercase; color: var(--text-dark); margin-bottom: 8px;
  }
  .cs-field-label.required::after { content: ' *'; color: var(--brand-red); }
  .cs-input, .cs-select, .cs-textarea {
    width: 100%; padding: 12px 16px;
    border: 1px solid rgba(162,42,114,.2); background: var(--cream);
    font-family: var(--font-2); font-size: 14px; color: var(--text-dark);
    outline: none; transition: border-color .3s, background .3s;
    appearance: none;
  }
  .cs-input:focus, .cs-select:focus, .cs-textarea:focus {
    border-color: var(--brand-purple); background: #fff;
  }
  .cs-input::placeholder, .cs-textarea::placeholder { color: rgba(122,110,105,.5); }
  .cs-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23a22a72' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right .75rem center; background-repeat: no-repeat; background-size: 1.4em;
    padding-right: 2.5rem; background-color: var(--cream);
  }
  .cs-select:focus { background-color: #fff; }
  .cs-textarea { resize: vertical; min-height: 110px; }

  /* Calendar input styling */
  .cs-input[type="date"] {
    cursor: pointer;
  }
  .cs-input[type="date"]::-webkit-calendar-picker-indicator {
    opacity: .6; cursor: pointer;
    filter: invert(20%) sepia(80%) saturate(500%) hue-rotate(280deg);
  }

  /* Time slots grid */
  .cs-time-grid {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;
    margin-top: 4px;
  }
  .cs-time-slot {
    padding: 10px 8px; text-align: center; cursor: pointer;
    border: 1px solid rgba(162,42,114,.2); background: var(--cream);
    font-family: var(--font-2); font-size: 12px; color: var(--text-mid);
    transition: all .25s; user-select: none;
  }
  .cs-time-slot:hover { border-color: var(--brand-purple); background: #fdf5f9; color: var(--brand-purple); }
  .cs-time-slot.selected {
    background: var(--brand-grad); color: #fff;
    border-color: transparent; font-weight: 600;
  }
  .cs-time-slot.disabled {
    opacity: .35; cursor: not-allowed; pointer-events: none;
  }
  #consultation_time_hidden { display: none; }

  /* Interest pills */
  .cs-interest-grid {
    display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 4px;
  }
  .cs-interest-pill {
    padding: 11px 14px; cursor: pointer;
    border: 1px solid rgba(162,42,114,.2); background: var(--cream);
    font-family: var(--font-2); font-size: 13px; color: var(--text-mid);
    transition: all .25s; display: flex; align-items: center; gap: 8px;
    user-select: none;
  }
  .cs-interest-pill:hover { border-color: var(--brand-purple); background: #fdf5f9; }
  .cs-interest-pill.selected {
    background: var(--brand-grad); color: #fff; border-color: transparent;
  }
  .cs-interest-pill-dot {
    width: 8px; height: 8px; border-radius: 50%;
    border: 1.5px solid currentColor; flex-shrink: 0; transition: background .2s;
  }
  .cs-interest-pill.selected .cs-interest-pill-dot { background: currentColor; }
  #interest_hidden { display: none; }

  /* Submit */
  .cs-submit {
    width: 100%; background: var(--brand-grad); color: #fff;
    font-family: var(--font-2); font-size: 13px; font-weight: 600;
    letter-spacing: .18em; text-transform: uppercase;
    padding: 18px 24px; border: none; cursor: pointer;
    transition: opacity .3s; margin-top: 8px;
  }
  .cs-submit:hover { opacity: .88; }
  .cs-submit:disabled { opacity: .55; cursor: not-allowed; }
  .cs-submit-note {
    text-align: center; margin-top: 12px;
    font-family: var(--font-2); font-size: 12px; color: var(--text-muted);
    display: flex; align-items: center; justify-content: center; gap: 6px;
  }
  .cs-submit-note svg { width: 14px; height: 14px; stroke: var(--text-muted); fill: none; stroke-width: 2; }

  /* Reveal */
  .cs-reveal {
    opacity: 0; transform: translateY(28px);
    transition: opacity .75s ease, transform .75s ease;
  }
  .cs-reveal.cs-visible { opacity: 1; transform: translateY(0); }
  .cs-d1 { transition-delay: .1s; }
  .cs-d2 { transition-delay: .2s; }

  @media (max-width: 1023px) {
    .cs-main { padding: 64px 24px; }
    .cs-main-inner { grid-template-columns: 1fr; }
    .cs-info-panel, .cs-form-panel { padding: 40px 28px; }
    .cs-trust { padding: 20px 24px; }
    .cs-trust-inner { grid-template-columns: repeat(2,1fr); }
    .cs-field-row { grid-template-columns: 1fr; gap: 0; }
    .cs-time-grid { grid-template-columns: repeat(4,1fr); }
    .cs-interest-grid { grid-template-columns: 1fr; }
  }
  @media (max-width: 639px) {
    .cs-trust-inner { grid-template-columns: 1fr; }
    .cs-time-grid { grid-template-columns: repeat(3,1fr); }
  }
</style>


{{-- ══ HERO ══ --}}
<section class="cs-hero">
    <div class="cs-hero-overlay"></div>
    <div class="cs-hero-content">
        <nav class="cs-breadcrumb" aria-label="Breadcrumb">
            <a href="/">Home</a>
            <span style="color:rgba(255,255,255,.3);">›</span>
            <span style="color:#fff;">Free Consultation</span>
        </nav>
        <div class="cs-hero-eyebrow">
            <span class="cs-hero-eyebrow-line"></span>
            <span class="cs-hero-eyebrow-text">It's completely free</span>
            <span class="cs-hero-eyebrow-line"></span>
        </div>
        <h1 class="cs-hero-title">
            Book Your<br><em>Free Consultation</em>
        </h1>
        <p class="cs-hero-sub">
            Speak with one of our expert advisors. We'll help you choose the right course, understand your options, and plan your culinary journey — no pressure, no commitment.
        </p>
        <div class="cs-hero-badge">
            <div class="cs-hero-badge-dot"></div>
            Currently accepting bookings
        </div>
    </div>
</section>


{{-- ══ TRUST BAR ══ --}}
<div class="cs-trust">
    <div class="cs-trust-inner">
        <div class="cs-trust-item">
            <div class="cs-trust-icon">
                <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div class="cs-trust-text">Completely Free</div>
                <div class="cs-trust-sub">No fees, no obligation</div>
            </div>
        </div>
        <div class="cs-trust-item">
            <div class="cs-trust-icon">
                <svg viewBox="0 0 24 24"><path d="M12 14v2a6 6 0 00-6 6H4a8 8 0 018-8z"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div>
                <div class="cs-trust-text">Expert Advisors</div>
                <div class="cs-trust-sub">Direct with our chefs</div>
            </div>
        </div>
        <div class="cs-trust-item">
            <div class="cs-trust-icon">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/></svg>
            </div>
            <div>
                <div class="cs-trust-text">10am – 3pm</div>
                <div class="cs-trust-sub">Mon – Sat consultation slots</div>
            </div>
        </div>
        <div class="cs-trust-item">
            <div class="cs-trust-icon">
                <svg viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            </div>
            <div>
                <div class="cs-trust-text">Confirmation Email</div>
                <div class="cs-trust-sub">Sent instantly on booking</div>
            </div>
        </div>
    </div>
</div>


{{-- ══ MAIN ══ --}}
<section class="cs-main">

    {{-- Flash success (server-side redirect) --}}
    @if(session('success'))
    <div style="max-width:1200px;margin:0 auto 32px;" >
        <div style="padding:20px 24px;background:rgba(162,42,114,.07);border-left:3px solid #a22a72;">
            <div style="font-family:'Playfair Display',serif;font-size:18px;font-weight:600;color:#a22a72;margin-bottom:4px;">Booking Confirmed!</div>
            <div style="font-family:'Poppins',sans-serif;font-size:14px;color:#7a6e69;">{{ session('success') }}</div>
        </div>
    </div>
    @endif

    <div class="cs-main-inner">

        {{-- ── INFO PANEL ── --}}
        <div class="cs-info-panel cs-reveal">
            <div class="cs-label">
                <div class="cs-label-line"></div>
                <span class="cs-label-text">What to Expect</span>
            </div>
            <h2 class="cs-info-title">
                Your Journey<br><em>Starts Here</em>
            </h2>
            <p class="cs-info-body">
                Our free consultation is a no-pressure conversation with one of our culinary advisors. We'll listen to your goals, answer your questions honestly, and recommend the best path for you — whether you're a complete beginner or looking to specialise.
            </p>

            <div class="cs-what-item">
                <div class="cs-what-num">01</div>
                <div>
                    <div class="cs-what-title">Personalised Course Advice</div>
                    <div class="cs-what-body">We'll match you to the right program based on your goals, schedule, and experience level.</div>
                </div>
            </div>
            <div class="cs-what-item">
                <div class="cs-what-num">02</div>
                <div>
                    <div class="cs-what-title">Transparent Fee Breakdown</div>
                    <div class="cs-what-body">Full clarity on course fees, what's included, and flexible payment options — no surprises.</div>
                </div>
            </div>
            <div class="cs-what-item">
                <div class="cs-what-num">03</div>
                <div>
                    <div class="cs-what-title">Tour the Institute (In-Person)</div>
                    <div class="cs-what-body">Visit our Lagos campus, meet the instructors, and see our professional kitchens firsthand.</div>
                </div>
            </div>
            <div class="cs-what-item">
                <div class="cs-what-num">04</div>
                <div>
                    <div class="cs-what-title">No Commitment Required</div>
                    <div class="cs-what-body">This is purely a conversation. Enrol only when you're completely ready and confident.</div>
                </div>
            </div>

            <div class="cs-hours">
                <div class="cs-hours-icon">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/></svg>
                </div>
                <div>
                    <div class="cs-hours-label">Consultation Hours</div>
                    <div class="cs-hours-val">
                        Mon – Sat &nbsp;·&nbsp; <strong style="color:var(--brand-purple);">10:00 AM – 3:00 PM</strong><br>
                        <span style="font-size:12px;">Slots available every 30 minutes within this window</span>
                    </div>
                </div>
            </div>
        </div>


        {{-- ── FORM PANEL ── --}}
        <div class="cs-form-panel cs-reveal cs-d1">
            <div class="cs-form-title">Book Your Slot</div>

            {{-- AJAX success --}}
            <div class="cs-success" id="cs-success-box">
                <div class="cs-success-title">🎉 You're booked in!</div>
                <div class="cs-success-body" id="cs-success-msg"></div>
            </div>

            {{-- AJAX errors --}}
            <div class="cs-errors" id="cs-error-box">
                <strong style="font-family:var(--font-1);font-size:12px;color:var(--brand-red);letter-spacing:.1em;text-transform:uppercase;">Please fix the following:</strong>
                <ul id="cs-error-list"></ul>
            </div>

            <form id="cs-form" action="{{ route('consultation.store') }}" method="POST">
                @csrf

                {{-- Name + Phone --}}
                <div class="cs-field-row">
                    <div class="cs-field">
                        <label for="full_name" class="cs-field-label required">Full Name</label>
                        <input type="text" id="full_name" name="full_name"
                               class="cs-input" placeholder="e.g. Adaeze Obi"
                               value="{{ old('full_name') }}" required>
                        @error('full_name')<p style="font-size:12px;color:var(--brand-red);margin-top:4px;">{{ $message }}</p>@enderror
                    </div>
                    <div class="cs-field">
                        <label for="phone" class="cs-field-label required">Phone Number</label>
                        <input type="tel" id="phone" name="phone"
                               class="cs-input" placeholder="e.g. 0802 334 3712"
                               value="{{ old('phone') }}" required>
                        @error('phone')<p style="font-size:12px;color:var(--brand-red);margin-top:4px;">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Email --}}
                <div class="cs-field">
                    <label for="email" class="cs-field-label required">Email Address</label>
                    <input type="email" id="email" name="email"
                           class="cs-input" placeholder="your@email.com"
                           value="{{ old('email') }}" required>
                    @error('email')<p style="font-size:12px;color:var(--brand-red);margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                {{-- Date --}}
                <div class="cs-field">
                    <label for="consultation_date" class="cs-field-label required">Preferred Date</label>
                    <input type="date" id="consultation_date" name="consultation_date"
                           class="cs-input"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           value="{{ old('consultation_date') }}" required>
                    @error('consultation_date')<p style="font-size:12px;color:var(--brand-red);margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                {{-- Time slots --}}
                <div class="cs-field">
                    <label class="cs-field-label required">Preferred Time</label>
                    <input type="hidden" name="consultation_time" id="consultation_time_hidden" required>
                    <div class="cs-time-grid" id="cs-time-grid">
                        @foreach($slots as $value => $label)
                        <div class="cs-time-slot" data-value="{{ $value }}" onclick="selectTime(this)">
                            {{ $label }}
                        </div>
                        @endforeach
                    </div>
                    @error('consultation_time')<p style="font-size:12px;color:var(--brand-red);margin-top:6px;">{{ $message }}</p>@enderror
                </div>

                {{-- Area of Interest --}}
                <div class="cs-field">
                    <label class="cs-field-label required">Area of Interest</label>
                    <input type="hidden" name="interest" id="interest_hidden" required>
                    <div class="cs-interest-grid" id="cs-interest-grid">
                        @foreach($interests as $value => $label)
                        <div class="cs-interest-pill" data-value="{{ $value }}" onclick="selectInterest(this)">
                            <span class="cs-interest-pill-dot"></span>
                            {{ $label }}
                        </div>
                        @endforeach
                    </div>
                    @error('interest')<p style="font-size:12px;color:var(--brand-red);margin-top:6px;">{{ $message }}</p>@enderror
                </div>

                {{-- Message --}}
                <div class="cs-field">
                    <label for="message" class="cs-field-label">Additional Message <span style="font-weight:400;text-transform:none;letter-spacing:0;">(Optional)</span></label>
                    <textarea id="message" name="message" class="cs-textarea"
                              placeholder="Tell us a bit about your culinary goals or any questions you have…">{{ old('message') }}</textarea>
                </div>

                {{-- How did you find us --}}
                <div class="cs-field">
                    <label for="referral_source" class="cs-field-label">How Did You Find Us? <span style="font-weight:400;text-transform:none;letter-spacing:0;">(Optional)</span></label>
                    <select id="referral_source" name="referral_source" class="cs-select">
                        <option value="">Select an option</option>
                        <option value="instagram" {{ old('referral_source') === 'instagram' ? 'selected' : '' }}>Instagram</option>
                        <option value="facebook"  {{ old('referral_source') === 'facebook'  ? 'selected' : '' }}>Facebook</option>
                        <option value="tiktok"    {{ old('referral_source') === 'tiktok'    ? 'selected' : '' }}>TikTok</option>
                        <option value="google"    {{ old('referral_source') === 'google'    ? 'selected' : '' }}>Google</option>
                        <option value="friend"    {{ old('referral_source') === 'friend'    ? 'selected' : '' }}>A Friend</option>
                        <option value="website"   {{ old('referral_source') === 'website'   ? 'selected' : '' }}>Your Website</option>
                        <option value="other"     {{ old('referral_source') === 'other'     ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <button type="submit" id="cs-submit" class="cs-submit">
                    <span id="cs-submit-text">Book Free Consultation</span>
                    <span id="cs-submit-loading" style="display:none;">Booking…</span>
                </button>

                <div class="cs-submit-note">
                    <svg viewBox="0 0 24 24"><path d="M12 22s8-7.5 8-13a8 8 0 10-16 0c0 5.5 8 13 8 13z"/><circle cx="12" cy="9" r="3"/></svg>
                    64, Ire-Akari Estate Road, Isolo, Lagos &nbsp;·&nbsp; Mon–Sat 10am–3pm
                </div>
            </form>
        </div>

    </div>{{-- /.cs-main-inner --}}
</section>


<script>
(function () {

  /* ── Reveal on scroll ── */
  var els = document.querySelectorAll('.cs-reveal');
  if ('IntersectionObserver' in window) {
    var ro = new IntersectionObserver(function(entries){
      entries.forEach(function(e){ if(e.isIntersecting) e.target.classList.add('cs-visible'); });
    }, { threshold: 0.1 });
    els.forEach(function(el){ ro.observe(el); });
  } else {
    els.forEach(function(el){ el.classList.add('cs-visible'); });
  }

  /* ── Time slot selection ── */
  window.selectTime = function(el) {
    document.querySelectorAll('.cs-time-slot').forEach(function(s){ s.classList.remove('selected'); });
    el.classList.add('selected');
    document.getElementById('consultation_time_hidden').value = el.dataset.value;
  };

  /* ── Interest pill selection ── */
  window.selectInterest = function(el) {
    document.querySelectorAll('.cs-interest-pill').forEach(function(p){ p.classList.remove('selected'); });
    el.classList.add('selected');
    document.getElementById('interest_hidden').value = el.dataset.value;
  };

  /* ── Date: disable past dates via min attr (already set), also disable Sundays ── */
  var dateInput = document.getElementById('consultation_date');
  if (dateInput) {
    dateInput.addEventListener('change', function() {
      var d = new Date(this.value);
      // 0 = Sunday
      if (d.getUTCDay() === 0) {
        this.setCustomValidity('We are closed on Sundays. Please choose Mon – Sat.');
        this.reportValidity();
        this.value = '';
      } else {
        this.setCustomValidity('');
      }
    });
  }

  /* ── AJAX form submit ── */
  var form = document.getElementById('cs-form');
  if (!form) return;

  form.addEventListener('submit', function(e) {
    e.preventDefault();

    // Client-side validation for hidden fields
    var time     = document.getElementById('consultation_time_hidden').value;
    var interest = document.getElementById('interest_hidden').value;
    var errors   = [];

    if (!time)     errors.push('Please select a consultation time.');
    if (!interest) errors.push('Please select an area of interest.');

    if (errors.length) {
      showErrors(errors);
      return;
    }

    setLoading(true);

    var data = new FormData(form);

    fetch(form.action, {
      method: 'POST',
      body: data,
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(function(r){ return r.json(); })
    .then(function(res) {
      if (res.success) {
        showSuccess(res.message);
        form.reset();
        document.querySelectorAll('.cs-time-slot').forEach(function(s){ s.classList.remove('selected'); });
        document.querySelectorAll('.cs-interest-pill').forEach(function(p){ p.classList.remove('selected'); });
        document.getElementById('consultation_time_hidden').value = '';
        document.getElementById('interest_hidden').value = '';
      } else {
        var errs = [];
        if (res.errors) {
          Object.values(res.errors).forEach(function(arr){ arr.forEach(function(msg){ errs.push(msg); }); });
        } else if (res.message) {
          errs.push(res.message);
        }
        showErrors(errs);
      }
    })
    .catch(function() {
      showErrors(['Something went wrong. Please try again or call us directly.']);
    })
    .finally(function() { setLoading(false); });
  });

  function setLoading(loading) {
    var btn  = document.getElementById('cs-submit');
    var txt  = document.getElementById('cs-submit-text');
    var spin = document.getElementById('cs-submit-loading');
    btn.disabled = loading;
    txt.style.display  = loading ? 'none'  : 'inline';
    spin.style.display = loading ? 'inline': 'none';
  }

  function showSuccess(msg) {
    document.getElementById('cs-error-box').classList.remove('active');
    document.getElementById('cs-success-msg').textContent = msg;
    var box = document.getElementById('cs-success-box');
    box.classList.add('active');
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  function showErrors(errors) {
    document.getElementById('cs-success-box').classList.remove('active');
    var list = document.getElementById('cs-error-list');
    list.innerHTML = errors.map(function(e){ return '<li>' + e + '</li>'; }).join('');
    var box = document.getElementById('cs-error-box');
    box.classList.add('active');
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

})();
</script>

@endsection