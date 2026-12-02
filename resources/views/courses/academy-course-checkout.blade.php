@extends('layouts.app')

@section('title', 'El Royalithos | Course Checkout')

@section('content')

<style>
  :root {
    --brand-purple: #a22a72;
    --brand-red:    #e31f21;
    --brand-grad:   linear-gradient(to right, #a22a72, #e31f21);
    --brand-grad-r: linear-gradient(to right, #e31f21, #a22a72);
    --cream:  #F5F0E8;
    --text-dark: #1a1a1a;
    --text-mid:  #4b4b4b;
    --text-muted:#7a6e69;
    --font-1: 'Inter', sans-serif;
    --font-2: 'Poppins', sans-serif;
    --font-3: 'Playfair Display', serif;
  }

  /* keep brand utility classes used in JS-rendered HTML */
  .brand-purple { color: var(--brand-purple); }
  .bg-brand-purple { background-color: var(--brand-purple); }
  .border-brand-purple { border-color: var(--brand-purple); }
  .brand-red { color: var(--brand-red); }
  .bg-brand-red { background-color: var(--brand-red); }
  .hover\:text-brand-purple:hover { color: var(--brand-purple); }
  .hover\:bg-brand-purple:hover { background-color: var(--brand-purple); }
  .bg-gradient-brand { background: var(--brand-grad); }
  .hover\:bg-gradient-brand-reverse:hover { background: var(--brand-grad-r); }
  .text-gradient-brand {
    background: var(--brand-grad);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
  }
  .font-inter    { font-family: var(--font-1); }
  .font-playfair { font-family: var(--font-3); }
  .font-poppins  { font-family: var(--font-2); }

  /* fade-in used by existing JS observer */
  .fade-in {
    opacity: 0; transform: translateY(30px);
    animation: coFadeIn 0.8s ease forwards;
  }
  @keyframes coFadeIn { to { opacity:1; transform:translateY(0); } }
  .stagger-1 { animation-delay: .1s; }
  .stagger-2 { animation-delay: .2s; }

  /* ── PAGE ── */
  .co-page {
    background: var(--cream);
    min-height: 100vh;
    padding: 64px 48px 80px;
  }
  .co-inner { max-width: 1200px; margin: 0 auto; }

  /* ── HEADER ── */
  .co-header { text-align: center; margin-bottom: 48px; }
  .co-header-eyebrow {
    display: inline-flex; align-items: center; gap: 14px; margin-bottom: 18px;
  }
  .co-header-eyebrow-line {
    width: 36px; height: 1px;
    background: linear-gradient(to right,#a22a72,#e31f21);
  }
  .co-header-eyebrow-text {
    font-family: var(--font-1); font-size: 11px;
    letter-spacing: .25em; text-transform: uppercase; color: var(--brand-purple);
  }
  .co-page-title {
    font-family: var(--font-3); font-size: clamp(40px,6vw,80px);
    font-weight: 400; line-height: .95;
    background: var(--brand-grad); -webkit-background-clip: text;
    -webkit-text-fill-color: transparent; background-clip: text;
    margin-bottom: 12px;
  }
  .co-page-sub {
    font-family: var(--font-2); font-size: 15px;
    color: var(--text-muted); line-height: 1.6;
  }

  /* ── CURRENCY BAR ── */
  .co-currency-bar { display: flex; justify-content: center; margin-bottom: 40px; }
  .co-currency-box {
    background: #fff; border: 1px solid rgba(162,42,114,.15);
    padding: 16px 24px; display: flex; align-items: center; gap: 16px;
  }
  .co-currency-box label {
    font-family: var(--font-1); font-size: 12px; letter-spacing: .1em;
    text-transform: uppercase; color: var(--text-muted); white-space: nowrap;
    font-weight: 600;
  }
  .co-currency-box select {
    border: 1px solid rgba(162,42,114,.2); padding: 8px 14px;
    background: #fff; font-family: var(--font-2); font-size: 13px;
    color: var(--text-dark); outline: none; cursor: pointer;
    transition: border-color .3s; min-width: 220px;
  }
  .co-currency-box select:focus { border-color: var(--brand-purple); }

  /* ── MAIN GRID ── */
  .co-grid {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 1px; background: rgba(162,42,114,.12);
  }

  /* ── PANELS (shared) ── */
  .co-panel { background: var(--cream); padding: 52px 48px; }
  .co-panel-title {
    font-family: var(--font-3); font-size: 28px; font-weight: 600;
    margin-bottom: 28px;
  }
  .co-panel-title.purple { color: var(--brand-purple); }
  .co-panel-title.red    { color: var(--brand-red); }

  /* ── COURSE SUMMARY (left panel) ── */
  .co-course-img {
    width: 100%; height: 200px; object-fit: cover; display: block;
    margin-bottom: 24px;
  }
  .co-course-name {
    font-family: var(--font-3); font-size: 22px; font-weight: 600;
    color: var(--brand-purple); margin-bottom: 10px;
  }
  .co-course-desc {
    font-family: var(--font-2); font-size: 13px; line-height: 1.7;
    color: var(--text-muted); margin-bottom: 24px;
  }
  .co-detail-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 12px 0; border-bottom: 1px solid rgba(162,42,114,.1);
    font-family: var(--font-2); font-size: 13px;
  }
  .co-detail-row:first-child { border-top: 1px solid rgba(162,42,114,.1); }
  .co-detail-label { color: var(--text-muted); }
  .co-detail-val { font-weight: 600; }
  .co-detail-val.purple { color: var(--brand-purple); }
  .co-detail-val.red    { color: var(--brand-red); }

  /* Package selection */
  .co-pkg-heading {
    font-family: var(--font-3); font-size: 18px; font-weight: 600;
    color: var(--text-dark); margin: 28px 0 14px;
  }
  .co-pkg-option {
    display: flex; align-items: flex-start; gap: 14px;
    padding: 18px 18px; margin-bottom: 8px;
    border: 1px solid rgba(162,42,114,.2);
    background: #fff; cursor: pointer; transition: all .3s;
  }
  .co-pkg-option:hover { border-color: var(--brand-purple); background: #fdf5f9; }
  .co-pkg-option input[type="radio"] {
    margin-top: 2px; accent-color: var(--brand-purple); flex-shrink: 0;
  }
  .co-pkg-label { font-family: var(--font-2); font-size: 13px; color: var(--text-dark); }
  .co-pkg-price { font-family: var(--font-2); font-size: 13px; font-weight: 600; text-align: right; }

  /* Hostel */
  .co-hostel-option {
    display: flex; align-items: flex-start; gap: 14px;
    padding: 16px 18px; margin-top: 8px;
    border: 1px solid rgba(162,42,114,.15);
    background: rgba(162,42,114,.03); cursor: pointer; transition: all .3s;
  }
  .co-hostel-option input[type="checkbox"] { margin-top: 2px; accent-color: var(--brand-purple); flex-shrink: 0; }
  .co-hostel-label { font-family: var(--font-2); font-size: 13px; color: var(--text-dark); }
  .co-hostel-fee { font-family: var(--font-2); font-size: 12px; color: var(--text-muted); margin-top: 3px; }

  /* Total bar */
  .co-total-bar {
    margin-top: 24px; padding-top: 20px;
    border-top: 1px solid rgba(162,42,114,.15);
  }
  .co-total-row {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 8px;
  }
  .co-total-label { font-family: var(--font-2); font-size: 15px; font-weight: 600; color: var(--text-dark); }
  .co-total-val {
    font-family: var(--font-3); font-size: 28px; font-weight: 400;
    background: var(--brand-grad); -webkit-background-clip: text;
    -webkit-text-fill-color: transparent; background-clip: text;
  }
  .co-upfront-row { font-family: var(--font-2); font-size: 12px; color: var(--text-muted); }
  .co-upfront-row .co-upfront-amt { font-weight: 600; color: var(--brand-purple); }

  .co-currency-info {
    margin-top: 16px; padding: 12px 16px;
    background: rgba(162,42,114,.05); border: 1px solid rgba(162,42,114,.12);
    font-family: var(--font-2); font-size: 12px; color: var(--text-muted);
    line-height: 1.6;
  }
  .co-currency-info strong { color: var(--brand-purple); }

  /* ── REGISTRATION FORM (right panel) ── */
  .co-form-section { margin-bottom: 28px; }
  .co-loader {
    display: none; margin-bottom: 20px; padding: 14px 18px;
    background: rgba(162,42,114,.05); border: 1px solid rgba(162,42,114,.15);
    font-family: var(--font-2); font-size: 13px; color: var(--brand-purple);
    align-items: center; gap: 10px;
  }
  .co-loader.active { display: flex; }

  /* Error / Success */
  .co-error-box, .co-success-box {
    display: none; padding: 16px 18px; margin-bottom: 20px;
    font-family: var(--font-2); font-size: 13px; line-height: 1.6;
  }
  .co-error-box { background: #fef2f2; border-left: 3px solid var(--brand-red); color: #b91c1c; }
  .co-success-box { background: rgba(162,42,114,.05); border-left: 3px solid var(--brand-purple); color: var(--brand-purple); }
  .co-error-box.active, .co-success-box.active { display: block; }

  /* Field */
  .co-field { margin-bottom: 20px; }
  .co-label {
    display: block; font-family: var(--font-1); font-size: 12px;
    font-weight: 600; letter-spacing: .08em; text-transform: uppercase;
    color: var(--text-dark); margin-bottom: 8px;
  }
  .co-label.required::after { content: ' *'; color: var(--brand-red); }
  .co-input, .co-select {
    width: 100%; padding: 12px 16px;
    border: 1px solid rgba(162,42,114,.2);
    background: #fff; font-family: var(--font-2); font-size: 14px;
    color: var(--text-dark); outline: none;
    transition: border-color .3s;
  }
  .co-input:focus, .co-select:focus { border-color: var(--brand-purple); }
  .co-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23a22a72' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
    background-position: right .75rem center; background-repeat: no-repeat; background-size: 1.4em;
    padding-right: 2.5rem;
  }
  .co-field-group {
    display: grid; grid-template-columns: repeat(3,1fr); gap: 14px;
  }

  /* Payment option */
  .co-pay-section { border-top: 1px solid rgba(162,42,114,.12); padding-top: 24px; margin-top: 8px; }
  .co-pay-heading {
    font-family: var(--font-3); font-size: 18px; font-weight: 600;
    color: var(--text-dark); margin-bottom: 14px;
  }
  .co-pay-option {
    display: flex; align-items: flex-start; gap: 14px;
    padding: 16px 18px; margin-bottom: 8px;
    border: 1px solid rgba(162,42,114,.2);
    background: #fff; cursor: pointer; transition: all .3s;
  }
  .co-pay-option:hover { border-color: var(--brand-purple); background: #fdf5f9; }
  .co-pay-option input[type="radio"] { margin-top: 2px; accent-color: var(--brand-purple); flex-shrink: 0; }
  .co-pay-label { font-family: var(--font-2); font-size: 13px; font-weight: 600; color: var(--text-dark); }
  .co-pay-amount { font-family: var(--font-2); font-size: 13px; color: var(--text-muted); margin-top: 3px; }
  .co-pay-note { font-family: var(--font-2); font-size: 12px; color: var(--text-muted); margin-top: 2px; }

  /* Submit */
  .co-submit-wrap { padding-top: 24px; }
  .co-submit-btn {
    width: 100%; background: var(--brand-grad); color: #fff;
    font-family: var(--font-2); font-size: 13px; font-weight: 600;
    letter-spacing: .15em; text-transform: uppercase;
    padding: 18px 24px; border: none; cursor: pointer;
    transition: opacity .3s;
  }
  .co-submit-btn:hover { opacity: .88; }
  .co-submit-btn:disabled { opacity: .6; cursor: not-allowed; }

  @media (max-width: 1023px) {
    .co-page  { padding: 48px 24px 64px; }
    .co-grid  { grid-template-columns: 1fr; }
    .co-panel { padding: 36px 28px; }
    .co-field-group { grid-template-columns: 1fr; }
    .co-currency-bar { justify-content: stretch; }
    .co-currency-box { width: 100%; flex-wrap: wrap; }
    .co-currency-box select { width: 100%; }
  }
  /* ── Single-package fee table ── */
  .co-fee-table { width:100%; border-collapse:collapse; margin:6px 0 12px; font-family:var(--font-2); font-size:13px; }
  .co-fee-table td { padding:9px 0; border-bottom:1px solid rgba(162,42,114,.12); color:var(--text-mid); }
  .co-fee-table td:last-child { text-align:right; white-space:nowrap; color:var(--text-dark); }
  .co-fee-table .co-fee-total td { font-weight:700; color:var(--text-dark); border-bottom:none; padding-top:12px; }
  .co-fee-table .co-fee-total td:last-child { color:var(--brand-purple); }
</style>


<div class="co-page">
<div class="co-inner">

    {{-- ── Page Header ── --}}
    <div class="co-header fade-in stagger-1">
        <div class="co-header-eyebrow">
            <span class="co-header-eyebrow-line"></span>
            <span class="co-header-eyebrow-text">Secure Enrolment</span>
            <span class="co-header-eyebrow-line"></span>
        </div>
        <h1 class="co-page-title">Checkout</h1>
        <p class="co-page-sub">Complete your registration for {{ $course->title }}</p>
    </div>

    {{-- ── Currency Selector ── --}}
    <div class="co-currency-bar fade-in stagger-1">
        <div class="co-currency-box">
            <label for="currencySelector">Select Currency</label>
            <select id="currencySelector">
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

    {{-- ── Main Grid ── --}}
    <div class="co-grid fade-in stagger-2">

        {{-- ── LEFT: Course Summary ── --}}
        <div class="co-panel">
            <h2 class="co-panel-title purple">Course Summary</h2>

            <img src="{{ $course->image ? asset('storage/' . $course->image) : 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400&h=250&fit=crop' }}"
                 alt="{{ $course->title }}" class="co-course-img">

            <div class="co-course-name">{{ $course->title }}</div>
            <div class="co-course-desc">
                {{ $course->short_description ?: Str::limit(strip_tags($course->description), 120) }}
            </div>

            <div class="co-detail-row">
                <span class="co-detail-label">Duration</span>
                <span class="co-detail-val purple">{{ is_numeric($course->duration_weeks) ? $course->duration_weeks . ' Weeks' : $course->duration_weeks }}</span>
            </div>
            <div class="co-detail-row">
                <span class="co-detail-label">Certificate</span>
                <span class="co-detail-val red">{{ $course->has_certificate ? 'Included' : 'Completion Award' }}</span>
            </div>

            {{-- Package Selection --}}
            <div class="co-pkg-heading">{{ $pricingPackages['single'] ? 'Programme Fees' : 'Select Package' }}</div>
            <div id="packageSelection">

                {{-- Basic Package --}}
                <label class="co-pkg-option package-option" data-package="basic">
                    <input type="radio" name="package_type" value="basic" checked onchange="updatePackageSelection()">
                    <div style="flex:1;">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:8px;">
                            <span class="co-pkg-label" style="font-weight:600;">{{ $pricingPackages['basic']['name'] }}</span>
                            <div class="co-pkg-price" id="basicPackagePrice">
                                @php
                                    $basicPricing = $pricingPackages['basic'];
                                    $hasBasicDiscount = isset($basicPricing['has_discount']) && $basicPricing['has_discount'];
                                    $originalBasicTotal = $basicPricing['original_total'] ?? (($basicPricing['course_fee'] ?? 0) + ($basicPricing['registration_fee'] ?? 0));
                                    $discountedBasicTotal = $basicPricing['total'];
                                    if ($hasBasicDiscount && $originalBasicTotal < $discountedBasicTotal) {
                                        [$originalBasicTotal, $discountedBasicTotal] = [$discountedBasicTotal, $originalBasicTotal];
                                    }
                                @endphp
                                @if($hasBasicDiscount)
                                    <span style="text-decoration:line-through;color:var(--text-muted);font-size:12px;display:block;">{{ $currentCurrency->formatPrice($originalBasicTotal) }}</span>
                                    <span style="color:green;font-weight:700;">{{ $currentCurrency->formatPrice($discountedBasicTotal) }}</span>
                                @else
                                    <span style="color:var(--brand-purple);font-weight:700;">{{ $currentCurrency->formatPrice($basicPricing['total']) }}</span>
                                @endif
                            </div>
                        </div>
                        @if($hasBasicDiscount)
                            <span style="background:rgba(34,197,94,.1);color:#15803d;font-size:11px;font-weight:600;letter-spacing:.08em;padding:3px 10px;text-transform:uppercase;display:inline-block;margin-bottom:8px;">Discounted</span>
                        @endif
                        @if($pricingPackages['single'])
                            <table class="co-fee-table" id="singleFeeTable">
                                <tbody>
                                    @php $allInclusive = $basicPricing['registration_fee'] <= 0 && $basicPricing['uniform_fee'] <= 0; @endphp
                                    <tr @if($allInclusive) style="display:none" @endif>
                                        <td>Tuition Fee</td>
                                        <td id="feeTuition">
                                            @if($basicPricing['has_discount'])
                                                <span style="text-decoration:line-through;color:var(--text-muted);font-size:11px;margin-right:6px;">{{ $currentCurrency->formatPrice($basicPricing['course_fee']) }}</span>
                                            @endif
                                            {{ $currentCurrency->formatPrice($basicPricing['effective_course_fee']) }}
                                        </td>
                                    </tr>
                                    @if($basicPricing['registration_fee'] > 0)
                                    <tr><td>Registration Fee</td><td id="feeRegistration">{{ $currentCurrency->formatPrice($basicPricing['registration_fee']) }}</td></tr>
                                    @endif
                                    @if($basicPricing['uniform_fee'] > 0)
                                    <tr><td>Uniform Package</td><td id="feeUniform">{{ $currentCurrency->formatPrice($basicPricing['uniform_fee']) }}</td></tr>
                                    @endif
                                    <tr class="co-fee-total"><td>{{ $allInclusive ? 'Total All-Inclusive Fee' : 'Total Programme Fee' }}</td><td id="feeTotal">{{ $currentCurrency->formatPrice($basicPricing['total']) }}</td></tr>
                                </tbody>
                            </table>
                        @endif
                        <div style="font-family:var(--font-2);font-size:12px;color:var(--text-muted);margin-top:4px;">
                            @if(!empty($pricingPackages['basic']['includes']))
                            <strong style="color:var(--text-dark);">{{ $pricingPackages['single'] ? 'Uniform Package Includes:' : 'Includes:' }}</strong>
                            <ul style="margin:4px 0 0 12px;">
                                @foreach($pricingPackages['basic']['includes'] as $item)
                                    <li>• {{ $item }}</li>
                                @endforeach
                            </ul>
                            @endif
                            @if(!empty($pricingPackages['basic']['excludes']))
                                <strong style="color:var(--text-dark);display:block;margin-top:6px;">Additional Costs:</strong>
                                <ul style="margin:4px 0 0 12px;color:var(--brand-red);">
                                    @foreach($pricingPackages['basic']['excludes'] as $item)
                                        <li>• {{ $item }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                        @if($pricingPackages['basic']['note'])
                            <div style="margin-top:8px;padding:8px 12px;background:rgba(162,42,114,.05);border-left:2px solid var(--brand-purple);font-family:var(--font-2);font-size:12px;color:var(--brand-purple);">
                                <strong>Note:</strong> {{ $pricingPackages['basic']['note'] }}
                            </div>
                        @endif
                    </div>
                </label>

                {{-- Premium Package --}}
                @if(!empty($pricingPackages['premium']))
                <label class="co-pkg-option package-option" data-package="premium">
                    <input type="radio" name="package_type" value="premium" onchange="updatePackageSelection()">
                    <div style="flex:1;">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:8px;">
                            <div>
                                <span class="co-pkg-label" style="font-weight:600;">Premium All-Inclusive Package</span>
                                <span style="background:rgba(34,197,94,.1);color:#15803d;font-size:10px;font-weight:600;letter-spacing:.08em;padding:2px 8px;text-transform:uppercase;display:inline-block;margin-left:8px;">Recommended</span>
                            </div>
                            <div class="co-pkg-price" id="premiumPackagePrice">
                                @php
                                    $premiumPricing = $pricingPackages['premium'];
                                    $hasPremiumDiscount = isset($premiumPricing['has_discount']) && $premiumPricing['has_discount'];
                                    $originalPremiumTotal = $premiumPricing['package_fee'] ?? 0;
                                    $discountedPremiumTotal = $premiumPricing['total'];
                                    if ($hasPremiumDiscount && $originalPremiumTotal < $discountedPremiumTotal) {
                                        [$originalPremiumTotal, $discountedPremiumTotal] = [$discountedPremiumTotal, $originalPremiumTotal];
                                    }
                                @endphp
                                @if($hasPremiumDiscount)
                                    <span style="text-decoration:line-through;color:var(--text-muted);font-size:12px;display:block;">{{ $currentCurrency->formatPrice($originalPremiumTotal) }}</span>
                                    <span style="color:green;font-weight:700;">{{ $currentCurrency->formatPrice($discountedPremiumTotal) }}</span>
                                @else
                                    <span style="color:var(--brand-purple);font-weight:700;">{{ $currentCurrency->formatPrice($premiumPricing['total']) }}</span>
                                @endif
                            </div>
                        </div>
                        @if($hasPremiumDiscount)
                            <span style="background:rgba(34,197,94,.1);color:#15803d;font-size:11px;font-weight:600;letter-spacing:.08em;padding:3px 10px;text-transform:uppercase;display:inline-block;margin-bottom:8px;">Special Offer</span>
                        @endif
                        <div style="font-family:var(--font-2);font-size:12px;color:var(--text-muted);margin-top:4px;">
                            <strong style="color:var(--text-dark);">Everything Included:</strong>
                            <ul style="margin:4px 0 0 12px;color:#15803d;">
                                @foreach($pricingPackages['premium']['includes'] as $item)
                                    <li>• {{ $item }}</li>
                                @endforeach
                            </ul>
                            @if(!empty($pricingPackages['premium']['excludes']))
                                <strong style="color:var(--text-dark);display:block;margin-top:6px;">Additional Costs:</strong>
                                <ul style="margin:4px 0 0 12px;color:var(--brand-red);">
                                    @foreach($pricingPackages['premium']['excludes'] as $item)
                                        <li>• {{ $item }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                        @if($pricingPackages['premium']['note'])
                            <div style="margin-top:8px;padding:8px 12px;background:rgba(21,128,61,.05);border-left:2px solid #15803d;font-family:var(--font-2);font-size:12px;color:#15803d;">
                                <strong>Note:</strong> {{ $pricingPackages['premium']['note'] }}
                            </div>
                        @endif
                    </div>
                </label>
                @endif
            </div>

            {{-- Hostel Option --}}
            @if($course->has_hostel_option && $pricingPackages['hostel_fee'] > 0)
            <label class="co-hostel-option">
                <input type="checkbox" id="hostelCheckbox" onchange="updateTotal()">
                <div>
                    <div class="co-hostel-label" style="font-weight:600;">Include Hostel Accommodation</div>
                    <div class="co-hostel-fee" id="hostelFeeDisplay">
                        {{ $currentCurrency->formatPrice($pricingPackages['hostel_fee']) }} additional fee
                    </div>
                    <div style="font-family:var(--font-2);font-size:11px;color:var(--text-muted);margin-top:2px;">
                        Comfortable accommodation during your training period
                    </div>
                </div>
            </label>
            @endif

            {{-- Total --}}
            <div class="co-total-bar">
                <div class="co-total-row">
                    <span class="co-total-label" id="totalFeeLabel">Total Fee:</span>
                    <span class="co-total-val" id="totalFee">
                        {{ $currentCurrency->formatPrice($pricingPackages['basic']['total']) }}
                    </span>
                </div>
                <div class="co-upfront-row">
                    <span>70% Upfront: </span>
                    <span class="co-upfront-amt" id="upfrontAmount">
                        {{ $currentCurrency->formatPrice(round($pricingPackages['basic']['total'] * 0.7, 2)) }}
                    </span>
                </div>
                <div id="balanceDueRow" style="display:none; justify-content:space-between; align-items:center; margin-top:8px; padding-top:8px; border-top:1px dashed rgba(162,42,114,.2);">
                    <span style="font-family:var(--font-2); font-size:12px; color:var(--text-muted);">Remaining balance (due before completion):</span>
                    <span id="balanceDueAmt" style="font-family:var(--font-2); font-size:12px; font-weight:600; color:var(--brand-red);"></span>
                </div>
            </div>

            <div class="co-currency-info">
                Prices shown in <strong id="currentCurrencyDisplay">{{ $currentCurrency->name }} ({{ $currentCurrency->code }})</strong>
                @if($currentCurrency->code !== 'NGN')
                    <br><span style="font-size:11px;">Payment will be processed through Paystack and converted to NGN at current exchange rates.</span>
                @endif
            </div>
        </div>{{-- /.co-panel (left) --}}


        {{-- ── RIGHT: Registration Form ── --}}
        <div class="co-panel">
            <h2 class="co-panel-title red">Registration Details</h2>

            {{-- Loading indicator --}}
            <div id="currencyLoader" class="co-loader">
                <svg style="width:18px;height:18px;animation:spin 1s linear infinite;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle style="opacity:.25;" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path style="opacity:.75;" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span style="font-family:var(--font-2);font-size:13px;">Updating prices…</span>
            </div>
            <style>@keyframes spin{to{transform:rotate(360deg);}}</style>

            {{-- Error --}}
            <div id="errorContainer" class="co-error-box">
                <strong>There were errors with your submission:</strong>
                <div id="errorList" style="margin-top:8px;"></div>
            </div>

            {{-- Success --}}
            <div id="successContainer" class="co-success-box">
                <p id="successMessage" style="font-weight:600;"></p>
            </div>

            {{-- FORM — all fields and hidden inputs identical to original --}}
            <form id="registrationForm" class="co-form-section">
                @csrf
                <input type="hidden" name="course_id" value="{{ $course->id }}">
                <input type="hidden" name="currency_id" id="selectedCurrencyId" value="{{ $currentCurrency->id }}">
                <input type="hidden" name="package_type" id="selectedPackageType" value="basic">

                <div class="co-field">
                    <label for="full_name" class="co-label required">Full Name</label>
                    <input type="text" id="full_name" name="full_name" required class="co-input" placeholder="Enter your full name">
                </div>

                <div class="co-field">
                    <label for="email" class="co-label required">Email Address</label>
                    <input type="email" id="email" name="email" required class="co-input" placeholder="Enter your email address">
                </div>

                <div class="co-field">
                    <label for="date_of_birth" class="co-label required">Date of Birth</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" required class="co-input"
                           max="{{ date('Y-m-d', strtotime('-16 years')) }}">
                </div>

                <div class="co-field">
                    <label for="phone_number" class="co-label required">Phone Number</label>
                    <input type="tel" id="phone_number" name="phone_number" required class="co-input" placeholder="Enter your phone number">
                </div>

                <div class="co-field">
                    <label for="qualification" class="co-label">Qualification (Optional)</label>
                    <select id="qualification" name="qualification" class="co-select">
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

                <div class="co-field">
                    <div class="co-field-group">
                        <div>
                            <label for="state" class="co-label">State (Optional)</label>
                            <input type="text" id="state" name="state" class="co-input" placeholder="State">
                        </div>
                        <div>
                            <label for="city" class="co-label">City (Optional)</label>
                            <input type="text" id="city" name="city" class="co-input" placeholder="City">
                        </div>
                        <div>
                            <label for="country" class="co-label">Country (Optional)</label>
                            <input type="text" id="country" name="country" class="co-input" value="Nigeria">
                        </div>
                    </div>
                </div>

                <div class="co-field">
                    <label for="culinary_skills" class="co-label required">Do you have any culinary skills?</label>
                    <select id="culinary_skills" name="culinary_skills" required class="co-select">
                        <option value="">Select an option</option>
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                    </select>
                </div>

                <div class="co-field">
                    <label for="referral_source" class="co-label">How did you find us? (Optional)</label>
                    <select id="referral_source" name="referral_source" class="co-select">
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

                <div class="co-field">
                    <label for="training_start_date" class="co-label required">Training Start Date</label>
                    <input type="date" id="training_start_date" name="training_start_date" required class="co-input"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                </div>

                {{-- Payment Option --}}
                <div class="co-pay-section">
                    <div class="co-pay-heading">Payment Option</div>
                    <label class="co-pay-option">
                        <input type="radio" name="payment_type" value="full" checked onchange="updatePaymentAmounts()">
                        <div style="flex:1;">
                            <div class="co-pay-label">Full Payment</div>
                            <div class="co-pay-amount" id="fullPaymentAmount">
                                {{ $currentCurrency->formatPrice($pricingPackages['basic']['total']) }}
                            </div>
                        </div>
                    </label>
                    <label class="co-pay-option">
                        <input type="radio" name="payment_type" value="upfront" onchange="updatePaymentAmounts()">
                        <div style="flex:1;">
                            <div class="co-pay-label">70% Upfront Payment</div>
                            <div class="co-pay-amount" id="upfrontPaymentAmount">
                                {{ $currentCurrency->formatPrice(round($pricingPackages['basic']['total'] * 0.7, 2)) }}
                            </div>
                            <div class="co-pay-note">Remaining 30% to be paid before course completion</div>
                        </div>
                    </label>
                </div>

                <div class="co-submit-wrap">
                    <button type="submit" id="submitBtn" class="co-submit-btn">
                        <span id="submitText">Proceed to Payment</span>
                        <span id="loadingText" class="hidden">Processing…</span>
                    </button>
                </div>
            </form>
        </div>{{-- /.co-panel (right) --}}

    </div>{{-- /.co-grid --}}

</div>{{-- /.co-inner --}}
</div>{{-- /.co-page --}}


{{-- ══ ALL ORIGINAL JS — ZERO CHANGES ══ --}}
<script>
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

    function initializePackageData() {
        selectedPackage = 'basic';
        updatePackageSelection();
        updateCurrencyInfo();
    }

    function updatePackageSelection() {
        const packageInputs = document.querySelectorAll('input[name="package_type"]');
        const packageOptions = document.querySelectorAll('.package-option');
        for (let input of packageInputs) {
            if (input.checked) { selectedPackage = input.value; break; }
        }
        document.getElementById('selectedPackageType').value = selectedPackage;
        packageOptions.forEach(option => {
            const isSelected = option.dataset.package === selectedPackage;
            if (isSelected) {
                option.style.borderColor = '#a22a72';
                option.style.background = '#fdf5f9';
            } else {
                option.style.borderColor = 'rgba(162,42,114,.2)';
                option.style.background = '#fff';
            }
        });
        updateDisplayPrices();
    }

    document.getElementById('currencySelector').addEventListener('change', function() {
        const selectedCurrencyId = this.value;
        showCurrencyLoader(true);
        fetch('{{ route("currency.switch") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('[name="_token"]').value, 'Accept': 'application/json' },
            body: JSON.stringify({ currency_id: selectedCurrencyId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentCurrency = data.currency;
                document.getElementById('selectedCurrencyId').value = currentCurrency.id;
                updatePackagePricing(selectedCurrencyId);
            } else {
                showError('Failed to switch currency. Please try again.');
                this.value = currentCurrency.id;
            }
        })
        .catch(error => {
            console.error('Currency switch error:', error);
            showError('Currency switch failed. Please try again.');
            this.value = currentCurrency.id;
        })
        .finally(() => { showCurrencyLoader(false); });
    });

    function updatePackagePricing(currencyId) {
        fetch('{{ route("course.calculate.pricing", $course->slug) }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('[name="_token"]').value, 'Accept': 'application/json' },
            body: JSON.stringify({ currency_id: currencyId, package_type: selectedPackage, include_hostel: includeHostel, payment_type: getSelectedPaymentType() })
        })
        .then(response => response.json())
        .then(data => {
            if (data.breakdown) {
                pricingPackages.basic.course_fee = parseFloat(data.breakdown.basic_course_fee) || pricingPackages.basic.course_fee;
                pricingPackages.basic.registration_fee = parseFloat(data.breakdown.basic_registration_fee) || pricingPackages.basic.registration_fee;
                pricingPackages.basic.total = parseFloat(data.breakdown.basic_total) || pricingPackages.basic.total;
                pricingPackages.basic.uniform_fee = parseFloat(data.breakdown.basic_uniform_fee) || 0;
                pricingPackages.basic.original_total = parseFloat(data.breakdown.basic_original_total) || pricingPackages.basic.total;
                pricingPackages.basic.effective_course_fee = parseFloat(data.breakdown.basic_effective_course_fee) || pricingPackages.basic.course_fee;
                pricingPackages.basic.discounted_price = parseFloat(data.breakdown.basic_discounted_price) || 0;
                pricingPackages.basic.has_discount = data.breakdown.basic_has_discount || false;
                if (pricingPackages.premium) {
                    pricingPackages.premium.package_fee = parseFloat(data.breakdown.premium_package_fee) || pricingPackages.premium.package_fee;
                    pricingPackages.premium.total = parseFloat(data.breakdown.premium_total) || pricingPackages.premium.total;
                    pricingPackages.premium.discounted_price = parseFloat(data.breakdown.premium_discounted_price) || 0;
                    pricingPackages.premium.has_discount = data.breakdown.premium_has_discount || false;
                }
                pricingPackages.hostel_fee = parseFloat(data.breakdown.hostel_fee) || pricingPackages.hostel_fee;
                pricingPackages.currency = { code: data.currency_code, symbol: data.currency_symbol, name: data.currency_name };
            }
            updateDisplayPrices();
            updateCurrencyInfo();
        })
        .catch(error => {
            console.error('Pricing update error:', error);
            showError('Failed to update pricing. Please try again.');
        });
    }

    function updateDisplayPrices() {
        const packageData = pricingPackages[selectedPackage];
        if (!packageData) return;
        let packageTotal = parseFloat(packageData.total) || 0;
        let hostelFee = parseFloat(pricingPackages.hostel_fee) || 0;
        currentTotal = packageTotal + (includeHostel ? hostelFee : 0);
        const upfrontAmount = currentTotal > 0 ? Math.round(currentTotal * 0.7 * 100) / 100 : 0;

        // Determine what to show as "Total Fee" based on selected payment type
        const paymentType = getSelectedPaymentType();
        const displayTotal = paymentType === 'upfront' ? upfrontAmount : currentTotal;
        const displayTotalLabel = document.getElementById('totalFeeLabel');
        if (displayTotalLabel) {
            displayTotalLabel.textContent = paymentType === 'upfront' ? 'Amount Due Now (70%):' : 'Total Fee:';
        }

        const basicPackagePrice = document.getElementById('basicPackagePrice');
        if (basicPackagePrice) {
            const basicData = pricingPackages.basic;
            if (basicData.has_discount && parseFloat(basicData.discounted_price) > 0) {
                const basicOriginal = parseFloat(basicData.original_total) || (parseFloat(basicData.course_fee) + parseFloat(basicData.registration_fee || 0) + parseFloat(basicData.uniform_fee || 0));
                const basicDiscounted = parseFloat(basicData.total) || 0;
                const s = basicOriginal > basicDiscounted ? basicOriginal : basicDiscounted;
                const p = basicOriginal > basicDiscounted ? basicDiscounted : basicOriginal;
                basicPackagePrice.innerHTML = `<span style="text-decoration:line-through;color:var(--text-muted);font-size:12px;display:block;">${formatPrice(s)}</span><span style="color:green;font-weight:700;">${formatPrice(p)}</span>`;
            } else { basicPackagePrice.innerHTML = `<span style="color:var(--brand-purple);font-weight:700;">${formatPrice(parseFloat(basicData.total)||0)}</span>`; }
        }

        // Single-package fee table
        if (pricingPackages.single) {
            const b = pricingPackages.basic;
            const setText = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = formatPrice(val); };
            const tuitionEl = document.getElementById('feeTuition');
            if (tuitionEl) {
                tuitionEl.innerHTML = (b.has_discount
                    ? `<span style="text-decoration:line-through;color:var(--text-muted);font-size:11px;margin-right:6px;">${formatPrice(b.course_fee)}</span>`
                    : '') + formatPrice(b.effective_course_fee);
            }
            setText('feeRegistration', b.registration_fee);
            setText('feeUniform', b.uniform_fee);
            setText('feeTotal', b.total);
        }

        const premiumPackagePrice = document.getElementById('premiumPackagePrice');
        if (premiumPackagePrice) {
            const premiumData = pricingPackages.premium;
            if (premiumData.has_discount && parseFloat(premiumData.discounted_price) > 0) {
                const premiumOriginal = parseFloat(premiumData.package_fee) || 0;
                const premiumDiscounted = parseFloat(premiumData.total) || 0;
                const s = premiumOriginal > premiumDiscounted ? premiumOriginal : premiumDiscounted;
                const p = premiumOriginal > premiumDiscounted ? premiumDiscounted : premiumOriginal;
                premiumPackagePrice.innerHTML = `<span style="text-decoration:line-through;color:var(--text-muted);font-size:12px;display:block;">${formatPrice(s)}</span><span style="color:green;font-weight:700;">${formatPrice(p)}</span>`;
            } else { premiumPackagePrice.innerHTML = `<span style="color:var(--brand-purple);font-weight:700;">${formatPrice(parseFloat(premiumData.total)||0)}</span>`; }
        }

        const hostelFeeDisplay = document.getElementById('hostelFeeDisplay');
        const totalFeeDisplay = document.getElementById('totalFee');
        const upfrontAmountDisplay = document.getElementById('upfrontAmount');
        const fullPaymentAmount = document.getElementById('fullPaymentAmount');
        const upfrontPaymentAmount = document.getElementById('upfrontPaymentAmount');
        const balanceDueRow = document.getElementById('balanceDueRow');

        if (hostelFeeDisplay) hostelFeeDisplay.textContent = formatPrice(hostelFee) + ' additional fee';
        // Total fee block now reflects selected payment type
        if (totalFeeDisplay) totalFeeDisplay.textContent = formatPrice(displayTotal);
        // Summary bar upfront line: only show when full payment selected (as reminder of what 70% would be)
        if (upfrontAmountDisplay) upfrontAmountDisplay.textContent = formatPrice(upfrontAmount);
        if (fullPaymentAmount) fullPaymentAmount.textContent = formatPrice(currentTotal);
        if (upfrontPaymentAmount) upfrontPaymentAmount.textContent = formatPrice(upfrontAmount);

        // Show/hide the remaining balance row
        if (balanceDueRow) {
            if (paymentType === 'upfront') {
                const balanceAmt = Math.round((currentTotal - upfrontAmount) * 100) / 100;
                balanceDueRow.style.display = 'flex';
                const balanceEl = document.getElementById('balanceDueAmt');
                if (balanceEl) balanceEl.textContent = formatPrice(balanceAmt);
            } else {
                balanceDueRow.style.display = 'none';
            }
        }
    }

    function updateCurrencyInfo() {
        const currencyDisplay = document.getElementById('currentCurrencyDisplay');
        if (currencyDisplay) currencyDisplay.textContent = `${currentCurrency.name} (${currentCurrency.code})`;
    }

    function formatPrice(amount) {
        const numericAmount = parseFloat(amount) || 0;
        const options = { minimumFractionDigits: numericAmount % 1 === 0 ? 0 : 2, maximumFractionDigits: 2 };
        return currentCurrency.symbol + numericAmount.toLocaleString('en-US', options);
    }

    function showCurrencyLoader(show) {
        const loader = document.getElementById('currencyLoader');
        if (loader) { show ? loader.classList.add('active') : loader.classList.remove('active'); }
    }

    function getSelectedPaymentType() {
        const inputs = document.querySelectorAll('input[name="payment_type"]');
        for (let input of inputs) { if (input.checked) return input.value; }
        return 'full';
    }

    function updateTotal() {
        const hostelCheckbox = document.getElementById('hostelCheckbox');
        includeHostel = hostelCheckbox && hostelCheckbox.checked;
        updateDisplayPrices();
    }

    function updatePaymentAmounts() { updateDisplayPrices(); }

    function showError(message, errors = null) {
        const errorContainer = document.getElementById('errorContainer');
        const errorList = document.getElementById('errorList');
        const successContainer = document.getElementById('successContainer');
        if (successContainer) successContainer.classList.remove('active');
        let errorHtml = '<p>' + message + '</p>';
        if (errors) {
            errorHtml += '<ul style="margin-top:6px;padding-left:16px;">';
            Object.keys(errors).forEach(key => { errors[key].forEach(error => { errorHtml += '<li>' + error + '</li>'; }); });
            errorHtml += '</ul>';
        }
        if (errorList) errorList.innerHTML = errorHtml;
        if (errorContainer) { errorContainer.classList.add('active'); errorContainer.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
    }

    function showSuccess(message) {
        const successContainer = document.getElementById('successContainer');
        const successMessage = document.getElementById('successMessage');
        const errorContainer = document.getElementById('errorContainer');
        if (errorContainer) errorContainer.classList.remove('active');
        if (successMessage) successMessage.textContent = message;
        if (successContainer) { successContainer.classList.add('active'); successContainer.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
    }

    function toggleSubmitButton(loading = false) {
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const loadingText = document.getElementById('loadingText');
        if (submitBtn) {
            submitBtn.disabled = loading;
            if (loading) { submitBtn.style.opacity = '.65'; if(submitText) submitText.classList.add('hidden'); if(loadingText) loadingText.classList.remove('hidden'); }
            else { submitBtn.style.opacity = '1'; if(submitText) submitText.classList.remove('hidden'); if(loadingText) loadingText.classList.add('hidden'); }
        }
    }

    document.getElementById('registrationForm').addEventListener('submit', function(e) {
        e.preventDefault();
        toggleSubmitButton(true);
        const formData = new FormData(this);
        formData.set('package_type', selectedPackage);
        formData.append('include_hostel', includeHostel ? '1' : '0');
        formData.set('currency_id', currentCurrency.id);
        fetch('{{ route("course.registration.store", $course->slug) }}', {
            method: 'POST', body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let successMsg = data.message;
                if (currentCurrency.code !== 'NGN') successMsg += ` Payment will be processed in NGN through Paystack.`;
                showSuccess(successMsg);
                setTimeout(() => {
                    if (data.payment_data && data.payment_data.authorization_url) { window.location.href = data.payment_data.authorization_url; }
                    else { window.location.href = '{{ route("academy") }}'; }
                }, 2000);
            } else { showError(data.message, data.errors); toggleSubmitButton(false); }
        })
        .catch(error => { console.error('Error:', error); showError('An error occurred. Please try again.'); toggleSubmitButton(false); });
    });

    const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) { entry.target.style.opacity = '1'; entry.target.style.transform = 'translateY(0)'; }
        });
    }, observerOptions);
    document.querySelectorAll('.fade-in').forEach(el => {
        el.style.opacity = '0'; el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
        observer.observe(el);
    });

    document.addEventListener('DOMContentLoaded', function() { initializePackageData(); });
</script>

@endsection