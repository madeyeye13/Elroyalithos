@extends('layouts.app')

@section('title', 'El Royalithos | Culinary School in Lagos & Online Courses')

@section('content')

<style>
  /* ── Brand tokens ── */
  :root {
    --brand-purple: #a22a72;
    --brand-red:    #e31f21;
    --brand-grad:   linear-gradient(to right, #a22a72, #e31f21);
    --brand-grad-r: linear-gradient(to right, #e31f21, #a22a72);
    --cream:  #F5F0E8;
    --cream2: #FAF7F2;
    --light:  #f9f5f7;
    --gray-soft: #f3f4f6;
    --text-dark: #1a1a1a;
    --text-mid:  #4b4b4b;
    --text-muted:#7a6e69;
    --font-1: 'Inter', sans-serif;
    --font-2: 'Poppins', sans-serif;
    --font-3: 'Playfair Display', serif;
  }

  /* ──────────────────────────────────────────
     MARQUEE STRIP
  ────────────────────────────────────────── */
  .er-marquee {
    background: var(--brand-grad);
    padding: 13px 0;
    overflow: hidden;
  }
  .er-marquee-track {
    display: flex;
    gap: 44px;
    animation: erMarquee 22s linear infinite;
    white-space: nowrap;
  }
  .er-marquee-item {
    display: inline-flex;
    align-items: center;
    gap: 18px;
    font-family: var(--font-1);
    font-size: 11px;
    font-weight: 500;
    letter-spacing: .2em;
    text-transform: uppercase;
    color: #fff;
    flex-shrink: 0;
  }
  .er-marquee-dot {
    width: 4px; height: 4px;
    background: rgba(255,255,255,.5);
    border-radius: 50%; flex-shrink: 0;
  }
  @keyframes erMarquee {
    from { transform: translateX(0); }
    to   { transform: translateX(-50%); }
  }

  /* ──────────────────────────────────────────
     FEATURES BAR  (white bg)
  ────────────────────────────────────────── */
  .er-features {
    background: #fff;
    border-top: 1px solid #f0e8ec;
    border-bottom: 1px solid #f0e8ec;
    padding: 56px 48px;
  }
  .er-features-grid {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 1px; background: #f0e8ec;
  }
  .er-feature {
    background: #fff; padding: 40px 32px;
    display: flex; flex-direction: column; gap: 14px;
    transition: background .3s;
  }
  .er-feature:hover { background: #fdf5f9; }
  .er-feature-icon { width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; }
  .er-feature-icon svg {
    width: 24px; height: 24px;
    stroke: var(--brand-purple);
    fill: none; stroke-width: 1.5;
    stroke-linecap: round; stroke-linejoin: round;
  }
  .er-feature-title {
    font-family: var(--font-3); font-size: 20px;
    font-weight: 600; color: var(--text-dark);
  }
  .er-feature-desc {
    font-family: var(--font-2); font-size: 13px;
    line-height: 1.7; color: var(--text-muted);
  }

  /* ──────────────────────────────────────────
     SECTION LABEL HELPER
  ────────────────────────────────────────── */
  .er-label {
    display: inline-flex; align-items: center; gap: 12px; margin-bottom: 20px;
  }
  .er-label-line { width: 32px; height: 1px; background: var(--brand-purple); }
  .er-label-text {
    font-family: var(--font-1); font-size: 11px;
    letter-spacing: .25em; text-transform: uppercase;
    color: var(--brand-purple);
  }

  /* ──────────────────────────────────────────
     ABOUT  (white bg, existing markup reused)
  ────────────────────────────────────────── */
  .er-about-wrap { background: #fff; }

  /* ──────────────────────────────────────────
     HERO  — redesigned bottom stats bar
  ────────────────────────────────────────── */
  .er-hero-wrap { position: relative; }
  .er-hero-stats-bar {
    position: absolute; bottom: 0; left: 0; right: 0; z-index: 30;
    display: grid; grid-template-columns: repeat(4,1fr);
  }
  .er-hero-stat {
    background: rgba(15,5,10,0.55);
    backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px);
    border-right: 1px solid rgba(255,255,255,.1);
    border-top: 1px solid rgba(255,255,255,.1);
    padding: 20px 24px; display: flex; align-items: center; gap: 14px;
    transition: background .3s;
  }
  .er-hero-stat:last-child { border-right: none; }
  .er-hero-stat:hover { background: rgba(162,42,114,.45); }
  .er-hero-stat-icon {
    width: 38px; height: 38px; flex-shrink: 0;
    background: var(--brand-grad); border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
  }
  .er-hero-stat-icon svg {
    width: 16px; height: 16px; stroke: #fff; fill: none;
    stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
  }
  .er-hero-stat-num {
    font-family: var(--font-3); font-size: 21px; font-weight: 600;
    color: #fff; line-height: 1;
  }
  .er-hero-stat-lbl {
    font-family: var(--font-1); font-size: 10px; letter-spacing: .12em;
    text-transform: uppercase; color: rgba(255,255,255,.6); margin-top: 3px;
  }
  .er-hero-scroll {
    position: absolute; bottom: 120px; right: 36px; z-index: 30;
    display: flex; flex-direction: column; align-items: center; gap: 6px;
  }
  .er-hero-scroll-line {
    width: 1px; height: 44px;
    background: linear-gradient(to bottom, transparent, rgba(255,255,255,.55));
    animation: erScrollAnim 2s ease-in-out infinite;
  }
  .er-hero-scroll-txt {
    font-family: var(--font-1); font-size: 9px; letter-spacing: .22em;
    text-transform: uppercase; color: rgba(255,255,255,.5);
    writing-mode: vertical-rl;
  }
  @keyframes erScrollAnim {
    0%,100% { opacity:.35; } 50% { opacity:1; }
  }
  @media (max-width: 767px) {
    .er-hero-stats-bar { grid-template-columns: repeat(2,1fr); }
    .er-hero-scroll    { display: none; }
  }
  @media (max-width: 479px) { .er-hero-stats-bar { display: none; } }

  /* Keep hero text and buttons clear of the stats bar at the bottom */
  .er-hero-wrap .hero-content { box-sizing: border-box; padding-bottom: 80px; }
  .er-hero-wrap .hero-video video { position: absolute; inset: 0; width: 100%; height: 100%; }
  @media (min-width: 768px) and (max-width: 1023px) {
    .er-hero-wrap .hero-section { height: max(70vh, 600px); }
    .er-hero-wrap .hero-content { padding-bottom: 84px; }
  }
  @media (min-width: 480px) and (max-width: 767px) {
    .er-hero-wrap .hero-section { height: max(70vh, 640px); }
    .er-hero-wrap .hero-content { padding-bottom: 164px; }
  }
  @media (max-width: 479px) { .er-hero-wrap .hero-content { padding-bottom: 0; } }

  /* ──────────────────────────────────────────
     COURSES  — cream bg matching Why Choose Us
  ────────────────────────────────────────── */
  .er-courses-wrap { background: var(--cream); padding: 100px 48px; }
  #courses-section { margin-top: 0; } /* old stylesheet adds a 20% top margin */
  .er-courses-top {
    max-width: 1200px; margin: 0 auto 56px;
    display: grid; grid-template-columns: 1fr auto; align-items: flex-end; gap: 40px;
  }
  .er-courses-heading {
    font-family: var(--font-3); font-size: clamp(32px,3.5vw,52px);
    font-weight: 400; line-height: 1.1; color: var(--text-dark); margin-bottom: 14px;
  }
  .er-courses-subtext {
    font-family: var(--font-2); font-size: 15px; line-height: 1.7;
    color: var(--text-muted); max-width: 560px;
  }
  .er-courses-subtext a { color: var(--brand-purple); text-decoration: underline; }
  .er-courses-see-all {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: var(--font-1); font-size: 11px; font-weight: 500;
    letter-spacing: .18em; text-transform: uppercase;
    color: var(--brand-purple); text-decoration: none;
    border: 1px solid rgba(162,42,114,.35); padding: 12px 24px;
    white-space: nowrap; transition: all .3s;
  }
  .er-courses-see-all:hover { background: var(--brand-purple); color: #fff; }
  .er-courses-grid {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 1px; background: rgba(162,42,114,.12);
  }
  .er-course-tile {
    background: var(--cream); display: flex; flex-direction: column;
    transition: background .3s; position: relative; overflow: hidden;
  }
  .er-course-tile:hover { background: #ede4ea; }
  .er-course-tile-img-wrap { overflow: hidden; position: relative; }
  .er-course-tile-img {
    width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block;
    transition: transform .5s ease; filter: saturate(.85);
  }
  .er-course-tile:hover .er-course-tile-img { transform: scale(1.04); filter: saturate(1); }
  .er-course-tile-badge {
    position: absolute; top: 14px; left: 14px;
    background: var(--brand-grad); color: #fff;
    font-family: var(--font-1); font-size: 10px; font-weight: 500;
    letter-spacing: .15em; text-transform: uppercase; padding: 5px 12px;
  }
  .er-course-tile-body {
    padding: 28px 28px 32px; display: flex; flex-direction: column; flex: 1;
    border-top: 2px solid transparent; transition: border-color .3s;
  }
  .er-course-tile:hover .er-course-tile-body { border-top-color: var(--brand-purple); }
  .er-course-num {
    font-family: var(--font-3); font-size: 34px; font-weight: 300;
    color: rgba(162,42,114,.15); line-height: 1; margin-bottom: 8px;
  }
  .er-course-title {
    font-family: var(--font-3); font-size: 20px; font-weight: 600;
    color: var(--text-dark); margin-bottom: 10px; line-height: 1.25;
  }
  .er-course-desc {
    font-family: var(--font-2); font-size: 13px; line-height: 1.7;
    color: var(--text-muted); margin-bottom: 20px; flex: 1;
  }
  .er-course-link {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: var(--font-1); font-size: 11px; font-weight: 500;
    letter-spacing: .15em; text-transform: uppercase;
    color: var(--brand-purple); text-decoration: none; transition: gap .3s;
  }
  .er-course-link:hover { gap: 14px; }
  .er-courses-more { max-width: 1200px; margin: 48px auto 0; text-align: center; }
  @media (max-width: 1023px) {
    .er-courses-wrap { padding: 64px 24px; }
    .er-courses-top  { grid-template-columns: 1fr; gap: 24px; }
    .er-courses-grid { grid-template-columns: repeat(2,1fr); }
  }
  @media (max-width: 639px) { .er-courses-grid { grid-template-columns: 1fr; } }

  /* ──────────────────────────────────────────
     LOCATION  — redesigned, cream bg
  ────────────────────────────────────────── */
  .er-location-wrap { background: var(--cream); padding: 100px 48px; }
  .er-location-inner {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 1px; background: rgba(162,42,114,.12);
  }
  .er-location-info { background: var(--cream); padding: 64px 56px; }
  .er-location-map-panel { background: var(--cream); position: relative; min-height: 520px; }
  .er-location-map-panel iframe {
    position: absolute; inset: 0; width: 100%; height: 100%; border: none;
  }
  .er-loc-title {
    font-family: var(--font-3); font-size: clamp(28px,3vw,44px);
    font-weight: 400; line-height: 1.15; color: var(--text-dark); margin-bottom: 8px;
  }
  .er-loc-title em { font-style: italic; color: var(--brand-purple); }
  .er-loc-subtitle {
    font-family: var(--font-2); font-size: 14px; line-height: 1.7;
    color: var(--text-muted); margin-bottom: 40px;
  }
  .er-loc-row {
    display: flex; align-items: flex-start; gap: 18px;
    padding: 18px 0; border-bottom: 1px solid rgba(162,42,114,.1);
  }
  .er-loc-row:first-child { border-top: 1px solid rgba(162,42,114,.1); }
  .er-loc-icon-box {
    width: 40px; height: 40px; flex-shrink: 0;
    border: 1px solid rgba(162,42,114,.25);
    background: #fff;
    display: flex; align-items: center; justify-content: center;
  }
  .er-loc-icon-box svg {
    width: 16px; height: 16px; stroke: var(--brand-purple); fill: none;
    stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round;
  }
  .er-loc-lbl {
    font-family: var(--font-1); font-size: 10px; letter-spacing: .2em;
    text-transform: uppercase; color: var(--brand-purple); margin-bottom: 4px;
  }
  .er-loc-val {
    font-family: var(--font-2); font-size: 14px; line-height: 1.65; color: var(--text-mid);
  }
  @media (max-width: 1023px) {
    .er-location-wrap  { padding: 64px 24px; }
    .er-location-inner { grid-template-columns: 1fr; }
    .er-location-map-panel { min-height: 320px; }
    .er-location-info  { padding: 40px 28px; }
  }


  /* ──────────────────────────────────────────
     WHY CHOOSE US  (cream bg)
  ────────────────────────────────────────── */
  .er-why { background: var(--cream); padding: 100px 48px; }
  .er-why-header {
    max-width: 1200px; margin: 0 auto 64px;
    display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: end;
  }
  .er-why-desc { font-family: var(--font-2); font-size: 15px; line-height: 1.8; color: var(--text-muted); }
  .er-why-grid {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 1px; background: rgba(162,42,114,.12);
  }
  .er-why-item {
    background: var(--cream); padding: 36px 28px; transition: background .3s;
  }
  .er-why-item:hover { background: #ede4ea; }
  .er-why-num {
    font-family: var(--font-3); font-size: 48px; font-weight: 300;
    color: rgba(162,42,114,.18); line-height: 1; margin-bottom: 16px;
  }
  .er-why-title {
    font-family: var(--font-3); font-size: 19px; font-weight: 600;
    color: var(--text-dark); margin-bottom: 10px;
  }
  .er-why-body { font-family: var(--font-2); font-size: 13px; line-height: 1.7; color: var(--text-muted); }
  .er-why-body a { color: var(--brand-purple); text-decoration: underline; }

  @media (max-width: 1023px) {
    .er-why-header { grid-template-columns: 1fr; gap: 24px; }
    .er-why-grid   { grid-template-columns: repeat(2,1fr); }
  }
  @media (max-width: 639px) {
    .er-why-grid { grid-template-columns: 1fr; }
    .er-why { padding: 64px 24px; }
  }

  /* ──────────────────────────────────────────
     TESTIMONIALS  (light brand tint, NOT black)
  ────────────────────────────────────────── */
  .er-testi { background: #fdf5f9; padding: 100px 48px; }
  .er-testi-inner {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: 360px 1fr; gap: 80px; align-items: start;
  }
  .er-testi-sub {
    font-family: var(--font-2); font-size: 14px; line-height: 1.7;
    color: var(--text-muted); margin-bottom: 40px;
  }
  .er-testi-nav { display: flex; gap: 8px; }
  .er-testi-btn {
    width: 44px; height: 44px;
    border: 1px solid rgba(162,42,114,.3);
    background: none; color: var(--brand-purple);
    font-size: 16px; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all .3s;
  }
  .er-testi-btn:hover { background: rgba(162,42,114,.08); border-color: var(--brand-purple); }
  .er-testi-quote {
    font-family: var(--font-3); font-size: 110px; line-height: .7;
    background: var(--brand-grad); -webkit-background-clip: text;
    -webkit-text-fill-color: transparent; background-clip: text;
    margin-bottom: 24px; display: block;
  }
  .er-testi-text {
    font-family: var(--font-3); font-size: 24px; font-weight: 400;
    font-style: italic; line-height: 1.6; color: var(--text-dark); margin-bottom: 32px;
  }
  .er-testi-author {
    display: flex; align-items: center; gap: 18px;
    padding-top: 28px; border-top: 1px solid rgba(162,42,114,.15);
  }
  .er-testi-avatar {
    width: 48px; height: 48px; border-radius: 50%;
    background: var(--brand-grad);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--font-3); font-size: 16px; font-weight: 600;
    color: #fff; flex-shrink: 0;
  }
  .er-testi-name {
    font-family: var(--font-3); font-size: 17px; font-weight: 600; color: var(--text-dark);
  }
  .er-testi-role {
    font-family: var(--font-1); font-size: 11px; letter-spacing: .1em;
    text-transform: uppercase; color: var(--text-muted); margin-top: 2px;
  }
  .er-testi-dots { display: flex; gap: 8px; margin-top: 24px; }
  .er-testi-dot {
    width: 22px; height: 2px; background: rgba(162,42,114,.2);
    cursor: pointer; border: none; transition: background .3s, width .3s;
  }
  .er-testi-dot.active { width: 44px; background: var(--brand-purple); }

  @media (max-width: 1023px) {
    .er-testi-inner { grid-template-columns: 1fr; gap: 40px; }
    .er-testi { padding: 64px 24px; }
  }

  /* ──────────────────────────────────────────
     BLOG  (white bg, NOT black)
  ────────────────────────────────────────── */
  .er-blog { background: #fff; padding: 100px 48px; }
  .er-blog-header {
    max-width: 1200px; margin: 0 auto 56px;
    display: flex; align-items: flex-end; justify-content: space-between;
  }
  .er-blog-see-all {
    display: inline-flex; align-items: center; gap: 6px;
    font-family: var(--font-1); font-size: 12px; letter-spacing: .15em;
    text-transform: uppercase; color: var(--brand-purple); text-decoration: none;
    border-bottom: 1px solid rgba(162,42,114,.3); padding-bottom: 3px;
    transition: border-color .3s;
  }
  .er-blog-see-all:hover { border-color: var(--brand-purple); }
  .er-blog-grid {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: 1.4fr 1fr 1fr 1fr; gap: 24px;
  }
  .er-blog-card { cursor: pointer; transition: opacity .3s; }
  .er-blog-card:hover { opacity: .88; }
  .er-blog-card-img {
    width: 100%; aspect-ratio: 16/10; object-fit: cover; display: block;
    transition: filter .4s; margin-bottom: 16px;
  }
  .er-blog-card:first-child .er-blog-card-img { aspect-ratio: 4/3; }
  .er-blog-cat {
    font-family: var(--font-1); font-size: 10px; font-weight: 500;
    letter-spacing: .2em; text-transform: uppercase;
    color: var(--brand-purple); margin-bottom: 8px;
  }
  .er-blog-title {
    font-family: var(--font-3); font-size: 19px; font-weight: 600;
    line-height: 1.3; color: var(--text-dark); margin-bottom: 8px;
  }
  .er-blog-card:first-child .er-blog-title { font-size: 26px; }
  .er-blog-title a { color: inherit; text-decoration: none; }
  .er-blog-title a:hover { color: var(--brand-purple); }
  .er-blog-meta { font-family: var(--font-1); font-size: 12px; color: var(--text-muted); }
  .er-blog-more { max-width: 1200px; margin: 44px auto 0; text-align: center; }

  @media (max-width: 1023px) {
    .er-blog-grid { grid-template-columns: repeat(2,1fr); }
    .er-blog { padding: 64px 24px; }
  }
  @media (max-width: 639px) {
    .er-blog-grid { grid-template-columns: 1fr; }
  }

  /* ──────────────────────────────────────────
     CTA BANNER  (brand gradient)
  ────────────────────────────────────────── */
  .er-cta-banner {
    background: var(--brand-grad);
    padding: 80px 48px; text-align: center;
  }
  .er-cta-eyebrow {
    font-family: var(--font-1); font-size: 11px; letter-spacing: .25em;
    text-transform: uppercase; color: rgba(255,255,255,.75); margin-bottom: 14px;
  }
  .er-cta-title {
    font-family: var(--font-3);
    font-size: clamp(36px,5vw,68px); font-weight: 400;
    color: #fff; margin-bottom: 32px; line-height: 1.1;
  }
  .er-cta-title em { font-style: italic; }
  .er-cta-actions { display: flex; gap: 20px; justify-content: center; align-items: center; flex-wrap: wrap; }
  .er-btn-white {
    display: inline-block; background: #fff; color: var(--brand-purple);
    font-family: var(--font-2); font-size: 12px; font-weight: 600;
    letter-spacing: .15em; text-transform: uppercase;
    padding: 16px 40px; text-decoration: none; transition: opacity .3s;
    border-radius: 4px;
  }
  .er-btn-white:hover { opacity: .9; }
  .er-btn-ghost-white {
    font-family: var(--font-2); font-size: 12px; font-weight: 400;
    letter-spacing: .15em; text-transform: uppercase; color: #fff;
    text-decoration: none; border-bottom: 1px solid rgba(255,255,255,.5); padding-bottom: 3px;
  }

  /* ──────────────────────────────────────────
     SCROLL REVEALS
  ────────────────────────────────────────── */
  .er-reveal {
    opacity: 0; transform: translateY(32px);
    transition: opacity .75s ease, transform .75s ease;
  }
  .er-reveal.er-visible { opacity: 1; transform: translateY(0); }
  .er-d1 { transition-delay: .1s; }
  .er-d2 { transition-delay: .2s; }
  .er-d3 { transition-delay: .3s; }
  .er-d4 { transition-delay: .4s; }
</style>


{{-- ═══════════════════════════════════════════
     HERO  — redesigned with stats bar overlay
     Video, slides, and all content preserved
═══════════════════════════════════════════ --}}
<div class="er-hero-wrap">
<section class="hero-section" id="erHeroSlider">
    <!-- Progress bar -->
    <div class="progress-bar" id="erHeroProgress"></div>

    <!-- Slide 1 -->
    <div class="hero-slide active" style="background-image: url('{{ asset('image/2.webp') }}')">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div style="display:inline-flex;align-items:center;gap:12px;margin-bottom:20px;">
                    <span style="width:40px;height:1px;background:linear-gradient(to right,#a22a72,#e31f21);display:block;"></span>
                    <span style="font-family:'Inter',sans-serif;font-size:11px;letter-spacing:.25em;text-transform:uppercase;color:rgba(255,255,255,.75);">Est. 2002 · Lagos &amp; Online</span>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-7xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">
                    Premier Culinary School in Lagos &amp; Online
                </h1>
                <p class="text-base md:text-lg lg:text-xl mb-8 text-gray-200 max-w-2xl mx-auto" style="font-family: 'Poppins', sans-serif;">
                    Join El Royalithos to learn from expert chefs, take online cooking classes, and earn your culinary certificate in Nigeria or from anywhere in the world.
                </p>
                <div style="display:flex;gap:16px;justify-content:center;align-items:center;flex-wrap:wrap;">
                    <a href="{{ route('academy') }}" class="bg-gradient-brand text-white px-8 py-4 rounded-lg hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium text-sm shadow-lg" style="display:inline-block;text-decoration:none;">
                        Explore Our Courses
                    </a>
                    <a href="{{ route('about') }}" style="font-family:'Poppins',sans-serif;font-size:13px;color:rgba(255,255,255,.8);text-decoration:none;border-bottom:1px solid rgba(255,255,255,.4);padding-bottom:2px;letter-spacing:.05em;">
                        Learn About Us →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 2 -->
    <div class="hero-slide" style="background-image: url('{{ asset('image/30.webp') }}')">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div style="display:inline-flex;align-items:center;gap:12px;margin-bottom:20px;">
                    <span style="width:40px;height:1px;background:linear-gradient(to right,#a22a72,#e31f21);display:block;"></span>
                    <span style="font-family:'Inter',sans-serif;font-size:11px;letter-spacing:.25em;text-transform:uppercase;color:rgba(255,255,255,.75);">Chef Programs &amp; Online Courses</span>
                </div>
                <h2 class="text-4xl md:text-5xl lg:text-7xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">
                    The No 1 Culinary School
                </h2>
                <p class="text-base md:text-lg lg:text-xl mb-8 text-gray-200 max-w-2xl mx-auto" style="font-family: 'Poppins', sans-serif;">
                    Explore chef programs, cake making, pastry and online courses from our campus or anywhere in Nigeria.
                </p>
                <div style="display:flex;gap:16px;justify-content:center;align-items:center;flex-wrap:wrap;">
                    <a href="{{ route('academy') }}" class="bg-gradient-brand text-white px-8 py-4 rounded-lg hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium text-sm shadow-lg" style="display:inline-block;text-decoration:none;">
                        Explore Our Courses
                    </a>
                    <a href="{{ route('about') }}" style="font-family:'Poppins',sans-serif;font-size:13px;color:rgba(255,255,255,.8);text-decoration:none;border-bottom:1px solid rgba(255,255,255,.4);padding-bottom:2px;letter-spacing:.05em;">
                        Learn About Us →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide 3 -->
    <div class="hero-slide" style="background-image: url('{{ asset('image/41.webp') }}')">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div style="display:inline-flex;align-items:center;gap:12px;margin-bottom:20px;">
                    <span style="width:40px;height:1px;background:linear-gradient(to right,#a22a72,#e31f21);display:block;"></span>
                    <span style="font-family:'Inter',sans-serif;font-size:11px;letter-spacing:.25em;text-transform:uppercase;color:rgba(255,255,255,.75);">Expert-Led Training</span>
                </div>
                <h2 class="text-4xl md:text-5xl lg:text-7xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">
                    Elite <br>
                    <span class="text-gradient-brand">Chef Instructors</span>
                </h2>
                <p class="text-base md:text-lg lg:text-xl mb-8 text-gray-200 max-w-2xl mx-auto" style="font-family: 'Poppins', sans-serif;">
                    Get mentored by top chefs and earn your culinary certificate through our expert-led in-person and online classes.
                </p>
                <div style="display:flex;gap:16px;justify-content:center;align-items:center;flex-wrap:wrap;">
                    <a href="{{ route('academy') }}" class="bg-gradient-brand text-white px-8 py-4 rounded-lg hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium text-sm shadow-lg" style="display:inline-block;text-decoration:none;">
                        Explore Our Courses
                    </a>
                    <a href="{{ route('about') }}" style="font-family:'Poppins',sans-serif;font-size:13px;color:rgba(255,255,255,.8);text-decoration:none;border-bottom:1px solid rgba(255,255,255,.4);padding-bottom:2px;letter-spacing:.05em;">
                        Learn About Us →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Video slide (last) -->
    <div class="hero-video">
        <video
            id="erHeroVideo"
            muted playsinline loop preload="none"
            poster="{{ asset('image/Elroyalithos-thumbnail-optimized.webp') }}"
        >
            <source src="{{ asset('image/ElRoyalithos-catering-institute-classrooms-v2.webm') }}" type="video/webm">
        </video>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div style="display:inline-flex;align-items:center;gap:12px;margin-bottom:20px;">
                    <span style="width:40px;height:1px;background:linear-gradient(to right,#a22a72,#e31f21);display:block;"></span>
                    <span style="font-family:'Inter',sans-serif;font-size:11px;letter-spacing:.25em;text-transform:uppercase;color:rgba(255,255,255,.75);">Culinary Excellence</span>
                </div>
                <h2 class="text-4xl md:text-5xl lg:text-7xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">
                    The Best Culinary School <br>
                    <span class="text-gradient-brand">In Nigeria</span>
                </h2>
                <p class="text-base md:text-lg lg:text-xl mb-8 text-gray-200 max-w-2xl mx-auto" style="font-family: 'Poppins', sans-serif;">
                    Learn to cook like a pro with top-notch facilities and friendly experts who will guide you to culinary excellence.
                </p>
                <div style="display:flex;gap:16px;justify-content:center;align-items:center;flex-wrap:wrap;">
                    <a href="{{ route('academy') }}" class="bg-gradient-brand text-white px-8 py-4 rounded-lg hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium text-sm shadow-lg" style="display:inline-block;text-decoration:none;">
                        Explore Our Courses
                    </a>
                    <a href="{{ route('about') }}" style="font-family:'Poppins',sans-serif;font-size:13px;color:rgba(255,255,255,.8);text-decoration:none;border-bottom:1px solid rgba(255,255,255,.4);padding-bottom:2px;letter-spacing:.05em;">
                        Learn About Us →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation arrows -->
    <button class="hero-nav prev" id="erHeroPrev" aria-label="Previous slide">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
            <path d="M7.82843 10.9999H20V12.9999H7.82843L13.1924 18.3638L11.7782 19.778L4 11.9999L11.7782 4.22168L13.1924 5.63589L7.82843 10.9999Z"/>
        </svg>
    </button>
    <button class="hero-nav next" id="erHeroNext" aria-label="Next slide">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
            <path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"/>
        </svg>
    </button>

    <!-- Slide indicators -->
    <div class="slide-indicators">
        <div class="indicator active" data-slide="0"></div>
        <div class="indicator" data-slide="1"></div>
        <div class="indicator" data-slide="2"></div>
        <div class="indicator video" data-slide="3"></div>
    </div>

        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "VideoObject",
            "name": "Welcome to EL Royalithos",
            "description": "Discover the world of professional cooking and embark on your culinary journey with EL Royalithos.",
            "thumbnailUrl": "https://elroyalithos.com/image/Elroyalithos-thumbnail-optimized.webp",
            "uploadDate": "2025-07-08T12:00:00+00:00",
            "contentUrl": "https://elroyalithos.com/image/ElRoyalithos-catering-institute-classrooms.webm",
            "embedUrl": "https://elroyalithos.com",
            "duration": "PT0M30S",
            "regionsAllowed": "NG",
            "interactionStatistic": {
                "@type": "InteractionCounter",
                "interactionType": { "@type": "WatchAction" },
                "userInteractionCount": 1245
            }
        }
        </script>
</section>

{{-- Hero slider: image slides first, video last. Runs here (not in the built JS bundle). --}}
<script>
(function () {
    var hero = document.getElementById('erHeroSlider');
    if (!hero) return;
    var slides = Array.prototype.slice.call(hero.querySelectorAll('.hero-slide, .hero-video'));
    var dots = Array.prototype.slice.call(hero.querySelectorAll('.indicator'));
    var bar = document.getElementById('erHeroProgress');
    var video = document.getElementById('erHeroVideo');
    var current = 0, timer = null, busy = false;
    var IMAGE_MS = 6000, VIDEO_MS = 28000;

    function isVideo(i) { return slides[i].classList.contains('hero-video'); }
    function duration(i) { return isVideo(i) ? VIDEO_MS : IMAGE_MS; }

    function runBar(ms) {
        if (!bar) return;
        bar.style.transition = 'none';
        bar.style.width = '0%';
        void bar.offsetWidth;
        bar.style.transition = 'width ' + ms + 'ms linear';
        bar.style.width = '100%';
    }

    function schedule() {
        clearTimeout(timer);
        var ms = duration(current);
        runBar(ms);
        timer = setTimeout(function () { go(current + 1); }, ms);
    }

    function go(i) {
        i = (i + slides.length) % slides.length;
        if (busy || i === current) return;
        busy = true;
        slides[current].classList.remove('active');
        if (dots[current]) dots[current].classList.remove('active');
        if (video && isVideo(current)) video.pause();
        current = i;
        slides[current].classList.add('active');
        if (dots[current]) dots[current].classList.add('active');
        if (video && isVideo(current)) {
            try { video.currentTime = 0; } catch (e) {}
            var p = video.play();
            if (p && p.catch) p.catch(function () {});
        }
        schedule();
        setTimeout(function () { busy = false; }, 800);
    }

    var prev = document.getElementById('erHeroPrev');
    var next = document.getElementById('erHeroNext');
    if (prev) prev.addEventListener('click', function () { go(current - 1); });
    if (next) next.addEventListener('click', function () { go(current + 1); });
    dots.forEach(function (d, i) { d.addEventListener('click', function () { go(i); }); });

    var sx = 0, sy = 0;
    hero.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; }, { passive: true });
    hero.addEventListener('touchend', function (e) {
        var dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy;
        if (Math.abs(dx) > Math.abs(dy) && Math.abs(dx) > 50) go(current + (dx < 0 ? 1 : -1));
    }, { passive: true });

    // Start loading the video in the background once the page has loaded, so it is ready when its turn comes.
    window.addEventListener('load', function () { if (video) { video.preload = 'auto'; try { video.load(); } catch (e) {} } });

    schedule();
})();
</script>

{{-- Frosted glass stats bar anchored to bottom of hero --}}
<div class="er-hero-stats-bar">
    <div class="er-hero-stat">
        <div class="er-hero-stat-icon">
            <svg viewBox="0 0 24 24"><path d="M12 14v2a6 6 0 00-6 6H4a8 8 0 018-8z"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div>
            <div class="er-hero-stat-num">1,000+</div>
            <div class="er-hero-stat-lbl">Graduates</div>
        </div>
    </div>
    <div class="er-hero-stat">
        <div class="er-hero-stat-icon">
            <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
        </div>
        <div>
            <div class="er-hero-stat-num">23 Years</div>
            <div class="er-hero-stat-lbl">Of Excellence</div>
        </div>
    </div>
    <div class="er-hero-stat">
        <div class="er-hero-stat-icon">
            <svg viewBox="0 0 24 24"><path d="M17 15.2V22l-5-3-5 3v-6.8A6 6 0 1117 9v6.2z"/></svg>
        </div>
        <div>
            <div class="er-hero-stat-num">Certified</div>
            <div class="er-hero-stat-lbl">International Cert.</div>
        </div>
    </div>
    <div class="er-hero-stat">
        <div class="er-hero-stat-icon">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14H9V8h2v8zm4 0h-2V8h2v8z"/></svg>
        </div>
        <div>
            <div class="er-hero-stat-num">Lagos &amp; Online</div>
            <div class="er-hero-stat-lbl">In-Person &amp; E-Learning</div>
        </div>
    </div>
</div>

{{-- Scroll cue --}}
<div class="er-hero-scroll" aria-hidden="true">
    <span class="er-hero-scroll-txt">Scroll</span>
    <div class="er-hero-scroll-line"></div>
</div>
</div>{{-- end .er-hero-wrap --}}


{{-- ═══════════════════════════════════════════
     MARQUEE  — brand gradient background
═══════════════════════════════════════════ --}}
<div class="er-marquee" aria-hidden="true">
    <div class="er-marquee-track">
        <span class="er-marquee-item">Expert Chef Instructors <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">Hands-On Kitchen Training <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">International Certification <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">Online &amp; In-Person Classes <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">African &amp; Continental Cuisine <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">Cake Making &amp; Sugarcraft <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">Job Placement Support <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">Patisserie &amp; Fine Baking <span class="er-marquee-dot"></span></span>
        {{-- duplicate for seamless loop --}}
        <span class="er-marquee-item">Expert Chef Instructors <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">Hands-On Kitchen Training <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">International Certification <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">Online &amp; In-Person Classes <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">African &amp; Continental Cuisine <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">Cake Making &amp; Sugarcraft <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">Job Placement Support <span class="er-marquee-dot"></span></span>
        <span class="er-marquee-item">Patisserie &amp; Fine Baking <span class="er-marquee-dot"></span></span>
    </div>
</div>


{{-- ═══════════════════════════════════════════
     FEATURES BAR  — white bg
═══════════════════════════════════════════ --}}
<section class="features-section bg-gray-50 py-8 md:py-12 border-y border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="sr-only">Key Features of El Royalithos Culinary School</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8 text-center">

            <div class="feature-item p-4 md:p-6">
                <div class="feature-icon mb-3 md:mb-4 flex justify-center items-center" style="color: #a22a72;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 14V16C8.68629 16 6 18.6863 6 22H4C4 17.5817 7.58172 14 12 14ZM12 13C8.685 13 6 10.315 6 7C6 3.685 8.685 1 12 1C15.315 1 18 3.685 18 7C18 10.315 15.315 13 12 13ZM12 11C14.21 11 16 9.21 16 7C16 4.79 14.21 3 12 3C9.79 3 8 4.79 8 7C8 9.21 9.79 11 12 11ZM18 21.5L15.0611 23.0451L15.6224 19.7725L13.2447 17.4549L16.5305 16.9775L18 14L19.4695 16.9775L22.7553 17.4549L20.3776 19.7725L20.9389 23.0451L18 21.5Z"/>
                    </svg>
                </div>
                <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">Expert Instructors</h3>
                <p class="text-xs md:text-sm text-gray-600 leading-relaxed">Learn from certified chefs with 10+ years experience</p>
            </div>

            <div class="feature-item p-4 md:p-6">
                <div class="feature-icon mb-3 md:mb-4 flex justify-center items-center" style="color: #a22a72;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M5.32943 3.27158C6.56252 2.8332 7.9923 3.10749 8.97927 4.09446C10.1002 5.21537 10.3019 6.90741 9.5843 8.23385L20.293 18.9437L18.8788 20.3579L8.16982 9.64875C6.84325 10.3669 5.15069 10.1654 4.02952 9.04421C3.04227 8.05696 2.7681 6.62665 3.20701 5.39332L5.44373 7.63C6.02952 8.21578 6.97927 8.21578 7.56505 7.63C8.15084 7.04421 8.15084 6.09446 7.56505 5.50868L5.32943 3.27158ZM15.6968 5.15512L18.8788 3.38736L20.293 4.80157L18.5252 7.98355L16.7574 8.3371L14.6361 10.4584L13.2219 9.04421L15.3432 6.92289L15.6968 5.15512ZM8.97927 13.2868L10.3935 14.7011L5.09018 20.0044C4.69966 20.3949 4.06649 20.3949 3.67597 20.0044C3.31334 19.6417 3.28744 19.0699 3.59826 18.6774L3.67597 18.5902L8.97927 13.2868Z"/>
                    </svg>
                </div>
                <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">Hands-On Training</h3>
                <p class="text-xs md:text-sm text-gray-600 leading-relaxed">Modern kitchen facilities with professional equipment</p>
            </div>

            <div class="feature-item p-4 md:p-6">
                <div class="feature-icon mb-3 md:mb-4 flex justify-center items-center" style="color: #a22a72;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 5V2C7 1.44772 7.44772 1 8 1H16C16.5523 1 17 1.44772 17 2V5H21C21.5523 5 22 5.44772 22 6V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V6C2 5.44772 2.44772 5 3 5H7ZM4 16V19H20V16H4ZM4 14H20V7H4V14ZM9 3V5H15V3H9ZM11 11H13V13H11V11Z"/>
                    </svg>
                </div>
                <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">Job Placement</h3>
                <p class="text-xs md:text-sm text-gray-600 leading-relaxed">Our exceptional culinary students get job offers</p>
            </div>

            <div class="feature-item p-4 md:p-6">
                <div class="feature-icon mb-3 md:mb-4 flex justify-center items-center" style="color: #a22a72;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 15.2454V22.1169C17 22.393 16.7761 22.617 16.5 22.617C16.4094 22.617 16.3205 22.5923 16.2428 22.5457L12 20L7.75725 22.5457C7.52046 22.6877 7.21333 22.6109 7.07125 22.3742C7.02463 22.2964 7 22.2075 7 22.1169V15.2454C5.17107 13.7793 4 11.5264 4 9C4 4.58172 7.58172 1 12 1C16.4183 1 20 4.58172 20 9C20 11.5264 18.8289 13.7793 17 15.2454ZM9 16.4185V19.4676L12 17.6676L15 19.4676V16.4185C14.0736 16.7935 13.0609 17 12 17C10.9391 17 9.92643 16.7935 9 16.4185ZM12 15C15.3137 15 18 12.3137 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 12.3137 8.68629 15 12 15Z"/>
                    </svg>
                </div>
                <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">Certification</h3>
                <p class="text-xs md:text-sm text-gray-600 leading-relaxed">Internationally recognized culinary certificates</p>
            </div>

        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════
     FEATURED COURSES  — cream bg, matching Why Choose Us
═══════════════════════════════════════════ --}}
@if(isset($featuredCourses) && $featuredCourses->count() > 0)
<section class="er-courses-wrap" id="courses-section">

    <div class="er-courses-top er-reveal">
        <div>
            <div class="er-label">
                <div class="er-label-line"></div>
                <span class="er-label-text">Featured Courses</span>
            </div>
            <h2 class="er-courses-heading">
                Master Culinary <em class="text-gradient-brand" style="font-style:italic;">Excellence</em>
            </h2>
            <p class="er-courses-subtext">
                Explore hands-on cooking classes, <a href="/e-learning">online chef programs</a>, and professional baking courses designed to equip you with real-world culinary skills and certification.
            </p>
        </div>
        <a class="er-courses-see-all" href="{{ route('academy') }}">See All Courses →</a>
    </div>

    <div class="er-courses-grid">
        @forelse($featuredCourses as $course)
        <div class="er-course-tile er-reveal er-d{{ min($loop->iteration, 4) }}">
            <div class="er-course-tile-img-wrap">
                {!! $course->getResponsiveImageHtml('er-course-tile-img') !!}
                @if($course->has_certificate)
                    <span class="er-course-tile-badge">Certificate</span>
                @endif
            </div>
            <div class="er-course-tile-body">
                <div class="er-course-num">0{{ $loop->iteration }}</div>
                <div class="er-course-title">{{ $course->title }}</div>
                <div class="er-course-desc">
                    {{ $course->short_description ?: Str::limit($course->description, 120) }}
                </div>
                <a class="er-course-link" href="{{ route('academy.course.details', $course->slug) }}">
                    Learn More →
                </a>
            </div>
        </div>
        @empty
        <div style="grid-column:1/-1;text-align:center;padding:48px 0;color:var(--text-muted);font-family:var(--font-2);">
            No featured courses available at the moment.
        </div>
        @endforelse
    </div>

    <div class="er-courses-more er-reveal">
        <a href="{{ route('academy') }}"
           style="display:inline-flex;align-items:center;gap:10px;font-family:var(--font-1);font-size:11px;font-weight:500;letter-spacing:.18em;text-transform:uppercase;color:var(--brand-purple);text-decoration:none;border:1px solid rgba(162,42,114,.35);padding:14px 32px;transition:all .3s;"
           onmouseover="this.style.background='#a22a72';this.style.color='#fff';"
           onmouseout="this.style.background='transparent';this.style.color='#a22a72';">
            See More Courses
            <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" viewBox="0 0 24 24" fill="currentColor">
                <path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"/>
            </svg>
        </a>
    </div>

</section>
@endif


{{-- ═══════════════════════════════════════════
     ABOUT  — original markup, white wrapper
═══════════════════════════════════════════ --}}
<div class="er-about-wrap">
<section id="home-about">
    <h2 class="sr-only">About El Royalithos Catering Institute</h2>
    <div class="abt-cont">
        <div class="abt-content">
            <div class="small text-gradient-brand">ABOUT US</div>
            <h3 class="text-2xl md:text-3xl lg:text-4xl font-playfair font-medium text-gray-900 mb-4">
                Where Passion Meets Culinary Excellence
            </h3>
            <p class="text-gray-600 leading-relaxed mb-6">
                At EL Royalithos Catering Institute, we believe that culinary art and cake making transcend mere cooking and baking. They're intricate blends of technique, planning, preparation, presentation, and styling – art forms fueled by passion. Every <a href="{{ route('academy') }}" style="text-decoration:underline">course</a> is carefully crafted to refine your skills in culinary arts and cake making, spark creativity, and elevate your potential. With <a href="{{ route('about') }}" style="text-decoration:underline">seasoned instructors,</a> hands-on training, and a focus on real-world application, we equip you for a successful <a href="{{ route('lagos') }}" style="text-decoration:none">career</a>. Whether you're launching your journey or refining your expertise in cooking, baking, or cake decorating, this is where your culinary path begins, and excellence becomes instinctive.
            </p>
            <a href="{{ route('about') }}">
                <button class="bg-gradient-brand text-white px-12 py-4 rounded-lg hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium text-base shadow-lg">
                    Learn More
                </button>
            </a>
        </div>
        <div class="abt-image">
            <img
                src="{{ asset('image/28-optimized.webp') }}"
                width="362" height="344"
                alt="Culinary Training at El Royalithos"
                loading="lazy" decoding="async"
            />
        </div>
    </div>
</section>
</div>


{{-- ═══════════════════════════════════════════
     GALLERY  — original markup, correct image paths
═══════════════════════════════════════════ --}}
<section class="py-16 px-4">
    <div class="max-w-7xl mx-auto">

        <!-- Section Header -->
        <div class="text-center mb-12">
            <h2 class="text-2xl font-bold font-playfair text-gradient-brand mb-4">
                Students in Training
            </h2>
            <p class="text-gray-600 font-inter text-lg max-w-2xl mx-auto">
                Discover our passionate students as they embark on their journey of learning and growth
            </p>
        </div>

        <!-- Mobile View - Swipeable Gallery -->
        <div class="block min-[728px]:hidden">
            <div class="swipe-container flex gap-4 pb-4">
                <div class="swipe-item w-72 flex-shrink-0">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('image/44.webp') }}" width="471" height="256" alt="Student Training 1" loading="lazy" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
                <div class="swipe-item w-72 flex-shrink-0">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('image/45.webp') }}" width="455" height="256" alt="Student Training 2" loading="lazy" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
                <div class="swipe-item w-72 flex-shrink-0">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('image/46.webp') }}" width="455" height="256" alt="Student Training 3" loading="lazy" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
                <div class="swipe-item w-72 flex-shrink-0">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('image/47.webp') }}" width="455" height="256" alt="Student Training 4" loading="lazy" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
                <div class="swipe-item w-72 flex-shrink-0">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('image/62-optimized.webp') }}" width="455" height="256" alt="Student Training 5" loading="lazy" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
                <div class="swipe-item w-72 flex-shrink-0">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('image/49.webp') }}" width="417" height="256" alt="Student Training 6" loading="lazy" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
                <div class="swipe-item w-72 flex-shrink-0">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('image/52.webp') }}" width="411" height="256" alt="Student Training 7" loading="lazy" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
                <div class="swipe-item w-72 flex-shrink-0">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('image/66.jpg') }}" width="384" height="256" alt="Student Training 8" loading="lazy" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
                <div class="swipe-item w-72 flex-shrink-0">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('image/53.jpg') }}" width="384" height="256" alt="Student Training 9" loading="lazy" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
                <div class="swipe-item w-72 flex-shrink-0">
                    <div class="relative overflow-hidden">
                        <img src="{{ asset('image/50.webp') }}" width="411" height="256" alt="Student Training 10" loading="lazy" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tablet View - 2 Column Grid -->
        <div class="hidden min-[728px]:block min-[1024px]:hidden">
            <div class="grid grid-cols-2 gap-6">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/44.webp') }}" loading="lazy" alt="Student Training 1" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/45.webp') }}" loading="lazy" alt="Student Training 2" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/46.webp') }}" loading="lazy" alt="Student Training 3" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/47.webp') }}" loading="lazy" alt="Student Training 4" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/62.webp') }}" loading="lazy" alt="Student Training 5" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/49.webp') }}" loading="lazy" alt="Student Training 6" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/50.webp') }}" loading="lazy" alt="Student Training 7" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/66.jpg') }}" loading="lazy" alt="Student Training 8" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/52.webp') }}" loading="lazy" alt="Student Training 9" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/53.jpg') }}" loading="lazy" alt="Student Training 10" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
            </div>
        </div>

        <!-- Desktop View - 5 Column Grid -->
        <div class="hidden min-[1024px]:block">
            <div class="grid grid-cols-5 gap-6">
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/44.webp') }}" alt="Student Training 1" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/45.webp') }}" loading="lazy" alt="Student Training 2" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/46.webp') }}" loading="lazy" alt="Student Training 3" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/47.webp') }}" loading="lazy" alt="Student Training 4" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/62.webp') }}" loading="lazy" alt="Student Training 5" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/49.webp') }}" loading="lazy" alt="Student Training 6" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/50.webp') }}" loading="lazy" alt="Student Training 7" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/66.jpg') }}" loading="lazy" alt="Student Training 8" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/52.webp') }}" loading="lazy" alt="Student Training 9" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
                <div class="relative overflow-hidden">
                    <img src="{{ asset('image/53.jpg') }}" loading="lazy" alt="Student Training 10" class="gallery-image w-full h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                </div>
            </div>
        </div>

        <!-- Check Gallery Button -->
        <div class="text-center mt-12">
            <a href="{{ route('gallery') }}">
                <button class="bg-gradient-brand hover:bg-gradient-brand-reverse text-white font-bold py-4 px-8 font-poppins text-lg transition-all duration-300">
                    CHECK GALLERY
                </button>
            </a>
        </div>

    </div>
</section>


{{-- ═══════════════════════════════════════════
     FREE CONSULTATION STRIP
═══════════════════════════════════════════ --}}
<section style="background:#fff; border-top:1px solid rgba(162,42,114,.1); border-bottom:1px solid rgba(162,42,114,.1); padding:56px 24px;">
    <div style="max-width:1200px; margin:0 auto; display:flex; flex-wrap:wrap; align-items:center; gap:36px; justify-content:space-between;">
        <div class="er-reveal" style="flex:1; min-width:260px;">
            <div class="er-label">
                <div class="er-label-line"></div>
                <span class="er-label-text">It's Free</span>
            </div>
            <h2 style="font-family:'Playfair Display',serif; font-size:clamp(22px,3vw,38px); font-weight:400; color:#1a1a1a; line-height:1.15; margin-bottom:12px;">
                Not Sure Which Course Is Right for You?
            </h2>
            <p style="font-family:'Poppins',sans-serif; font-size:14px; line-height:1.75; color:#7a6e69; max-width:520px;">
                Book a free 1-on-1 consultation with one of our culinary advisors. We'll understand your goals and guide you to the perfect program — no pressure, no commitment.
            </p>
        </div>
        <div class="er-reveal er-d2" style="text-align:center; width:100%; max-width:260px;">
            <a href="{{ route('consultation') }}"
               style="display:block; background:linear-gradient(to right,#a22a72,#e31f21); color:#fff; font-family:'Poppins',sans-serif; font-size:12px; font-weight:600; letter-spacing:.15em; text-transform:uppercase; padding:16px 32px; text-decoration:none; transition:opacity .3s;"
               onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                Book Free Consultation
            </a>
            <p style="font-family:'Inter',sans-serif; font-size:11px; color:#7a6e69; margin-top:10px; letter-spacing:.05em;">
                Mon – Sat &nbsp;·&nbsp; 10am – 3pm &nbsp;·&nbsp; Lagos
            </p>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════
     WHY CHOOSE US  — cream bg, numbered grid
═══════════════════════════════════════════ --}}
<section class="er-why">
    <h2 class="sr-only">Why Choose Our Culinary School</h2>
    <div class="er-why-header">
        <div class="er-reveal">
            <div class="er-label">
                <div class="er-label-line"></div>
                <span class="er-label-text">Why Choose Us</span>
            </div>
            <h3 style="font-family:'Playfair Display',serif; font-size:clamp(32px,3.5vw,52px); font-weight:400; color:#1a1a1a; line-height:1.1; margin-bottom:0;">
                The Difference <em class="text-gradient-brand" style="font-style:italic;">Is Clear</em>
            </h3>
        </div>
        <p class="er-why-desc er-reveal er-d2">
            Discover what sets El Royalithos apart — expert chef instructors, hands-on culinary training, and career-focused programs that prepare you for real opportunities in food and hospitality.
        </p>
    </div>

    <div class="er-why-grid">
        <div class="er-why-item er-reveal">
            <div class="er-why-num">01</div>
            <div class="er-why-title">Flexible Programs</div>
            <div class="er-why-body">Customized <a href="{{ route('academy') }}">chef and baking courses</a> that adapt to your schedule, whether starting fresh or upgrading your skills.</div>
        </div>
        <div class="er-why-item er-reveal er-d1">
            <div class="er-why-num">02</div>
            <div class="er-why-title">Continental Cuisine</div>
            <div class="er-why-body">Master international culinary techniques from kitchens around the world.</div>
        </div>
        <div class="er-why-item er-reveal er-d2">
            <div class="er-why-num">03</div>
            <div class="er-why-title">Global &amp; Local Cookery</div>
            <div class="er-why-body">Blend traditional Nigerian flavors with global cuisine to build a truly versatile cooking portfolio.</div>
        </div>
        <div class="er-why-item er-reveal er-d3">
            <div class="er-why-num">04</div>
            <div class="er-why-title">African Cuisine</div>
            <div class="er-why-body">Explore the rich, diverse world of African dishes and heritage through immersive culinary practice.</div>
        </div>
        <div class="er-why-item er-reveal">
            <div class="er-why-num">05</div>
            <div class="er-why-title">Cake &amp; Sugarcraft</div>
            <div class="er-why-body">Learn to bake and decorate professional-grade cakes with fondant, buttercream, and sugarcraft artistry.</div>
        </div>
        <div class="er-why-item er-reveal er-d1">
            <div class="er-why-num">06</div>
            <div class="er-why-title">Patisserie</div>
            <div class="er-why-body">Refine your pastry skills with advanced patisserie training — from puff pastry to plated desserts.</div>
        </div>
        <div class="er-why-item er-reveal er-d2">
            <div class="er-why-num">07</div>
            <div class="er-why-title">Free Consultation</div>
            <div class="er-why-body">Get personalized guidance to choose the right culinary course for your goals — we're here to help you succeed.</div>
        </div>
        <div class="er-why-item er-reveal er-d3">
            <div class="er-why-num">08</div>
            <div class="er-why-title">100% Hands-On</div>
            <div class="er-why-body">Experience real chef training with practical, kitchen-based learning in every class, every day.</div>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════
     REPUTATION  — original markup kept intact
═══════════════════════════════════════════ --}}
<section class="reputation-bg py-16 md:py-20 lg:py-24 relative overflow-hidden">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative z-10">
        <div class="text-center mb-12 md:mb-16 lg:mb-20">
            <h2 class="section-title font-playfair text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-medium text-white mb-4">
                Our Reputation
            </h2>
            <div class="section-title w-20 h-1 bg-gradient-brand mx-auto"></div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12 lg:gap-16">
            <div class="counter-item text-center">
                <div class="mb-4">
                    <span class="counter-number text-3xl md:text-4xl lg:text-5xl xl:text-5xl text-white font-inter" data-count="1000+">0</span>
                </div>
                <h3 class="font-poppins text-lg md:text-xl lg:text-2xl font-semibold text-gray-200 tracking-wide">Graduates</h3>
                <div class="w-12 h-0.5 bg-gradient-brand mx-auto mt-3"></div>
            </div>
            <div class="counter-item text-center">
                <div class="mb-4">
                    <span class="counter-number text-3xl md:text-4xl lg:text-5xl xl:text-5xl text-white font-inter" data-count="2002">0</span>
                </div>
                <h3 class="font-poppins text-lg md:text-xl lg:text-2xl font-semibold text-gray-200 tracking-wide">Year Founded</h3>
                <div class="w-12 h-0.5 bg-gradient-brand mx-auto mt-3"></div>
            </div>
            <div class="counter-item text-center">
                <div class="mb-4">
                    <span class="counter-number text-3xl md:text-4xl lg:text-5xl xl:text-5xl text-white font-inter" data-count="2">0</span>
                </div>
                <h3 class="font-poppins text-lg md:text-xl lg:text-2xl font-semibold text-gray-200 tracking-wide">Department</h3>
                <div class="w-12 h-0.5 bg-gradient-brand mx-auto mt-3"></div>
            </div>
            <div class="counter-item text-center">
                <div class="mb-4">
                    <span class="counter-number text-3xl md:text-4xl lg:text-5xl xl:text-5xl text-white font-inter" data-count="8">0</span>
                </div>
                <h3 class="font-poppins text-lg md:text-xl lg:text-2xl font-semibold text-gray-200 tracking-wide">Instructors</h3>
                <div class="w-12 h-0.5 bg-gradient-brand mx-auto mt-3"></div>
            </div>
        </div>
    </div>
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute top-10 left-10 w-2 h-2 bg-white opacity-20 animate-pulse"></div>
        <div class="absolute top-20 right-20 w-3 h-3 bg-gradient-brand opacity-30 animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-20 left-20 w-2 h-2 bg-white opacity-20 animate-pulse" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-10 right-10 w-3 h-3 bg-gradient-brand opacity-30 animate-pulse" style="animation-delay: 3s;"></div>
    </div>
</section>


{{-- ═══════════════════════════════════════════
     TESTIMONIALS  — light brand-tint bg (NOT black)
═══════════════════════════════════════════ --}}
<section class="er-testi" id="testimonial">
    <div class="er-testi-inner">
        <div class="er-reveal">
            <div class="er-label">
                <div class="er-label-line"></div>
                <span class="er-label-text">Testimonials</span>
            </div>
            <h2 style="font-family:'Playfair Display',serif; font-size:clamp(28px,3vw,44px); font-weight:600; color:#1a1a1a; line-height:1.15; margin-bottom:16px;">
                What Our Past Students<br>&amp; <span class="text-gradient-brand">Graduates</span> Are Saying
            </h2>
            <p class="er-testi-sub">Real stories from chefs, bakers, and food professionals who launched their careers with El Royalithos.</p>
            <div class="er-testi-nav">
                <button class="er-testi-btn" id="erTestiPrev" aria-label="Previous testimonial">←</button>
                <button class="er-testi-btn" id="erTestiNext" aria-label="Next testimonial">→</button>
            </div>
        </div>

        <div class="er-reveal er-d2">
            <span class="er-testi-quote">"</span>
            <p class="er-testi-text" id="erTestiText">
                The Professional Culinary Arts program transformed my passion for cooking into a rewarding career. The hands-on training and expert guidance helped me master fundamental techniques. I now run my own successful catering business!
            </p>
            <div class="er-testi-author">
                <div class="er-testi-avatar" id="erTestiAvatar">AM</div>
                <div>
                    <div class="er-testi-name" id="erTestiName">Akosua Mensah</div>
                    <div class="er-testi-role" id="erTestiRole">Owner, Golden Spoon Catering</div>
                </div>
            </div>
            <div class="er-testi-dots" id="erTestiDots">
                <button class="er-testi-dot active" data-i="0" aria-label="Testimonial 1"></button>
                <button class="er-testi-dot" data-i="1" aria-label="Testimonial 2"></button>
                <button class="er-testi-dot" data-i="2" aria-label="Testimonial 3"></button>
                <button class="er-testi-dot" data-i="3" aria-label="Testimonial 4"></button>
                <button class="er-testi-dot" data-i="4" aria-label="Testimonial 5"></button>
            </div>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════
     BLOG  — white bg (NOT black)
═══════════════════════════════════════════ --}}
@if($recentPosts && $recentPosts->count() > 0)
<section class="er-blog" id="home-blog">
    <div class="er-blog-header er-reveal">
        <div>
            <div class="er-label">
                <div class="er-label-line"></div>
                <span class="er-label-text">Culinary Blog</span>
            </div>
            <h2 style="font-family:'Playfair Display',serif; font-size:clamp(28px,3vw,44px); font-weight:600; color:#1a1a1a; margin-bottom:0;">
                Latest from Our Culinary <a href="{{ route('blog.index') }}" style="text-decoration:underline; color:inherit;">Blog</a>
            </h2>
            <p style="font-family:'Poppins',sans-serif; font-size:14px; color:#7a6e69; margin-top:10px; max-width:500px;">
                Explore tips, recipes, career advice, and insights from our expert chefs to help you grow in your culinary journey.
            </p>
        </div>
        <a class="er-blog-see-all" href="{{ route('blog.index') }}">See All Posts →</a>
    </div>

    <div class="er-blog-grid">
        @foreach($recentPosts as $post)
        <article class="er-blog-card er-reveal er-d{{ $loop->iteration }}">
            @if($post->featured_image)
                <img class="er-blog-card-img"
                     src="{{ asset('storage/' . $post->featured_image) }}"
                     alt="{{ $post->title }}" loading="lazy">
            @else
                <div class="er-blog-card-img" style="background:#f3e8ef; display:flex; align-items:center; justify-content:center;">
                    <span style="color:#a22a72; font-size:13px; font-family:'Poppins',sans-serif;">No Image</span>
                </div>
            @endif
            <div class="er-blog-cat">{{ $post->category->name }}</div>
            <h3 class="er-blog-title">
                <a href="{{ route('blog.show', $post->slug) }}">{{ Str::limit($post->title, 55) }}</a>
            </h3>
            <div class="er-blog-meta">
                {{ $post->author_name }} · {{ $post->published_at->format('d M Y') }}
            </div>
        </article>
        @endforeach
    </div>

    <div class="er-blog-more er-reveal">
        <a href="{{ route('blog.index') }}"
           class="inline-block px-8 py-4 bg-gradient-brand text-white font-medium hover:bg-gradient-brand-reverse transition-colors duration-200"
           style="font-family:'Poppins',sans-serif; font-size:13px; letter-spacing:.1em; text-transform:uppercase;">
            See More Posts
        </a>
    </div>
</section>
@endif


{{-- ═══════════════════════════════════════════
     LOCATION  — redesigned, cream bg
═══════════════════════════════════════════ --}}
<section class="er-location-wrap">
    <div class="er-location-inner">

        {{-- Info panel --}}
        <div class="er-location-info er-reveal">
            <div class="er-label" style="margin-bottom:20px;">
                <div class="er-label-line"></div>
                <span class="er-label-text">Find Us</span>
            </div>
            <a href="{{ route('lagos') }}" style="text-decoration:none;">
                <h2 class="er-loc-title">EL Royalithos<br><em>Lagos Campus</em></h2>
            </a>
            <p class="er-loc-subtitle">
                Our Lagos-based culinary academy offers hands-on training for aspiring chefs, bakers, and food lovers. Whether you're pursuing a chef certificate or part-time culinary classes, we welcome you.
            </p>

            <div class="er-loc-details">
                <div class="er-loc-row">
                    <div class="er-loc-icon-box">
                        <svg viewBox="0 0 24 24"><path d="M12 11.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z"/><path d="M12 22s8-7.5 8-13a8 8 0 10-16 0c0 5.5 8 13 8 13z"/></svg>
                    </div>
                    <div>
                        <div class="er-loc-lbl">Address</div>
                        <div class="er-loc-val">64, Ire-Akari Estate Road, Oludegun Bus Stop, Isolo, Lagos</div>
                    </div>
                </div>
                <div class="er-loc-row">
                    <div class="er-loc-icon-box">
                        <svg viewBox="0 0 24 24"><path d="M3 5a2 2 0 012-2h1.6a1 1 0 01.98.804l.42 2.52a1 1 0 01-.272.916l-1.2 1.2a16 16 0 006.32 6.32l1.2-1.2a1 1 0 01.916-.272l2.52.42a1 1 0 01.804.98V19a2 2 0 01-2 2h-.5C8.253 21 3 15.747 3 9.5V9a2 2 0 012-2z"/></svg>
                    </div>
                    <div>
                        <div class="er-loc-lbl">Phone</div>
                        <div class="er-loc-val">0802 334 3712 &nbsp;·&nbsp; 0802 716 8885</div>
                    </div>
                </div>
                <div class="er-loc-row">
                    <div class="er-loc-icon-box">
                        <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 7l9 6 9-6"/></svg>
                    </div>
                    <div>
                        <div class="er-loc-lbl">Email</div>
                        <div class="er-loc-val">royalithos@gmail.com</div>
                    </div>
                </div>
                <div class="er-loc-row">
                    <div class="er-loc-icon-box">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/></svg>
                    </div>
                    <div>
                        <div class="er-loc-lbl">Opening Hours</div>
                        <div class="er-loc-val">
                            Mon – Thurs: 10am – 3pm<br>
                            Saturdays (Part-time): 9am – 4pm<br>
                            Sunday: Closed
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Map panel --}}
        <div class="er-location-map-panel">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15855.735274821549!2d3.3039064915154888!3d6.530043123499863!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b8e5bfa3e219b%3A0xb5dad316207663cd!2sEL%20Royalithos%20Catering%20Institute!5e0!3m2!1sen!2sng!4v1750080954680!5m2!1sen!2sng"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                title="El Royalithos location on Google Maps"
            ></iframe>
        </div>

    </div>
</section>


{{-- ═══════════════════════════════════════════
     CTA BANNER  — brand gradient
═══════════════════════════════════════════ --}}
<section class="er-cta-banner">
    <p class="er-cta-eyebrow">Take the First Step</p>
    <h2 class="er-cta-title">Your Culinary Journey<br><em>Starts Here</em></h2>
    <div class="er-cta-actions">
        <a class="er-btn-white" href="{{ route('academy') }}">Apply Now</a>
        <a class="er-btn-ghost-white" href="{{ route('consultation') }}">Request Free Consultation →</a>
    </div>
</section>


{{-- ═══════════════════════════════════════════
     JS — reveal + testimonials
═══════════════════════════════════════════ --}}
<script>
(function () {
  // Scroll reveals
  var revEls = document.querySelectorAll('.er-reveal');
  if ('IntersectionObserver' in window) {
    var ro = new IntersectionObserver(function(entries){
      entries.forEach(function(e){ if (e.isIntersecting) e.target.classList.add('er-visible'); });
    }, { threshold: 0.1 });
    revEls.forEach(function(el){ ro.observe(el); });
  } else {
    revEls.forEach(function(el){ el.classList.add('er-visible'); });
  }

  // Testimonials
  var data = [
    { text: "The Professional Culinary Arts program transformed my passion for cooking into a rewarding career. The hands-on training and expert guidance helped me master fundamental techniques. I now run my own successful catering business!",
      name: "Akosua Mensah", role: "Owner, Golden Spoon Catering", avatar: "AM" },
    { text: "The Pastry and Baking Mastery course exceeded all my expectations. The instructors were incredibly knowledgeable, and the practical sessions gave me the confidence to create beautiful desserts. I've since opened my own bakery and couldn't be happier!",
      name: "Sarah Coleman", role: "Master Baker & Pastry Chef", avatar: "SC" },
    { text: "The Event Catering Management program gave me the skills to handle large-scale events with confidence. From menu planning to execution, I learned everything needed to deliver exceptional catering services. My business has grown tremendously since graduation!",
      name: "Kwame Asante", role: "Event Catering Director", avatar: "KA" },
    { text: "The International Cuisine Specialization opened my eyes to flavors from around the world. The cultural immersion and authentic cooking techniques have made me a more versatile chef. My clients love the diverse menu options I can now offer!",
      name: "Fatima Mohammed", role: "Executive Chef, Fusion Cuisine", avatar: "FM" },
    { text: "The Food Safety and Kitchen Management course was exactly what I needed to elevate my culinary career. The comprehensive training on hygiene standards and efficient kitchen operations has made me a more professional and reliable chef.",
      name: "Emmanuel Osei", role: "Head Chef, Premier Hotels", avatar: "EO" }
  ];
  var ti = 0;
  var elText   = document.getElementById('erTestiText');
  var elName   = document.getElementById('erTestiName');
  var elRole   = document.getElementById('erTestiRole');
  var elAvatar = document.getElementById('erTestiAvatar');
  var dots     = document.querySelectorAll('.er-testi-dot');

  function show(i) {
    ti = (i + data.length) % data.length;
    var d = data[ti];
    if (elText)   elText.textContent   = '\u201C' + d.text + '\u201D';
    if (elName)   elName.textContent   = d.name;
    if (elRole)   elRole.textContent   = d.role;
    if (elAvatar) elAvatar.textContent = d.avatar;
    dots.forEach(function(dot, idx){ dot.classList.toggle('active', idx === ti); });
  }

  var btnNext = document.getElementById('erTestiNext');
  var btnPrev = document.getElementById('erTestiPrev');
  if (btnNext) btnNext.addEventListener('click', function(){ show(ti + 1); });
  if (btnPrev) btnPrev.addEventListener('click', function(){ show(ti - 1); });
  dots.forEach(function(dot){ dot.addEventListener('click', function(){ show(+dot.dataset.i); }); });
  setInterval(function(){ show(ti + 1); }, 6000);
})();
</script>

@endsection