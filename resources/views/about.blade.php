@extends('layouts.app')

@section('title', 'El Royalithos | About')

@section('content')

<style>
  /* ── Brand tokens (match homepage) ── */
  :root {
    --brand-purple: #a22a72;
    --brand-red:    #e31f21;
    --brand-grad:   linear-gradient(to right, #a22a72, #e31f21);
    --brand-grad-r: linear-gradient(to right, #e31f21, #a22a72);
    --cream:  #F5F0E8;
    --cream2: #FAF7F2;
    --text-dark: #1a1a1a;
    --text-mid:  #4b4b4b;
    --text-muted:#7a6e69;
    --font-1: 'Inter', sans-serif;
    --font-2: 'Poppins', sans-serif;
    --font-3: 'Playfair Display', serif;
  }

  /* ── Section label (reused from homepage) ── */
  .ab-label {
    display: inline-flex; align-items: center; gap: 12px; margin-bottom: 20px;
  }
  .ab-label-line { width: 32px; height: 1px; background: var(--brand-purple); }
  .ab-label-text {
    font-family: var(--font-1); font-size: 11px;
    letter-spacing: .25em; text-transform: uppercase; color: var(--brand-purple);
  }

  /* ── Scroll reveals ── */
  .ab-reveal {
    opacity: 0; transform: translateY(32px);
    transition: opacity .75s ease, transform .75s ease;
  }
  .ab-reveal.ab-visible { opacity: 1; transform: translateY(0); }
  .ab-d1 { transition-delay: .1s; }
  .ab-d2 { transition-delay: .2s; }
  .ab-d3 { transition-delay: .3s; }
  .ab-d4 { transition-delay: .4s; }

  /* ══════════════════════════════════════
     HERO
  ══════════════════════════════════════ */
  .ab-hero {
    position: relative;
    min-height: 70vh;
    display: flex; align-items: center; justify-content: center;
    overflow: hidden;
    background: url('image/86.jpg') center/cover no-repeat;
  }
  @media (min-width: 1024px) { .ab-hero { min-height: 100vh; } }

  .ab-hero-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(
      to bottom,
      rgba(10,3,6,.55) 0%,
      rgba(10,3,6,.35) 50%,
      rgba(10,3,6,.75) 100%
    );
  }
  .ab-hero-content {
    position: relative; z-index: 2;
    text-align: center; padding: 0 24px;
    max-width: 760px; margin: 0 auto;
  }
  .ab-hero-breadcrumb {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: var(--font-1); font-size: 12px; letter-spacing: .1em;
    color: rgba(255,255,255,.65); margin-bottom: 28px;
  }
  .ab-hero-breadcrumb a { color: rgba(255,255,255,.65); text-decoration: none; transition: color .3s; }
  .ab-hero-breadcrumb a:hover { color: #fff; }
  .ab-hero-breadcrumb-sep { color: rgba(255,255,255,.35); }

  /* Gradient label line above title */
  .ab-hero-eyebrow {
    display: inline-flex; align-items: center; gap: 14px;
    margin-bottom: 22px;
  }
  .ab-hero-eyebrow-line {
    width: 44px; height: 1px;
    background: linear-gradient(to right, #a22a72, #e31f21);
    display: block;
  }
  .ab-hero-eyebrow-text {
    font-family: var(--font-1); font-size: 11px;
    letter-spacing: .28em; text-transform: uppercase;
    color: rgba(255,255,255,.75);
  }

  .ab-hero-title {
    font-family: var(--font-3);
    font-size: clamp(44px, 7vw, 96px);
    font-weight: 400; line-height: .95;
    color: #fff; margin-bottom: 20px;
  }
  .ab-hero-title em { font-style: italic; color: transparent;
    background: var(--brand-grad);
    -webkit-background-clip: text; background-clip: text;
  }
  .ab-hero-subtitle {
    font-family: var(--font-2); font-size: clamp(15px,2vw,20px);
    color: rgba(255,255,255,.82); line-height: 1.6; margin-bottom: 36px;
  }
  .ab-hero-divider {
    display: flex; align-items: center; justify-content: center; gap: 16px;
  }
  .ab-hero-divider-line { width: 56px; height: 1px; background: rgba(255,255,255,.25); }
  .ab-hero-divider-dot {
    width: 10px; height: 10px; border-radius: 50%;
    background: var(--brand-grad);
  }

  /* ══════════════════════════════════════
     WHO WE ARE  (white)
  ══════════════════════════════════════ */
  .ab-who { background: #fff; padding: 100px 48px; }
  .ab-who-inner {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;
  }
  .ab-who-title {
    font-family: var(--font-3); font-size: clamp(28px,3vw,44px);
    font-weight: 400; line-height: 1.15; color: var(--text-dark); margin-bottom: 24px;
  }
  .ab-who-title em { font-style: italic; color: var(--brand-purple); }
  .ab-who-body {
    font-family: var(--font-2); font-size: 15px; line-height: 1.85;
    color: var(--text-muted); margin-bottom: 18px;
  }
  .ab-who-body a { color: var(--brand-purple); text-decoration: underline; }
  .ab-who-img-wrap { position: relative; }
  .ab-who-img-wrap img {
    width: 100%; aspect-ratio: 4/5; object-fit: cover; display: block;
  }
  .ab-who-img-accent {
    position: absolute; bottom: -20px; left: -20px;
    width: 160px; background: var(--brand-grad); padding: 24px;
  }
  .ab-who-img-accent-num {
    font-family: var(--font-3); font-size: 44px; font-weight: 300;
    color: #fff; line-height: 1;
  }
  .ab-who-img-accent-txt {
    font-family: var(--font-1); font-size: 11px; letter-spacing: .12em;
    text-transform: uppercase; color: rgba(255,255,255,.8); margin-top: 4px;
  }
  .ab-who-img-border {
    position: absolute; top: -16px; right: -16px; left: 16px; bottom: 16px;
    border: 1px solid rgba(162,42,114,.25); pointer-events: none;
  }
  @media (max-width: 1023px) {
    .ab-who { padding: 64px 24px; }
    .ab-who-inner { grid-template-columns: 1fr; gap: 48px; }
  }

  /* ══════════════════════════════════════
     MISSION & GOALS  (cream)
  ══════════════════════════════════════ */
  .ab-mg { background: var(--cream); padding: 100px 48px; }
  .ab-mg-inner {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 1px; background: rgba(162,42,114,.12);
  }
  .ab-mg-panel {
    background: var(--cream); padding: 60px 52px;
    transition: background .3s;
  }
  .ab-mg-panel:hover { background: #ede4ea; }
  .ab-mg-icon {
    width: 52px; height: 52px; margin-bottom: 28px;
    background: var(--brand-grad); border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
  }
  .ab-mg-icon svg {
    width: 24px; height: 24px; stroke: #fff; fill: none;
    stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
  }
  .ab-mg-title {
    font-family: var(--font-3); font-size: 28px; font-weight: 600;
    color: var(--text-dark); margin-bottom: 18px;
  }
  .ab-mg-body {
    font-family: var(--font-2); font-size: 14px; line-height: 1.85;
    color: var(--text-muted); margin-bottom: 32px;
  }
  .ab-goal-row {
    padding: 18px 0; border-top: 1px solid rgba(162,42,114,.1);
    display: flex; gap: 16px; align-items: flex-start;
  }
  .ab-goal-num {
    font-family: var(--font-3); font-size: 28px; font-weight: 300;
    color: rgba(162,42,114,.2); line-height: 1; flex-shrink: 0; width: 32px;
  }
  .ab-goal-title {
    font-family: var(--font-3); font-size: 16px; font-weight: 600;
    color: var(--text-dark); margin-bottom: 8px;
  }
  .ab-goal-list {
    list-style: none; padding: 0; margin: 0;
  }
  .ab-goal-list li {
    font-family: var(--font-2); font-size: 13px; line-height: 1.65;
    color: var(--text-muted); padding: 3px 0;
    padding-left: 14px; position: relative;
  }
  .ab-goal-list li::before {
    content: ''; position: absolute; left: 0; top: 10px;
    width: 5px; height: 1px; background: var(--brand-purple);
  }
  @media (max-width: 1023px) {
    .ab-mg { padding: 64px 24px; }
    .ab-mg-inner { grid-template-columns: 1fr; }
    .ab-mg-panel { padding: 40px 28px; }
  }

  /* ══════════════════════════════════════
     TRAINING OPTIONS  (white, 2-col grid)
  ══════════════════════════════════════ */
  .ab-training { background: #fff; padding: 100px 48px; }
  .ab-training-inner {
    max-width: 1200px; margin: 0 auto;
  }
  .ab-training-header {
    max-width: 640px; margin: 0 auto 56px; text-align: center;
  }
  .ab-training-title {
    font-family: var(--font-3); font-size: clamp(28px,3vw,44px);
    font-weight: 400; color: var(--text-dark); margin-bottom: 14px;
  }
  .ab-training-sub {
    font-family: var(--font-2); font-size: 15px; line-height: 1.7; color: var(--text-muted);
  }
  .ab-training-grid {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 1px; background: rgba(162,42,114,.12);
  }
  .ab-training-card {
    background: var(--cream); padding: 52px 48px;
    transition: background .3s;
  }
  .ab-training-card:hover { background: #ede4ea; }
  .ab-training-card-icon {
    width: 52px; height: 52px; margin-bottom: 28px;
    background: var(--brand-grad); border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
  }
  .ab-training-card-icon svg {
    width: 24px; height: 24px; stroke: #fff; fill: none;
    stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
  }
  .ab-training-card-title {
    font-family: var(--font-3); font-size: 26px; font-weight: 600;
    color: var(--text-dark); margin-bottom: 16px;
  }
  .ab-training-card-body {
    font-family: var(--font-2); font-size: 14px; line-height: 1.85;
    color: var(--text-muted); margin-bottom: 28px;
  }
  .ab-training-feat {
    display: flex; align-items: center; gap: 12px;
    padding: 10px 0; border-top: 1px solid rgba(162,42,114,.1);
    font-family: var(--font-2); font-size: 13px; color: var(--text-mid);
  }
  .ab-training-feat-dot {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--brand-grad); flex-shrink: 0;
    background: var(--brand-purple);
  }
  @media (max-width: 767px) {
    .ab-training { padding: 64px 24px; }
    .ab-training-grid { grid-template-columns: 1fr; }
    .ab-training-card { padding: 36px 28px; }
  }

  /* ══════════════════════════════════════
     CEO  (cream)
  ══════════════════════════════════════ */
  .ab-ceo { background: var(--cream); padding: 100px 48px; }
  .ab-ceo-inner {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 1px; background: rgba(162,42,114,.12);
  }
  .ab-ceo-img-panel { position: relative; min-height: 560px; overflow: hidden; }
  .ab-ceo-img-panel img {
    width: 100%; height: 100%; object-fit: cover; object-position: top;
    display: block; filter: saturate(.85); transition: filter .5s;
  }
  .ab-ceo-img-panel:hover img { filter: saturate(1); }
  .ab-ceo-img-caption {
    position: absolute; bottom: 0; left: 0; right: 0;
    background: linear-gradient(to top, rgba(10,3,6,.8), transparent);
    padding: 32px 28px 24px;
  }
  .ab-ceo-img-name {
    font-family: var(--font-3); font-size: 22px; font-weight: 600; color: #fff;
  }
  .ab-ceo-img-role {
    font-family: var(--font-1); font-size: 11px; letter-spacing: .15em;
    text-transform: uppercase; color: rgba(255,255,255,.7); margin-top: 4px;
  }
  .ab-ceo-content { background: var(--cream); padding: 60px 52px; }
  .ab-ceo-title {
    font-family: var(--font-3); font-size: clamp(24px,2.5vw,36px);
    font-weight: 400; color: var(--text-dark); margin-bottom: 24px; line-height: 1.2;
  }
  .ab-ceo-title em { font-style: italic; color: var(--brand-purple); }
  .ab-ceo-body {
    font-family: var(--font-2); font-size: 14px; line-height: 1.85;
    color: var(--text-muted); margin-bottom: 18px;
  }
  .ab-ceo-badges { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 28px; }
  .ab-ceo-badge {
    font-family: var(--font-1); font-size: 11px; font-weight: 500;
    letter-spacing: .12em; text-transform: uppercase;
    background: var(--brand-grad); color: #fff;
    padding: 8px 18px;
  }
  @media (max-width: 1023px) {
    .ab-ceo { padding: 64px 24px; }
    .ab-ceo-inner { grid-template-columns: 1fr; }
    .ab-ceo-img-panel { min-height: 400px; }
    .ab-ceo-content { padding: 40px 28px; }
  }

  /* ══════════════════════════════════════
     INSTRUCTORS  (white)
  ══════════════════════════════════════ */
  .ab-team { background: #fff; padding: 100px 48px; }
  .ab-team-inner { max-width: 1200px; margin: 0 auto; }
  .ab-team-header { max-width: 640px; margin: 0 auto 56px; text-align: center; }
  .ab-team-title {
    font-family: var(--font-3); font-size: clamp(28px,3vw,44px);
    font-weight: 400; color: var(--text-dark); margin-bottom: 14px;
  }
  .ab-team-sub { font-family: var(--font-2); font-size: 15px; line-height: 1.7; color: var(--text-muted); }
  .ab-team-grid {
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 1px; background: rgba(162,42,114,.1);
    margin-bottom: 40px;
  }
  .ab-team-card {
    background: #fff; overflow: hidden;
    transition: background .3s; cursor: default;
  }
  .ab-team-card:hover { background: #fdf5f9; }
  .ab-team-img-wrap { overflow: hidden; position: relative; }
  .ab-team-img {
    width: 100%; height: 260px; object-fit: cover; object-position: top;
    filter: saturate(.85); transition: filter .45s, transform .45s;
    display: block;
  }
  .ab-team-card:hover .ab-team-img { filter: saturate(1); transform: scale(1.04); }
  .ab-team-card-body {
    padding: 20px 22px 24px;
    border-top: 2px solid transparent; transition: border-color .3s;
  }
  .ab-team-card:hover .ab-team-card-body { border-top-color: var(--brand-purple); }
  .ab-team-card-name {
    font-family: var(--font-3); font-size: 18px; font-weight: 600;
    color: var(--text-dark); margin-bottom: 5px;
  }
  .ab-team-card-role {
    font-family: var(--font-1); font-size: 12px; letter-spacing: .08em;
    text-transform: uppercase; color: var(--brand-purple);
  }
  .ab-team-toggle {
    display: block; margin: 0 auto;
    font-family: var(--font-1); font-size: 11px; font-weight: 500;
    letter-spacing: .18em; text-transform: uppercase;
    color: var(--brand-purple); background: none;
    border: 1px solid rgba(162,42,114,.35);
    padding: 14px 32px; cursor: pointer;
    transition: all .3s;
  }
  .ab-team-toggle:hover { background: var(--brand-purple); color: #fff; }
  @media (max-width: 1023px) {
    .ab-team { padding: 64px 24px; }
    .ab-team-grid { grid-template-columns: repeat(2,1fr); }
  }
  @media (max-width: 639px) {
    .ab-team-grid { grid-template-columns: 1fr; }
  }

  /* ══════════════════════════════════════
     OTHER STAFF  (cream)
  ══════════════════════════════════════ */
  .ab-staff { background: var(--cream); padding: 100px 48px; }
  .ab-staff-inner { max-width: 1200px; margin: 0 auto; }
  .ab-staff-grid {
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 1px; background: rgba(162,42,114,.1);
    margin-top: 56px;
  }
  .ab-staff-card {
    background: var(--cream); overflow: hidden; transition: background .3s;
  }
  .ab-staff-card:hover { background: #ede4ea; }
  .ab-staff-img {
    width: 100%; height: 240px; object-fit: cover; object-position: top;
    filter: saturate(.85); transition: filter .45s, transform .45s; display: block;
  }
  .ab-staff-card:hover .ab-staff-img { filter: saturate(1); transform: scale(1.04); }
  .ab-staff-img-wrap { overflow: hidden; }
  .ab-staff-card-body {
    padding: 18px 22px 22px;
    border-top: 2px solid transparent; transition: border-color .3s;
  }
  .ab-staff-card:hover .ab-staff-card-body { border-top-color: var(--brand-purple); }
  .ab-staff-name {
    font-family: var(--font-3); font-size: 18px; font-weight: 600;
    color: var(--text-dark); margin-bottom: 4px;
  }
  .ab-staff-role {
    font-family: var(--font-1); font-size: 12px; letter-spacing: .08em;
    text-transform: uppercase; color: var(--brand-purple);
  }
  @media (max-width: 1023px) {
    .ab-staff { padding: 64px 24px; }
    .ab-staff-grid { grid-template-columns: repeat(2,1fr); }
  }
  @media (max-width: 639px) {
    .ab-staff-grid { grid-template-columns: 1fr; }
  }

  /* ══════════════════════════════════════
     ENROLMENT BANNER  (brand gradient)
  ══════════════════════════════════════ */
  .ab-cta {
    background: var(--brand-grad); padding: 100px 48px; text-align: center;
    position: relative; overflow: hidden;
  }
  .ab-cta::before {
    content: 'EL ROYALITHOS';
    position: absolute; font-family: var(--font-3); font-size: 160px;
    font-weight: 600; color: rgba(255,255,255,.05);
    top: 50%; left: 50%; transform: translate(-50%,-50%);
    white-space: nowrap; pointer-events: none;
  }
  .ab-cta-title {
    font-family: var(--font-3); font-size: clamp(32px,4vw,60px);
    font-weight: 400; color: #fff; margin-bottom: 18px;
    line-height: 1.1; position: relative; z-index: 1;
  }
  .ab-cta-title em { font-style: italic; }
  .ab-cta-sub {
    font-family: var(--font-2); font-size: 16px; line-height: 1.7;
    color: rgba(255,255,255,.82); max-width: 540px; margin: 0 auto 36px;
    position: relative; z-index: 1;
  }
  .ab-cta-btn {
    display: inline-block; background: #fff; color: var(--brand-purple);
    font-family: var(--font-2); font-size: 13px; font-weight: 600;
    letter-spacing: .12em; text-transform: uppercase;
    padding: 18px 48px; text-decoration: none;
    transition: opacity .3s; position: relative; z-index: 1;
  }
  .ab-cta-btn:hover { opacity: .9; }

  /* ══════════════════════════════════════
     FAQ  (white)
  ══════════════════════════════════════ */
  .ab-faq { background: #fff; padding: 100px 48px; }
  .ab-faq-inner { max-width: 800px; margin: 0 auto; }
  .ab-faq-header { text-align: center; margin-bottom: 56px; }
  .ab-faq-title {
    font-family: var(--font-3); font-size: clamp(28px,3vw,44px);
    font-weight: 400; color: var(--text-dark); margin-bottom: 14px;
  }
  .ab-faq-sub { font-family: var(--font-2); font-size: 15px; color: var(--text-muted); }
  .ab-faq-item {
    border-top: 1px solid rgba(162,42,114,.12);
  }
  .ab-faq-item:last-child { border-bottom: 1px solid rgba(162,42,114,.12); }
  .ab-faq-trigger {
    width: 100%; background: none; border: none; cursor: pointer;
    display: flex; align-items: center; justify-content: space-between;
    padding: 22px 0; text-align: left; gap: 20px;
    transition: color .3s;
  }
  .ab-faq-trigger:hover .ab-faq-q { color: var(--brand-purple); }
  .ab-faq-q {
    font-family: var(--font-3); font-size: 18px; font-weight: 600;
    color: var(--text-dark); transition: color .3s;
  }
  .ab-faq-icon {
    width: 32px; height: 32px; flex-shrink: 0;
    border: 1px solid rgba(162,42,114,.3);
    display: flex; align-items: center; justify-content: center;
    color: var(--brand-purple); font-size: 18px; line-height: 1;
    transition: all .3s; font-family: var(--font-1);
  }
  .ab-faq-item.ab-faq-open .ab-faq-icon {
    background: var(--brand-purple); color: #fff; border-color: var(--brand-purple);
  }
  .ab-faq-body {
    max-height: 0; overflow: hidden;
    transition: max-height .35s ease, padding .35s ease;
  }
  .ab-faq-item.ab-faq-open .ab-faq-body { max-height: 400px; }
  .ab-faq-ans {
    font-family: var(--font-2); font-size: 14px; line-height: 1.8;
    color: var(--text-muted); padding-bottom: 22px;
  }
  @media (max-width: 767px) {
    .ab-faq { padding: 64px 24px; }
  }
</style>


{{-- ══════════════════════════════════════
     HERO
══════════════════════════════════════ --}}
<section class="ab-hero">
    <div class="ab-hero-overlay"></div>
    <div class="ab-hero-content">
        <nav class="ab-hero-breadcrumb" aria-label="Breadcrumb">
            <a href="/">Home</a>
            <span class="ab-hero-breadcrumb-sep">›</span>
            <span style="color:#fff;">About</span>
        </nav>
        <div class="ab-hero-eyebrow">
            <span class="ab-hero-eyebrow-line"></span>
            <span class="ab-hero-eyebrow-text">Est. 2002 · Lagos, Nigeria</span>
            <span class="ab-hero-eyebrow-line"></span>
        </div>
        <h1 class="ab-hero-title">
            About<br><em>El Royalithos</em>
        </h1>
        <p class="ab-hero-subtitle">Defined by Purpose, Powered by Passion</p>
        <div class="ab-hero-divider">
            <div class="ab-hero-divider-line"></div>
            <div class="ab-hero-divider-dot"></div>
            <div class="ab-hero-divider-line"></div>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════
     WHO WE ARE
══════════════════════════════════════ --}}
<section class="ab-who">
    <div class="ab-who-inner">
        <div class="ab-reveal">
            <div class="ab-label">
                <div class="ab-label-line"></div>
                <span class="ab-label-text">Who We Are</span>
            </div>
            <h2 class="ab-who-title">
                Premier Culinary School<br><em>In Lagos</em>
            </h2>
            <p class="ab-who-body">
                Driven by a commitment to culinary excellence, <a href="{{ url('/') }}">EL Royalithos Catering Institute</a> stands as Lagos's leading hub for <a href="{{ url('/academy') }}">aspiring chefs, bakers, and culinary enthusiasts</a>. For more than twenty years, we have been instrumental in shaping Nigeria's culinary scene, turning aspirations into delectable outcomes.
            </p>
            <p class="ab-who-body">
                What sets us apart is our unique blend of practical, hands-on training in culinary arts and cake making, which integrates rich Nigerian and international culinary traditions. We believe exceptional cooking and baking arise from a deep understanding of ingredients, mastery of techniques, and a heartfelt approach to creation.
            </p>
            <p class="ab-who-body">
                Equipped with state-of-the-art kitchens and guided by seasoned instructors with experience in top-tier Nigerian and international restaurants and bakeries, we provide an atmosphere where creativity meets professionalism — where every student uncovers their culinary identity and realises their culinary dreams.
            </p>
        </div>
        <div class="ab-who-img-wrap ab-reveal ab-d2">
            <div class="ab-who-img-border"></div>
            <img src="{{ asset('image/corimage2.jpg') }}" alt="EL Royalithos Catering Institute" loading="lazy">
            <div class="ab-who-img-accent">
                <div class="ab-who-img-accent-num">23+</div>
                <div class="ab-who-img-accent-txt">Years of Excellence</div>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════
     MISSION & GOALS
══════════════════════════════════════ --}}
<section class="ab-mg">
    <div style="max-width:1200px; margin:0 auto 56px; text-align:center;" class="ab-reveal">
        <div class="ab-label" style="justify-content:center;">
            <div class="ab-label-line"></div>
            <span class="ab-label-text">Our Purpose</span>
            <div class="ab-label-line"></div>
        </div>
        <h2 style="font-family:var(--font-3); font-size:clamp(28px,3vw,44px); font-weight:400; color:var(--text-dark);">
            Mission &amp; <em style="font-style:italic; color:var(--brand-purple);">Goals</em>
        </h2>
    </div>

    <div class="ab-mg-inner">
        {{-- Mission --}}
        <div class="ab-mg-panel ab-reveal">
            <div class="ab-mg-icon">
                <svg viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h3 class="ab-mg-title">Our Mission</h3>
            <p class="ab-mg-body">
                To empower individuals with world-class culinary and cake making skills, fostering creativity, excellence, and innovation in the kitchen. We preserve the rich heritage of Nigerian and international cuisine while transforming dreams into sweet and savory realities. By providing hands-on training, nurturing talent, and promoting excellence, we strive to create culinary leaders who will elevate the food industry across Africa and beyond.
            </p>
        </div>

        {{-- Goals --}}
        <div class="ab-mg-panel ab-reveal ab-d2">
            <div class="ab-mg-icon">
                <svg viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="ab-mg-title">Our Goals</h3>
            <p class="ab-mg-body">
                To be recognised as Africa's leading culinary and cake making institution, producing graduates who become successful entrepreneurs, professional chefs, pastry chefs, and culinary innovators.
            </p>

            <div class="ab-goal-row">
                <div class="ab-goal-num">01</div>
                <div>
                    <div class="ab-goal-title">Culinary &amp; Cake Making Excellence</div>
                    <ul class="ab-goal-list">
                        <li>Equip students with comprehensive skills in cooking, baking, and cake making</li>
                        <li>Foster creativity, innovation, and attention to detail in food presentation</li>
                        <li>Encourage experimentation with new ingredients, techniques, and cuisines</li>
                    </ul>
                </div>
            </div>
            <div class="ab-goal-row">
                <div class="ab-goal-num">02</div>
                <div>
                    <div class="ab-goal-title">Culinary &amp; Cake Design Expertise</div>
                    <ul class="ab-goal-list">
                        <li>Specialised training in food service management, catering operations, and cake design</li>
                        <li>Skills in menu planning, client relations, event design, and cake decorating</li>
                    </ul>
                </div>
            </div>
            <div class="ab-goal-row">
                <div class="ab-goal-num">03</div>
                <div>
                    <div class="ab-goal-title">Industry Readiness &amp; Career Success</div>
                    <ul class="ab-goal-list">
                        <li>Industry-relevant curriculum and hands-on experience</li>
                        <li>Internships, mentorship, and industry connections</li>
                    </ul>
                </div>
            </div>
            <div class="ab-goal-row">
                <div class="ab-goal-num">04</div>
                <div>
                    <div class="ab-goal-title">Creativity &amp; Continuous Improvement</div>
                    <ul class="ab-goal-list">
                        <li>Encourage innovation in culinary arts, cake making, and catering</li>
                        <li>Stay updated on industry trends, techniques, and technologies</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════
     TRAINING OPTIONS
══════════════════════════════════════ --}}
<section class="ab-training">
    <div class="ab-training-inner">
        <div class="ab-training-header ab-reveal">
            <div class="ab-label" style="justify-content:center;">
                <div class="ab-label-line"></div>
                <span class="ab-label-text">How We Teach</span>
                <div class="ab-label-line"></div>
            </div>
            <h2 class="ab-training-title">Training Options</h2>
            <p class="ab-training-sub">Choose the learning style that fits your lifestyle and career goals.</p>
        </div>

        <div class="ab-training-grid">
            {{-- Physical --}}
            <div class="ab-training-card ab-reveal">
                <div class="ab-training-card-icon">
                    <svg viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div class="ab-training-card-title">Physical Training</div>
                <p class="ab-training-card-body">
                    Immerse yourself in our fully equipped kitchen facilities with hands-on training from expert instructors. Experience real-time feedback, collaborative learning, and access to professional-grade equipment.
                </p>
                <div class="ab-training-feat"><span class="ab-training-feat-dot"></span> State-of-the-art kitchen facilities</div>
                <div class="ab-training-feat"><span class="ab-training-feat-dot"></span> Direct instructor guidance &amp; feedback</div>
                <div class="ab-training-feat"><span class="ab-training-feat-dot"></span> Networking with fellow students</div>
            </div>

            {{-- Online --}}
            <div class="ab-training-card ab-reveal ab-d2">
                <div class="ab-training-card-icon">
                    <svg viewBox="0 0 24 24"><path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div class="ab-training-card-title">Online Training</div>
                <p class="ab-training-card-body">
                    Learn at your own pace with our comprehensive online courses. Perfect for busy professionals and those who prefer flexible scheduling while still receiving quality culinary education.
                </p>
                <div class="ab-training-feat"><span class="ab-training-feat-dot"></span> Flexible learning schedule</div>
                <div class="ab-training-feat"><span class="ab-training-feat-dot"></span> HD video demonstrations</div>
                <div class="ab-training-feat"><span class="ab-training-feat-dot"></span> 24/7 access to all materials</div>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════
     MEET THE CEO
══════════════════════════════════════ --}}
<section class="ab-ceo">
    <div style="max-width:1200px; margin:0 auto 56px; text-align:center;" class="ab-reveal">
        <div class="ab-label" style="justify-content:center;">
            <div class="ab-label-line"></div>
            <span class="ab-label-text">Leadership</span>
            <div class="ab-label-line"></div>
        </div>
        <h2 style="font-family:var(--font-3); font-size:clamp(28px,3vw,44px); font-weight:400; color:var(--text-dark);">
            Meet the <em style="font-style:italic; color:var(--brand-purple);">CEO</em>
        </h2>
    </div>

    <div class="ab-ceo-inner">
        <div class="ab-ceo-img-panel ab-reveal">
            <img src="{{ asset('image/TM13.webp') }}" alt="Kemi Oluboro - CEO & Founder">
            <div class="ab-ceo-img-caption">
                <div class="ab-ceo-img-name">Kemi Oluboro</div>
                <div class="ab-ceo-img-role">CEO &amp; Founder</div>
            </div>
        </div>
        <div class="ab-ceo-content ab-reveal ab-d2">
            <div class="ab-label"><div class="ab-label-line"></div><span class="ab-label-text">Founder's Story</span></div>
            <h3 class="ab-ceo-title">Culinary Excellence <em>Personified</em></h3>
            <p class="ab-ceo-body">
                With over 25+ years of culinary expertise, Kemi Oluboro stands as a beacon of inspiration in Nigeria's culinary landscape. Her journey began in her grandmother's kitchen in Ibadan, where she first discovered her passion for transforming simple ingredients into extraordinary dishes. Driven by this passion, she pursued formal training and sought mentorship under seasoned chefs, honing her skills through intensive culinary programs and hands-on experience.
            </p>
            <p class="ab-ceo-body">
                Kemi's dedication to excellence earned her the prestigious Maggi Cooking Award, recognising her innovative approach to Nigerian cuisine and her ability to blend traditional flavours with contemporary techniques.
            </p>
            <p class="ab-ceo-body">
                Under her leadership, EL Royalithos has produced numerous success stories — students who have gone on to establish thriving restaurants, catering businesses, and food enterprises across West Africa. Her mentorship extends beyond technical skills, instilling entrepreneurial spirit and business acumen in every graduate.
            </p>
            <div class="ab-ceo-badges">
                <span class="ab-ceo-badge">Maggi Award Winner</span>
                <span class="ab-ceo-badge">25+ Years Experience</span>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════
     CHEF INSTRUCTORS
══════════════════════════════════════ --}}
<section class="ab-team">
    <div class="ab-team-inner">
        <div class="ab-team-header ab-reveal">
            <div class="ab-label" style="justify-content:center;">
                <div class="ab-label-line"></div>
                <span class="ab-label-text">Our Instructors</span>
                <div class="ab-label-line"></div>
            </div>
            <h2 class="ab-team-title">Meet the Chef <em style="font-style:italic; color:var(--brand-purple);">Instructors</em></h2>
            <p class="ab-team-sub">Our team of experienced culinary professionals brings diverse expertise and passion to every class.</p>
        </div>

        <div class="ab-team-grid" id="instructors-container"></div>

        <div style="text-align:center; margin-top:40px;">
            <button id="toggle-instructors" class="ab-team-toggle">See More Instructors</button>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════
     OTHER STAFF
══════════════════════════════════════ --}}
<section class="ab-staff">
    <div class="ab-staff-inner">
        <div class="ab-reveal" style="text-align:center;">
            <div class="ab-label" style="justify-content:center;">
                <div class="ab-label-line"></div>
                <span class="ab-label-text">Our Team</span>
                <div class="ab-label-line"></div>
            </div>
            <h2 style="font-family:var(--font-3); font-size:clamp(28px,3vw,44px); font-weight:400; color:var(--text-dark); margin-bottom:14px;">
                Meet Other <em style="font-style:italic; color:var(--brand-purple);">Staff Members</em>
            </h2>
            <p style="font-family:var(--font-2); font-size:15px; color:var(--text-muted); max-width:540px; margin:0 auto;">
                Our dedicated support team ensures every aspect of your culinary journey is exceptional.
            </p>
        </div>
        <div class="ab-staff-grid" id="staff-container"></div>
    </div>
</section>


{{-- ══════════════════════════════════════
     ENROLMENT BANNER
══════════════════════════════════════ --}}
<section class="ab-cta">
    <p style="font-family:var(--font-1); font-size:11px; letter-spacing:.25em; text-transform:uppercase; color:rgba(255,255,255,.65); margin-bottom:16px; position:relative; z-index:1;">Take the First Step</p>
    <h2 class="ab-cta-title">Ready to Take Your<br><em>Culinary Dreams</em> to Reality?</h2>
    <p class="ab-cta-sub">Join thousands of successful graduates who transformed their passion for cooking into thriving careers.</p>
    <a class="ab-cta-btn" href="{{ url('/academy') }}">Enrol Now</a>
</section>


{{-- ══════════════════════════════════════
     FAQ
══════════════════════════════════════ --}}
<section class="ab-faq">
    <div class="ab-faq-inner">
        <div class="ab-faq-header ab-reveal">
            <div class="ab-label" style="justify-content:center;">
                <div class="ab-label-line"></div>
                <span class="ab-label-text">FAQs</span>
                <div class="ab-label-line"></div>
            </div>
            <h2 class="ab-faq-title">Frequently Asked <em style="font-style:italic; color:var(--brand-purple);">Questions</em></h2>
            <p class="ab-faq-sub">Get answers to the most common questions about our programs.</p>
        </div>

        <div class="ab-reveal">
            <div class="ab-faq-item">
                <button class="ab-faq-trigger" aria-expanded="false">
                    <span class="ab-faq-q">What are the admission requirements?</span>
                    <span class="ab-faq-icon">+</span>
                </button>
                <div class="ab-faq-body">
                    <p class="ab-faq-ans">Our programs are open to anyone with a passion for cooking. No prior culinary experience is required for our foundation courses. However, you must be at least 16 years old and have completed basic education.</p>
                </div>
            </div>
            <div class="ab-faq-item">
                <button class="ab-faq-trigger" aria-expanded="false">
                    <span class="ab-faq-q">How long are the courses?</span>
                    <span class="ab-faq-icon">+</span>
                </button>
                <div class="ab-faq-body">
                    <p class="ab-faq-ans">Course duration varies depending on the program. Our certificate programs range from 10 weeks to 22 weeks. Online courses offer flexible pacing and can be completed at your own speed.</p>
                </div>
            </div>
            <div class="ab-faq-item">
                <button class="ab-faq-trigger" aria-expanded="false">
                    <span class="ab-faq-q">What equipment do I need for online courses?</span>
                    <span class="ab-faq-icon">+</span>
                </button>
                <div class="ab-faq-body">
                    <p class="ab-faq-ans">For online courses, you'll need basic kitchen equipment including knives, cutting boards, pots, and pans. We provide a detailed equipment list upon enrollment and offer equipment packages at discounted rates for students.</p>
                </div>
            </div>
            <div class="ab-faq-item">
                <button class="ab-faq-trigger" aria-expanded="false">
                    <span class="ab-faq-q">Are there payment plans available?</span>
                    <span class="ab-faq-icon">+</span>
                </button>
                <div class="ab-faq-body">
                    <p class="ab-faq-ans">Yes, we offer flexible payment plans to make our courses accessible to everyone. You can choose to pay 70% upfront and settle the remaining balance one month after registration.</p>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ══════════════════════════════════════
     JS
══════════════════════════════════════ --}}
<script>
(function () {

  /* ── Scroll reveals ── */
  var els = document.querySelectorAll('.ab-reveal');
  if ('IntersectionObserver' in window) {
    var ro = new IntersectionObserver(function(entries){
      entries.forEach(function(e){ if (e.isIntersecting) e.target.classList.add('ab-visible'); });
    }, { threshold: 0.1 });
    els.forEach(function(el){ ro.observe(el); });
  } else {
    els.forEach(function(el){ el.classList.add('ab-visible'); });
  }

  /* ── Instructor / Staff data ── */
  var chefInstructors = [
    { name: "Chef John",     position: "Pastry Instructor",                        image: "image/TM11.webp" },
    { name: "Chef Tade",     position: "African Cuisine Instructor",                image: "image/TM12 (1).webp" },
    { name: "Chef Tife",     position: "Continental/African Cuisine Instructor",    image: "image/TM3.webp" },
    { name: "Chef Bose",     position: "Cake Making Instructor",                   image: "image/TM6.webp" },
    { name: "Chef Blessing", position: "Pastry/African Cuisine Instructor",        image: "image/TM7.jpg" },
    { name: "Chef Effy",     position: "Cake-Making & Sugarcraft Instructor",      image: "image/TM8.jpg" },
    { name: "Chef Paul",     position: "Continental Cuisine Instructor",            image: "image/TM1.jpg" }
  ];
  var otherStaff = [
    { name: "Chef Belinda", position: "Culinary Advisor",    image: "image/TM10.jpg" },
    { name: "Chef Anwuli",  position: "Culinary Supervisor", image: "image/TM4.jpg" },
    { name: "Benjamin",     position: "Media Personnel",     image: "image/TM9.jpg" },
    { name: "Mrs Obot",     position: "Sanitation Officer",  image: "image/TM5.jpg" }
  ];
  var showingAll = false;

  function cardHTML(p) {
    return '<div class="ab-team-card">' +
      '<div class="ab-team-img-wrap"><img class="ab-team-img" src="' + p.image + '" alt="' + p.name + '" loading="lazy"></div>' +
      '<div class="ab-team-card-body"><div class="ab-team-card-name">' + p.name + '</div><div class="ab-team-card-role">' + p.position + '</div></div>' +
      '</div>';
  }
  function staffCardHTML(p) {
    return '<div class="ab-staff-card">' +
      '<div class="ab-staff-img-wrap"><img class="ab-staff-img" src="' + p.image + '" alt="' + p.name + '" loading="lazy"></div>' +
      '<div class="ab-staff-card-body"><div class="ab-staff-name">' + p.name + '</div><div class="ab-staff-role">' + p.position + '</div></div>' +
      '</div>';
  }

  function renderInstructors() {
    var list = showingAll ? chefInstructors : chefInstructors.slice(0, 4);
    document.getElementById('instructors-container').innerHTML = list.map(cardHTML).join('');
  }
  function renderStaff() {
    document.getElementById('staff-container').innerHTML = otherStaff.map(staffCardHTML).join('');
  }

  document.addEventListener('DOMContentLoaded', function () {
    renderInstructors();
    renderStaff();

    document.getElementById('toggle-instructors').addEventListener('click', function () {
      showingAll = !showingAll;
      renderInstructors();
      this.textContent = showingAll ? 'See Less' : 'See More Instructors';
    });

    /* ── FAQ ── */
    document.querySelectorAll('.ab-faq-trigger').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var item = btn.closest('.ab-faq-item');
        var isOpen = item.classList.contains('ab-faq-open');
        document.querySelectorAll('.ab-faq-item').forEach(function (i) {
          i.classList.remove('ab-faq-open');
          i.querySelector('.ab-faq-trigger').setAttribute('aria-expanded', 'false');
          i.querySelector('.ab-faq-icon').textContent = '+';
        });
        if (!isOpen) {
          item.classList.add('ab-faq-open');
          btn.setAttribute('aria-expanded', 'true');
          item.querySelector('.ab-faq-icon').textContent = '−';
        }
      });
    });
  });

})();
</script>

@endsection