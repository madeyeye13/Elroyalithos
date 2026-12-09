@extends('layouts.app')

@section('title', 'Professional Culinary Courses in Lagos | El Royalithos Academy')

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

  /* ── HERO ── */
  .ac-hero {
    position: relative;
    min-height: 70vh;
    display: flex; align-items: center; justify-content: center;
    background: url('/image/corimage.jpg') center top / cover no-repeat;
    overflow: hidden;
  }
  @media (min-width: 1024px) { .ac-hero { min-height: 100vh; background-position: center top; } }

  .ac-hero-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(
      to bottom,
      rgba(10,3,6,.55) 0%,
      rgba(10,3,6,.3)  50%,
      rgba(10,3,6,.78) 100%
    );
  }
  .ac-hero-content {
    position: relative; z-index: 2;
    text-align: center; padding: 0 24px;
    max-width: 760px; margin: 0 auto;
  }
  .ac-breadcrumb {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: var(--font-1); font-size: 12px; letter-spacing: .1em;
    color: rgba(255,255,255,.65); margin-bottom: 28px;
  }
  .ac-breadcrumb a { color: rgba(255,255,255,.65); text-decoration: none; transition: color .3s; }
  .ac-breadcrumb a:hover { color: #fff; }
  .ac-breadcrumb-sep { color: rgba(255,255,255,.3); }
  .ac-hero-eyebrow {
    display: inline-flex; align-items: center; gap: 14px; margin-bottom: 22px;
  }
  .ac-hero-eyebrow-line {
    width: 44px; height: 1px;
    background: linear-gradient(to right, #a22a72, #e31f21); display: block;
  }
  .ac-hero-eyebrow-text {
    font-family: var(--font-1); font-size: 11px;
    letter-spacing: .28em; text-transform: uppercase; color: rgba(255,255,255,.75);
  }
  .ac-hero-title {
    font-family: var(--font-3); font-size: clamp(52px,8vw,100px);
    font-weight: 400; line-height: .95; color: #fff; margin-bottom: 20px;
  }
  .ac-hero-title em {
    font-style: italic;
    background: var(--brand-grad); -webkit-background-clip: text;
    -webkit-text-fill-color: transparent; background-clip: text;
  }
  .ac-hero-sub {
    font-family: var(--font-2); font-size: clamp(15px,2vw,20px);
    color: rgba(255,255,255,.82); line-height: 1.6; margin-bottom: 36px;
  }
  .ac-hero-divider { display: flex; align-items: center; justify-content: center; gap: 16px; }
  .ac-hero-divider-line { width: 56px; height: 1px; background: rgba(255,255,255,.25); }
  .ac-hero-divider-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--brand-grad); }

  /* ── COURSES SECTION ── */
  .ac-courses { background: var(--cream); padding: 100px 48px; }
  .ac-courses-top {
    max-width: 1200px; margin: 0 auto 64px; text-align: center;
  }
  .ac-label {
    display: inline-flex; align-items: center; gap: 12px; margin-bottom: 20px;
  }
  .ac-label-line { width: 32px; height: 1px; background: var(--brand-purple); }
  .ac-label-text {
    font-family: var(--font-1); font-size: 11px;
    letter-spacing: .25em; text-transform: uppercase; color: var(--brand-purple);
  }
  .ac-section-title {
    font-family: var(--font-3); font-size: clamp(32px,3.5vw,52px);
    font-weight: 400; line-height: 1.1; color: var(--text-dark); margin-bottom: 16px;
  }
  .ac-section-title em { font-style: italic; color: var(--brand-purple); }
  .ac-section-divider {
    width: 64px; height: 2px; background: var(--brand-grad);
    margin: 0 auto 20px;
  }
  .ac-section-sub {
    font-family: var(--font-2); font-size: 15px; line-height: 1.7;
    color: var(--text-muted); max-width: 600px; margin: 0 auto;
  }

  /* Course grid — same tile system as homepage */
  .ac-courses-grid {
    max-width: 1200px; margin: 0 auto;
    display: grid; grid-template-columns: repeat(4,1fr);
    gap: 1px; background: rgba(162,42,114,.12);
    margin-bottom: 48px;
  }
  .ac-course-tile {
    background: var(--cream); display: flex; flex-direction: column;
    transition: background .3s; overflow: hidden;
  }
  .ac-course-tile:hover { background: #ede4ea; }
  .ac-course-tile-img-wrap { overflow: hidden; position: relative; }
  .ac-course-tile-img {
    width: 100%; height: 240px; object-fit: cover; display: block;
    filter: saturate(.85); transition: filter .5s, transform .5s;
  }
  .ac-course-tile:hover .ac-course-tile-img { filter: saturate(1); transform: scale(1.04); }
  .ac-cert-badge {
    position: absolute; top: 14px; left: 14px;
    background: var(--brand-grad); color: #fff;
    font-family: var(--font-1); font-size: 10px; font-weight: 500;
    letter-spacing: .15em; text-transform: uppercase; padding: 5px 12px;
    display: flex; align-items: center; gap: 6px;
  }
  .ac-cert-badge svg { width: 14px; height: 14px; fill: currentColor; }
  .ac-course-tile-body {
    padding: 26px 28px 30px; display: flex; flex-direction: column; flex: 1;
    border-top: 2px solid transparent; transition: border-color .3s;
  }
  .ac-course-tile:hover .ac-course-tile-body { border-top-color: var(--brand-purple); }
  .ac-course-tile-title {
    font-family: var(--font-3); font-size: 20px; font-weight: 600;
    color: var(--text-dark); margin-bottom: 10px; line-height: 1.25;
  }
  .ac-course-tile-desc {
    font-family: var(--font-2); font-size: 13px; line-height: 1.7;
    color: var(--text-muted); margin-bottom: 20px; flex: 1;
  }
  .ac-course-tile-link {
    display: inline-block; background: var(--brand-grad); color: #fff;
    font-family: var(--font-2); font-size: 11px; font-weight: 500;
    letter-spacing: .15em; text-transform: uppercase;
    padding: 12px 20px; text-decoration: none; text-align: center;
    transition: opacity .3s;
  }
  .ac-course-tile-link:hover { opacity: .88; }
  .ac-empty {
    grid-column: 1/-1; text-align: center; padding: 64px 0;
    font-family: var(--font-2); font-size: 16px; color: var(--text-muted);
  }

  /* See More button */
  .ac-see-more { max-width: 1200px; margin: 0 auto; text-align: center; }
  .ac-see-more-btn {
    display: inline-flex; align-items: center; gap: 10px;
    font-family: var(--font-1); font-size: 11px; font-weight: 500;
    letter-spacing: .18em; text-transform: uppercase;
    color: var(--brand-purple); background: none;
    border: 1px solid rgba(162,42,114,.4); padding: 14px 32px;
    cursor: pointer; transition: all .3s;
  }
  .ac-see-more-btn:hover { background: var(--brand-purple); color: #fff; }
  .ac-see-more-btn svg { width: 16px; height: 16px; fill: currentColor; }

  /* Reveal animations */
  .ac-reveal {
    opacity: 0; transform: translateY(30px);
    transition: opacity .75s ease, transform .75s ease;
  }
  .ac-reveal.ac-visible { opacity: 1; transform: translateY(0); }
  .ac-d1 { transition-delay: .1s; }
  .ac-d2 { transition-delay: .2s; }
  .ac-d3 { transition-delay: .3s; }
  .ac-d4 { transition-delay: .4s; }

  @media (max-width: 1023px) {
    .ac-courses { padding: 64px 24px; }
    .ac-courses-grid { grid-template-columns: repeat(2,1fr); }
  }
  @media (max-width: 639px) {
    .ac-courses-grid { grid-template-columns: 1fr; }
  }
</style>


{{-- ══ HERO ══ --}}
<section class="ac-hero">
    <div class="ac-hero-overlay"></div>
    <div class="ac-hero-content">
        <nav class="ac-breadcrumb" aria-label="Breadcrumb">
            <a href="/">Home</a>
            <span class="ac-breadcrumb-sep">›</span>
            <span style="color:#fff;">Academy</span>
        </nav>
        <div class="ac-hero-eyebrow">
            <span class="ac-hero-eyebrow-line"></span>
            <span class="ac-hero-eyebrow-text">Professional Culinary Training</span>
            <span class="ac-hero-eyebrow-line"></span>
        </div>
        <h1 class="ac-hero-title">Academy</h1>
        <p class="ac-hero-sub">Learn from the kitchen masters — from basics to brilliance.</p>
        <div class="ac-hero-divider">
            <div class="ac-hero-divider-line"></div>
            <div class="ac-hero-divider-dot"></div>
            <div class="ac-hero-divider-line"></div>
        </div>
    </div>
</section>


{{-- ══ COURSES ══ --}}
<section id="course-section" class="ac-courses">

    <div class="ac-courses-top ac-reveal">
        <div class="ac-label" style="justify-content:center;">
            <div class="ac-label-line"></div>
            <span class="ac-label-text">Our Courses</span>
            <div class="ac-label-line"></div>
        </div>
        <h2 class="ac-section-title">
            Master Culinary <em>Excellence</em>
        </h2>
        <div class="ac-section-divider"></div>
        <p class="ac-section-sub">
            Elevate your culinary skills with our comprehensive catering courses designed by industry professionals.
        </p>
    </div>

    <div class="ac-courses-grid" id="courses-grid">
        @forelse($courses as $course)
        <div class="ac-course-tile ac-reveal ac-d{{ min($loop->iteration, 4) }}">
            <div class="ac-course-tile-img-wrap">
                {!! $course->getResponsiveImageHtml('ac-course-tile-img') !!}
                @if($course->has_certificate)
                    <div class="ac-cert-badge">
                        <svg viewBox="0 0 24 24"><path d="M17 15.2454V22.1169C17 22.393 16.7761 22.617 16.5 22.617C16.4094 22.617 16.3205 22.5923 16.2428 22.5457L12 20L7.75725 22.5457C7.52046 22.6877 7.21333 22.6109 7.07125 22.3742C7.02463 22.2964 7 22.2075 7 22.1169V15.2454C5.17107 13.7793 4 11.5264 4 9C4 4.58172 7.58172 1 12 1C16.4183 1 20 4.58172 20 9C20 11.5264 18.8289 13.7793 17 15.2454ZM9 16.4185V19.4676L12 17.6676L15 19.4676V16.4185C14.0736 16.7935 13.0609 17 12 17C10.9391 17 9.92643 16.7935 9 16.4185ZM12 15C15.3137 15 18 12.3137 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 12.3137 8.68629 15 12 15Z"/></svg>
                        Certificate
                    </div>
                @endif
            </div>
            <div class="ac-course-tile-body">
                <div class="ac-course-tile-title">{{ $course->title }}</div>
                <div class="ac-course-tile-desc">
                    {{ $course->short_description ?: Str::limit($course->description, 120) }}
                </div>
                <a href="{{ route('academy.course.details', $course->slug) }}" class="ac-course-tile-link">
                    View Details
                </a>
            </div>
        </div>
        @empty
        <div class="ac-empty">No courses available at the moment.</div>
        @endforelse
    </div>

    @if($courses->count() > 8)
    <div class="ac-see-more ac-reveal">
        <button class="ac-see-more-btn">
            See More Courses
            <svg viewBox="0 0 24 24"><path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"/></svg>
        </button>
    </div>
    @endif

</section>


<script>
(function(){
  var els = document.querySelectorAll('.ac-reveal');
  if ('IntersectionObserver' in window) {
    var ro = new IntersectionObserver(function(entries){
      entries.forEach(function(e){ if(e.isIntersecting) e.target.classList.add('ac-visible'); });
    }, { threshold: 0.1 });
    els.forEach(function(el){ ro.observe(el); });
  } else {
    els.forEach(function(el){ el.classList.add('ac-visible'); });
  }
})();
</script>

@endsection