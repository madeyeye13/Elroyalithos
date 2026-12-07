@extends('layouts.app')

@section('title', $course->meta_title)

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

  /* ── Fade-in kept for existing JS observer ── */
  .fade-in {
    opacity: 0; transform: translateY(30px);
    animation: fadeInUp 0.8s ease forwards;
  }
  @keyframes fadeInUp { to { opacity:1; transform:translateY(0); } }
  .stagger-1 { animation-delay: .1s; }
  .stagger-2 { animation-delay: .2s; }
  .stagger-3 { animation-delay: .3s; }
  .stagger-4 { animation-delay: .4s; }
  .hover-lift { transition: transform .3s ease; }
  .hover-lift:hover { transform: translateY(-4px); }

  /* ── PAGE WRAPPER ── */
  .cd-wrap {
    background: var(--cream);
    min-height: 100vh;
    padding: 64px 48px 80px;
  }
  .cd-inner { max-width: 1200px; margin: 0 auto; }

  /* ── CURRENCY SELECTOR ── */
  .cd-currency-bar {
    display: flex; justify-content: flex-end; margin-bottom: 48px;
  }
  .cd-currency-box {
    background: #fff;
    border: 1px solid rgba(162,42,114,.15);
    padding: 16px 20px;
    display: flex; align-items: center; gap: 14px;
  }
  .cd-currency-box label {
    font-family: var(--font-1); font-size: 12px; letter-spacing: .1em;
    text-transform: uppercase; color: var(--text-muted); white-space: nowrap;
  }
  .cd-currency-box select {
    border: 1px solid rgba(162,42,114,.2);
    padding: 8px 14px; background: #fff;
    font-family: var(--font-2); font-size: 13px; color: var(--text-dark);
    cursor: pointer; outline: none;
    transition: border-color .3s;
  }
  .cd-currency-box select:focus { border-color: var(--brand-purple); }

  /* ── COURSE HEADER ── */
  .cd-header {
    display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1fr);
    gap: 1px; background: rgba(162,42,114,.12);
    margin-bottom: 1px;
  }
  .cd-header-img-panel { overflow: hidden; position: relative; }
  .cd-header-img-panel img,
  .cd-header-img-panel picture img {
    width: 100%; height: 100%; min-height: 420px;
    object-fit: cover; display: block;
    filter: saturate(.85); transition: filter .5s;
  }
  .cd-header-img-panel:hover img { filter: saturate(1); }

  .cd-header-info {
    background: var(--cream); padding: 56px 52px;
    display: flex; flex-direction: column; justify-content: center;
  }
  .cd-course-title {
    font-family: var(--font-3); font-size: clamp(28px,3vw,44px);
    font-weight: 400; line-height: 1.15; margin-bottom: 20px;
    background: var(--brand-grad); -webkit-background-clip: text;
    -webkit-text-fill-color: transparent; background-clip: text;
  }
  .cd-course-desc {
    font-family: var(--font-2); font-size: 14px; line-height: 1.85;
    color: var(--text-muted); margin-bottom: 32px;
  }
  .cd-course-desc p { margin: 0 0 14px; }
  .cd-course-desc h2, .cd-course-desc h3 {
    font-family: var(--font-2); font-size: 15px; font-weight: 700;
    color: var(--brand-purple); text-transform: uppercase; letter-spacing: .04em;
    margin: 26px 0 10px;
  }
  .cd-course-desc ul { list-style: disc; padding-left: 20px; margin: 0 0 14px; }
  .cd-course-desc ol { list-style: decimal; padding-left: 20px; margin: 0 0 14px; }
  .cd-course-desc li { margin-bottom: 6px; }
  .cd-course-desc strong { color: var(--text-dark); }
  .cd-course-desc a { color: var(--brand-purple); text-decoration: underline; }
  .cd-meta-row {
    display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1fr); gap: 1px;
    background: rgba(162,42,114,.12);
  }
  .cd-meta-cell {
    background: #fff; padding: 20px 24px; text-align: center;
    transition: background .3s;
  }
  .cd-meta-cell:hover { background: #fdf5f9; }
  .cd-meta-num {
    font-family: var(--font-3); font-size: 24px; font-weight: 600;
    line-height: 1; margin-bottom: 5px;
  }
  .cd-meta-num.purple { color: var(--brand-purple); }
  .cd-meta-num.red    { color: var(--brand-red); }
  .cd-meta-lbl {
    font-family: var(--font-1); font-size: 11px; letter-spacing: .15em;
    text-transform: uppercase; color: var(--text-muted);
  }

  /* ── DETAILS GRID ── */
  .cd-details {
    display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1fr);
    gap: 1px; background: rgba(162,42,114,.12);
    margin-bottom: 1px;
  }

  /* Outline panel */
  .cd-outline-panel { background: #fff; padding: 52px 52px 56px; }
  .cd-panel-title {
    font-family: var(--font-3); font-size: 30px; font-weight: 600;
    margin-bottom: 28px;
  }
  .cd-panel-title.purple { color: var(--brand-purple); }
  .cd-panel-title.red    { color: var(--brand-red); }

  /* outline list items rendered from DB */
  .cd-outline-panel ul,
  .cd-outline-panel ol { list-style: none; padding: 0; margin: 0; }
  .cd-outline-panel li {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 10px 0; border-bottom: 1px solid rgba(162,42,114,.08);
    font-family: var(--font-2); font-size: 14px; line-height: 1.65;
    color: var(--text-mid);
  }
  .cd-outline-panel li:last-child { border-bottom: none; }

  /* inline counter badge for numbered lists from DB */
  .cd-outline-panel .course-outline ol { counter-reset: item; }
  .cd-outline-panel .course-outline ol li { counter-increment: item; }
  .cd-outline-panel .course-outline ol li::before {
    content: counter(item);
    flex-shrink: 0; width: 22px; height: 22px;
    background: var(--brand-grad); color: #fff;
    font-size: 11px; font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    border-radius: 2px;
  }
  .cd-outline-panel .course-outline ul li::before {
    content: '';
    flex-shrink: 0; width: 6px; height: 6px;
    border-radius: 50%; background: var(--brand-purple);
    margin-top: 7px;
  }

  /* Module headings and sub-sections inside the outline */
  .cd-outline-panel .course-outline h2,
  .cd-outline-panel .course-outline h3 {
    font-family: var(--font-2); font-size: 15px; font-weight: 700;
    color: var(--text-dark); text-transform: uppercase; letter-spacing: .03em;
    margin: 30px 0 8px; padding-bottom: 8px;
    border-bottom: 2px solid rgba(162,42,114,.15);
  }
  .cd-outline-panel .course-outline > :first-child { margin-top: 0; }
  .cd-outline-panel .course-outline p {
    font-size: 14px; line-height: 1.75; color: var(--text-mid); margin: 10px 0;
  }
  .cd-outline-panel .course-outline ul { margin-bottom: 8px; }

  .cd-note {
    margin-top: 28px; padding: 18px 22px;
    background: rgba(162,42,114,.05);
    border-left: 3px solid var(--brand-purple);
    font-family: var(--font-2); font-size: 13px; line-height: 1.7;
    color: var(--text-mid);
  }
  .cd-note strong { color: var(--brand-purple); }

  /* Pricing panel */
  .cd-pricing-panel { background: var(--cream); padding: 52px 44px 56px; }
  #pricingContent { margin-top: 0; }
  .cd-fee-table { width: 100%; border-collapse: collapse; font-family: var(--font-2); font-size: 15px; background: #fff; }
  .cd-fee-table th { text-align: left; font-weight: 700; color: var(--text-dark); padding: 14px 16px; border-bottom: 2px solid rgba(162,42,114,.2); }
  .cd-fee-table th:last-child, .cd-fee-table td:last-child { text-align: right; white-space: nowrap; }
  .cd-fee-table td { padding: 14px 16px; color: var(--text-mid); border-bottom: 1px solid rgba(162,42,114,.1); }
  .cd-fee-table .cd-fee-total td { font-weight: 700; color: var(--text-dark); text-transform: uppercase; font-size: 14px; border-bottom: none; }
  .cd-fee-table .cd-fee-total td:last-child { color: var(--brand-purple); font-size: 16px; }
  .cd-fee-old { display: block; text-decoration: line-through; color: var(--text-muted); font-size: 12px; font-weight: 400; }
  .cd-fee-subtitle { font-family: var(--font-2); font-size: 15px; font-weight: 700; color: var(--brand-purple); text-transform: uppercase; letter-spacing: .04em; margin-bottom: 10px; }
  .cd-fee-list { list-style: none; padding: 0; margin: 0; }
  .cd-fee-list li { font-family: var(--font-2); font-size: 14px; color: var(--text-mid); padding: 6px 0 6px 18px; position: relative; }
  .cd-fee-notes { font-family: var(--font-2); font-size: 14px; line-height: 1.8; color: var(--text-mid); }
  .cd-fee-notes h2, .cd-fee-notes h3 {
    font-family: var(--font-2); font-size: 18px; font-weight: 700; line-height: 1.3;
    color: var(--brand-purple); text-transform: uppercase; letter-spacing: .02em;
    margin: 30px 0 12px;
  }
  .cd-fee-notes > :first-child { margin-top: 0; }
  .cd-fee-notes p { margin: 0 0 12px; }
  .cd-fee-notes strong { color: var(--text-dark); }
  .cd-fee-notes ul { list-style: disc; padding-left: 20px; margin: 0 0 12px; }
  .cd-fee-notes a { color: var(--brand-purple); text-decoration: underline; }
  .cd-fee-list li::before { content: ''; position: absolute; left: 0; top: 14px; width: 6px; height: 6px; border-radius: 50%; background: var(--brand-grad); }

  /* ── CTA BLOCK ── */
  .cd-cta {
    background: #fff; padding: 72px 52px; text-align: center;
    border-top: 1px solid rgba(162,42,114,.1);
    margin-bottom: 1px;
  }
  .cd-cta-title {
    font-family: var(--font-3); font-size: clamp(24px,2.8vw,38px);
    font-weight: 400; color: var(--brand-purple); margin-bottom: 14px; line-height: 1.2;
  }
  .cd-cta-sub {
    font-family: var(--font-2); font-size: 15px; line-height: 1.7;
    color: var(--text-muted); max-width: 560px; margin: 0 auto 32px;
  }
  .cd-cta-btn {
    display: inline-block; background: var(--brand-grad);
    color: #fff; font-family: var(--font-2); font-size: 12px;
    font-weight: 500; letter-spacing: .18em; text-transform: uppercase;
    padding: 18px 44px; text-decoration: none; transition: opacity .3s;
  }
  .cd-cta-btn:hover { opacity: .88; }

  /* ── RELATED COURSES ── */
  .cd-related { background: var(--cream); padding: 80px 48px; }
  .cd-related-inner { max-width: 1200px; margin: 0 auto; }
  .cd-related-header { text-align: center; margin-bottom: 48px; }
  .cd-related-title {
    font-family: var(--font-3); font-size: clamp(26px,3vw,40px);
    font-weight: 400; margin-bottom: 12px;
    background: var(--brand-grad); -webkit-background-clip: text;
    -webkit-text-fill-color: transparent; background-clip: text;
  }
  .cd-related-sub {
    font-family: var(--font-2); font-size: 14px; color: var(--text-muted);
    max-width: 520px; margin: 0 auto;
  }
  .cd-related-grid {
    display: grid; grid-template-columns: repeat(3,1fr);
    gap: 1px; background: rgba(162,42,114,.12);
  }
  .cd-related-card {
    background: var(--cream); overflow: hidden; transition: background .3s;
  }
  .cd-related-card:hover { background: #ede4ea; }
  .cd-related-img {
    width: 100%; height: 200px; object-fit: cover; display: block;
    filter: saturate(.85); transition: filter .4s, transform .4s;
  }
  .cd-related-card:hover .cd-related-img { filter: saturate(1); transform: scale(1.03); }
  .cd-related-img-wrap { overflow: hidden; }
  .cd-related-body {
    padding: 24px 26px 28px;
    border-top: 2px solid transparent; transition: border-color .3s;
  }
  .cd-related-card:hover .cd-related-body { border-top-color: var(--brand-purple); }
  .cd-related-card-title {
    font-family: var(--font-3); font-size: 19px; font-weight: 600;
    color: var(--brand-purple); margin-bottom: 8px;
  }
  .cd-related-card-desc {
    font-family: var(--font-2); font-size: 13px; line-height: 1.65;
    color: var(--text-muted); margin-bottom: 16px;
  }
  .cd-related-meta {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 16px;
    font-family: var(--font-1); font-size: 12px; color: var(--text-muted);
  }
  .cd-related-price { font-weight: 600; color: var(--brand-red); }
  .cd-related-link {
    display: block; text-align: center;
    font-family: var(--font-1); font-size: 11px; font-weight: 500;
    letter-spacing: .15em; text-transform: uppercase;
    color: var(--brand-purple); text-decoration: none;
    border: 1px solid rgba(162,42,114,.3); padding: 10px;
    transition: all .3s;
  }
  .cd-related-link:hover { background: var(--brand-purple); color: #fff; border-color: var(--brand-purple); }

  /* ── Pricing cards rendered by JS ── */
  /* These override the JS-generated HTML to match the design system */
  #pricingContent .border { border: 1px solid rgba(162,42,114,.15) !important; border-radius: 0 !important; }
  #pricingContent .rounded-lg { border-radius: 0 !important; }
  #pricingContent .bg-gray-50 { background: #fff !important; }
  #pricingContent .bg-gradient-to-br { background: var(--cream) !important; }
  #pricingContent .border-2.border-purple-300 { border: 2px solid var(--brand-purple) !important; border-radius: 0 !important; }
  #pricingContent .font-playfair { font-family: var(--font-3) !important; }
  #pricingContent .brand-purple { color: var(--brand-purple) !important; }
  #pricingContent .brand-red { color: var(--brand-red) !important; }
  #pricingContent .bg-yellow-50 { background: #fdf5f9 !important; }
  #pricingContent .text-yellow-800 { color: var(--brand-purple) !important; }
  #pricingContent .bg-gray-100 { background: rgba(162,42,114,.05) !important; }
  #pricingContent .rounded-full { border-radius: 0 !important; }
  #pricingContent .bg-gradient-brand { background: var(--brand-grad) !important; }

  @media (max-width: 1023px) {
    .cd-wrap   { padding: 48px 24px 64px; }
    .cd-header { grid-template-columns: minmax(0,1fr); }
    .cd-header-img-panel img,
    .cd-header-img-panel picture img { min-height: 300px; }
    .cd-header-info { padding: 36px 28px; }
    .cd-details { grid-template-columns: minmax(0,1fr); }
    .cd-outline-panel,
    .cd-pricing-panel { padding: 36px 28px; }
    .cd-related { padding: 64px 24px; }
    .cd-related-grid { grid-template-columns: minmax(0,1fr); }
  }
  /* Never let long words or tables push the page sideways */
  .cd-header > *, .cd-details > *, .cd-related-grid > * { min-width: 0; }
  .cd-course-title, .cd-course-desc, .course-outline, .cd-fee-notes { overflow-wrap: anywhere; }
  @media (max-width: 400px) {
    .cd-wrap { padding: 32px 14px 48px; }
    .cd-header-info, .cd-outline-panel, .cd-pricing-panel { padding: 28px 18px; }
    .cd-fee-table th, .cd-fee-table td { padding: 12px 8px; font-size: 14px; }
    .cd-meta-cell { padding: 16px 10px; min-width: 0; }
    .cd-meta-num { font-size: 18px; overflow-wrap: anywhere; }
    .cd-meta-lbl { letter-spacing: .08em; }
  }
  @media (max-width: 767px) {
    .cd-currency-bar { justify-content: stretch; }
    .cd-currency-box { width: 100%; flex-direction: column; align-items: flex-start; }
    .cd-currency-box select { width: 100%; }
  }
</style>


<div class="cd-wrap">
<div class="cd-inner">

    {{-- ── Currency Selector ── --}}
    <div class="cd-currency-bar fade-in stagger-1">
        <div class="cd-currency-box">
            <label for="currencySelector">Select Currency:</label>
            <select id="currencySelector" onchange="switchCurrency()">
                @foreach(App\Models\Currency::active()->get() as $currency)
                    <option value="{{ $currency->id }}" {{ session('currency_id') == $currency->id || (!session('currency_id') && $currency->is_default) ? 'selected' : '' }}>
                        {{ $currency->code }} ({{ $currency->symbol }}) - {{ $currency->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- ── Course Header ── --}}
    <div class="cd-header fade-in stagger-1">
        <div class="cd-header-img-panel hover-lift">
            {!! $course->getResponsiveImageHtml('w-full h-full object-cover') !!}
        </div>
        <div class="cd-header-info">
            <h1 class="cd-course-title">{{ $course->title }}</h1>
            <div class="cd-course-desc description">
                {!! $course->description !!}
            </div>
            <div class="cd-meta-row">
                <div class="cd-meta-cell">
                    <div class="cd-meta-num purple">{{ is_numeric($course->duration_weeks) ? $course->duration_weeks . ' Weeks' : $course->duration_weeks }}</div>
                    <div class="cd-meta-lbl">Duration</div>
                </div>
                <div class="cd-meta-cell">
                    <div class="cd-meta-num red">
                        {{ $course->has_certificate ? 'Certificate' : 'Completion' }}
                    </div>
                    <div class="cd-meta-lbl">
                        {{ $course->has_certificate ? 'Completion' : 'Award' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Details Grid ── --}}
    <div class="cd-details fade-in stagger-2">

        {{-- Course Outline --}}
        <div class="cd-outline-panel">
            <h2 class="cd-panel-title purple">Course Outline</h2>
            @if($course->outline && is_array($course->outline))
                <ul>
                    @foreach($course->outline as $index => $item)
                        <li>
                            <span style="flex-shrink:0;width:22px;height:22px;background:linear-gradient(to right,#a22a72,#e31f21);color:#fff;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;">{{ $index + 1 }}</span>
                            <span>{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            @elseif($course->outline)
                <div class="course-outline" style="font-family:var(--font-2);">
                    {!! $course->outline !!}
                </div>
            @else
                <p style="font-family:var(--font-2);font-size:14px;color:var(--text-muted);">Course outline will be provided upon enrollment.</p>
            @endif
        </div>

        {{-- Pricing Panel --}}
        @php
            $packages = $course->getPricingPackages();
            $cur = $packages['currency'];
            $basic = $packages['basic'];
            $premium = $packages['premium'];
        @endphp
        <div class="cd-pricing-panel">
            <h2 class="cd-panel-title red">{{ $packages['single'] ? 'Programme Fees' : 'Course Packages' }}</h2>
            <div id="pricingContent" class="space-y-6" style="font-family:var(--font-2);">

                @if($packages['single'])
                    {{-- Single programme fee (Description / Amount table) --}}
                    <table class="cd-fee-table">
                        <thead>
                            <tr><th>Description</th><th>Amount</th></tr>
                        </thead>
                        <tbody>
                            @php $allInclusive = $basic['registration_fee'] <= 0 && $basic['uniform_fee'] <= 0; @endphp
                            @unless($allInclusive)
                            <tr>
                                <td>Tuition Fee</td>
                                <td>
                                    @if($basic['has_discount'])
                                        <span class="cd-fee-old">{{ $cur->formatPrice($basic['course_fee']) }}</span>
                                    @endif
                                    {{ $cur->formatPrice($basic['effective_course_fee']) }}
                                </td>
                            </tr>
                            @endunless
                            @if($basic['registration_fee'] > 0)
                                <tr><td>Registration Fee</td><td>{{ $cur->formatPrice($basic['registration_fee']) }}</td></tr>
                            @endif
                            @if($basic['uniform_fee'] > 0)
                                <tr><td>Uniform Package</td><td>{{ $cur->formatPrice($basic['uniform_fee']) }}</td></tr>
                            @endif
                            <tr class="cd-fee-total">
                                <td>{{ $allInclusive ? 'Total All-Inclusive Fee' : 'Total Programme Fee' }}</td>
                                <td>
                                    @if($basic['has_discount'])
                                        <span class="cd-fee-old">{{ $cur->formatPrice($basic['original_total']) }}</span>
                                    @endif
                                    {{ $cur->formatPrice($basic['total']) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    @if(!empty($basic['includes']))
                        <div>
                            <h3 class="cd-fee-subtitle">Uniform Package Includes</h3>
                            <ul class="cd-fee-list">
                                @foreach($basic['includes'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($course->pricing_notes)
                        <div class="cd-fee-notes">{!! $course->pricing_notes !!}</div>
                    @endif
                @else
                    {{-- Basic Package --}}
                    <div class="border border-gray-200 rounded-lg p-6 bg-gray-50">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-playfair text-xl font-bold brand-purple">{{ $basic['name'] }}</h3>
                            <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Popular</span>
                        </div>
                        <div class="space-y-3 mb-4">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Course Fee</span>
                                @if($basic['has_discount'])
                                    <div class="text-right">
                                        <span class="line-through text-gray-400 text-sm">{{ $cur->formatPrice($basic['course_fee']) }}</span><br>
                                        <span class="font-semibold text-green-600">{{ $cur->formatPrice($basic['effective_course_fee']) }}</span>
                                    </div>
                                @else
                                    <span class="font-semibold">{{ $cur->formatPrice($basic['course_fee']) }}</span>
                                @endif
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">Registration Package</span>
                                <span class="font-semibold">{{ $cur->formatPrice($basic['registration_fee']) }}</span>
                            </div>
                            @if($basic['uniform_fee'] > 0)
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Uniform Package</span>
                                    <span class="font-semibold">{{ $cur->formatPrice($basic['uniform_fee']) }}</span>
                                </div>
                            @endif
                            <hr class="border-gray-200">
                            <div class="flex justify-between items-center text-lg font-bold">
                                <span>Total</span>
                                <span class="brand-purple">{{ $cur->formatPrice($basic['total']) }}</span>
                            </div>
                        </div>
                        <div class="space-y-2 mb-4">
                            <h4 class="font-semibold text-gray-800">Includes:</h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                @foreach($basic['includes'] as $item)<li>• {{ $item }}</li>@endforeach
                            </ul>
                        </div>
                        @if(!empty($basic['excludes']))
                            <div class="space-y-2">
                                <h4 class="font-semibold text-gray-800">Additional Costs:</h4>
                                <ul class="text-sm text-gray-600 space-y-1">
                                    @foreach($basic['excludes'] as $item)<li>• {{ $item }}</li>@endforeach
                                </ul>
                                @if($basic['note'])<p class="text-xs text-gray-500 italic">{{ $basic['note'] }}</p>@endif
                            </div>
                        @endif
                    </div>

                    {{-- Premium Package --}}
                    @if($premium)
                    <div class="border-2 border-purple-300 rounded-lg p-6 bg-gradient-to-br from-purple-50 to-white relative">
                        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-gradient-brand text-white text-xs font-bold px-4 py-1 rounded-full">BEST VALUE</span>
                        </div>
                        <div class="flex items-center justify-between mb-4 mt-2">
                            <h3 class="font-playfair text-xl font-bold brand-purple">{{ $premium['name'] }}</h3>
                            <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded">All-Inclusive</span>
                        </div>
                        <div class="space-y-3 mb-4">
                            @if($premium['has_discount'])
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Package Fee</span>
                                    <div class="text-right">
                                        <span class="line-through text-gray-400 text-sm">{{ $cur->formatPrice($premium['package_fee']) }}</span><br>
                                        <span class="font-semibold text-green-600">{{ $cur->formatPrice($premium['total']) }}</span>
                                    </div>
                                </div>
                                <div class="bg-green-50 border border-green-200 p-2 rounded">
                                    <p class="text-sm text-green-700 font-medium">💰 You Save {{ $cur->formatPrice($premium['package_fee'] - $premium['total']) }} with this package!</p>
                                </div>
                            @else
                                <div class="flex justify-between items-center text-lg font-bold">
                                    <span>Package Fee</span>
                                    <span class="brand-purple">{{ $cur->formatPrice($premium['total']) }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="space-y-2 mb-4">
                            <h4 class="font-semibold text-gray-800">Everything Included:</h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                @foreach($premium['includes'] as $item)<li>• {{ $item }}</li>@endforeach
                            </ul>
                        </div>
                        <div class="space-y-2">
                            <h4 class="font-semibold text-gray-800">Optional Add-on:</h4>
                            <ul class="text-sm text-gray-600 space-y-1">
                                @foreach($premium['excludes'] as $item)<li>• {{ $item }}</li>@endforeach
                            </ul>
                            @if($premium['note'])<p class="text-xs text-gray-500 italic">{{ $premium['note'] }}</p>@endif
                        </div>
                    </div>
                    @endif
                @endif

                @if($course->has_hostel_option && $packages['hostel_fee'] > 0)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        <h3 class="font-playfair text-lg font-bold text-yellow-800 mb-3">Hostel Accommodation (Optional)</h3>
                        <p class="text-sm text-yellow-700 mb-3">Hostel accommodation is available to students who require it during their training period.</p>
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-yellow-700">{{ $course->hostel_label ?: 'Accommodation Fee' }}</span>
                            <span class="font-bold text-lg text-yellow-800">{{ $cur->formatPrice($packages['hostel_fee']) }}</span>
                        </div>
                        @if($course->hostel_note)
                            <p class="text-sm text-yellow-800"><strong>Please Note:</strong> {{ $course->hostel_note }}</p>
                        @endif
                        <p class="text-xs text-yellow-700 mt-2">You can add hostel accommodation during checkout.</p>
                    </div>
                @endif

                <div class="bg-gray-100 border border-gray-200 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-800 mb-2">Payment Options</h4>
                    <p class="text-sm text-gray-600 mb-2">• Pay in full, or 70% upfront and the balance later</p>
                    <p class="text-sm text-gray-600 mb-2">• {{ \App\Models\SiteSetting::get('balance_payment_terms') }}</p>
                    <p class="text-xs text-gray-500 italic">Payment details and options will be available at checkout</p>
                </div>
            </div>
            <div style="margin-top:20px;padding:16px 18px;background:rgba(162,42,114,.05);border:1px solid rgba(162,42,114,.15);">
                <p style="font-family:var(--font-2);font-size:13px;color:var(--text-mid);">
                    @if($packages['single'])
                        <strong style="color:var(--brand-purple);">Note:</strong> Practical training materials are provided by the Institute.
                    @else
                        <strong style="color:var(--brand-purple);">Tip:</strong> Choose your preferred package at checkout. Both packages include expert training and career support.
                    @endif
                </p>
            </div>
        </div>

    </div>{{-- /.cd-details --}}

    {{-- ── CTA ── --}}
    <div class="cd-cta fade-in stagger-3">
        <h2 class="cd-cta-title">Ready to Transform Your Culinary Career?</h2>
        <p class="cd-cta-sub">
            Join hundreds of successful chefs who have elevated their skills with our comprehensive culinary program. Start your journey towards becoming a professional chef today.
        </p>
        <a href="{{ route('academy.course.checkout', $course->slug) }}" class="cd-cta-btn">
            {{ $packages['single'] ? 'Apply Now' : 'Choose Your Package & Apply Now' }}
        </a>
    </div>

</div>{{-- /.cd-inner --}}
</div>{{-- /.cd-wrap --}}


{{-- ── Related Courses ── --}}
@if(isset($relatedCourses) && $relatedCourses->count() > 0)
<section class="cd-related">
    <div class="cd-related-inner">
        <div class="cd-related-header fade-in stagger-4">
            <h2 class="cd-related-title">Other Courses</h2>
            <p class="cd-related-sub">Explore our other culinary, cake and pastry courses to build your complete skill set.</p>
        </div>
        <div class="cd-related-grid">
            @foreach($relatedCourses as $relatedCourse)
            <div class="cd-related-card hover-lift">
                <div class="cd-related-img-wrap">
                    {!! $relatedCourse->getResponsiveImageHtml('cd-related-img') !!}
                </div>
                <div class="cd-related-body">
                    <div class="cd-related-card-title">{{ $relatedCourse->title }}</div>
                    <div class="cd-related-card-desc">{{ $relatedCourse->short_description ?: Str::limit($relatedCourse->description, 80) }}</div>
                    <div class="cd-related-meta">
                        <span>{{ is_numeric($relatedCourse->duration_weeks) ? $relatedCourse->duration_weeks . ' Weeks' : $relatedCourse->duration_weeks }}</span>
                        @php $relatedPackages = $relatedCourse->getPricingPackages(); @endphp
                        <span class="cd-related-price">{{ $relatedPackages['currency']->formatPrice($relatedPackages['basic']['total']) }}</span>
                    </div>
                    <a href="{{ route('academy.course.details', $relatedCourse->slug) }}" class="cd-related-link">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif


{{-- All original JS untouched --}}
<script>
    async function switchCurrency() {
        const selector = document.getElementById('currencySelector');
        try {
            const response = await fetch('{{ route("currency.switch") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ currency_id: selector.value })
            });
            const data = await response.json();
            if (data.success) { window.location.reload(); }
        } catch (error) { console.error('Error switching currency:', error); }
    }

    const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    document.querySelectorAll('.fade-in').forEach(el => { observer.observe(el); });

    document.querySelectorAll('.hover-lift').forEach(el => {
        el.addEventListener('mouseenter', () => { el.style.transform = 'translateY(-4px)'; });
        el.addEventListener('mouseleave', () => { el.style.transform = 'translateY(0)'; });
    });
</script>

@endsection