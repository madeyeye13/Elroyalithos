{{-- resources/views/components/seo-head.blade.php --}}
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- Basic SEO Meta Tags --}}
    <title>{{ $seo['title'] ?? config('app.name') }}</title>
    <meta name="description" content="{{ $seo['description'] ?? 'Default description' }}">
    
    @if(!empty($seo['keywords']))
        <meta name="keywords" content="{{ is_array($seo['keywords']) ? implode(', ', $seo['keywords']) : $seo['keywords'] }}">
    @endif
    
    {{-- Author and robots --}}
    @if(!empty($seo['author']))
        <meta name="author" content="{{ $seo['author'] }}">
    @endif
    <meta name="robots" content="index, follow">
    
    {{-- Canonical URL --}}
    <link rel="canonical" href="{{ $seo['canonical_url'] ?? url()->current() }}">
    
    {{-- Open Graph Meta Tags --}}
    <meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
    <meta property="og:title" content="{{ $seo['og_title'] ?? $seo['title'] ?? config('app.name') }}">
    <meta property="og:description" content="{{ $seo['og_description'] ?? $seo['description'] ?? 'Default description' }}">
    <meta property="og:url" content="{{ $seo['canonical_url'] ?? url()->current() }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    
    @if(!empty($seo['og_image']))
        <meta property="og:image" content="{{ $seo['og_image'] }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="{{ $seo['og_title'] ?? $seo['title'] }}">
    @endif
    
    {{-- Article specific Open Graph tags --}}
    @if(!empty($seo['published_time']))
        <meta property="article:published_time" content="{{ $seo['published_time'] }}">
    @endif
    @if(!empty($seo['modified_time']))
        <meta property="article:modified_time" content="{{ $seo['modified_time'] }}">
    @endif
    @if(!empty($seo['author']))
        <meta property="article:author" content="{{ $seo['author'] }}">
    @endif
    @if(!empty($seo['section']))
        <meta property="article:section" content="{{ $seo['section'] }}">
    @endif
    
    {{-- Twitter Card Meta Tags --}}
    <meta name="twitter:card" content="{{ $seo['twitter_card'] ?? 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $seo['twitter_title'] ?? $seo['title'] ?? config('app.name') }}">
    <meta name="twitter:description" content="{{ $seo['twitter_description'] ?? $seo['description'] ?? 'Default description' }}">
    
    @if(!empty($seo['twitter_image']))
        <meta name="twitter:image" content="{{ $seo['twitter_image'] }}">
        <meta name="twitter:image:alt" content="{{ $seo['twitter_title'] ?? $seo['title'] }}">
    @endif
    
    @if(config('services.twitter.username'))
        <meta name="twitter:site" content="@{{ config('services.twitter.username') }}">
        <meta name="twitter:creator" content="@{{ config('services.twitter.username') }}">
    @endif
    
    {{-- Additional SEO Tags --}}
    <meta name="theme-color" content="#ffffff">
    <meta name="msapplication-TileColor" content="#ffffff">
    
    {{-- Reading time for blog posts --}}
    @if(!empty($seo['reading_time']))
        <meta name="article:reading_time" content="{{ $seo['reading_time'] }}">
    @endif
    
    {{-- Language --}}
    <meta name="language" content="en-US">
    <meta http-equiv="content-language" content="en-US">
    
    {{-- Preconnect to external domains --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    
    {{-- RSS Feed --}}
    <link rel="alternate" type="application/rss+xml" title="{{ config('app.name') }} RSS Feed" href="{{ url('/blog/rss') }}">
    
    {{-- Structured Data --}}
    @if(!empty($seo['structured_data']))
        <script type="application/ld+json">
            {!! json_encode($seo['structured_data'], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    @endif
    
    {{-- FAQ Schema --}}
    @if(!empty($faqSchema))
        <script type="application/ld+json">
            {!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    @endif
    
    {{-- HowTo Schema --}}
    @if(!empty($howToSchema))
        <script type="application/ld+json">
            {!! json_encode($howToSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    @endif
    
    {{-- Breadcrumb Schema --}}
    @if(!empty($breadcrumbs) && count($breadcrumbs) > 1)
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [
                @foreach($breadcrumbs as $index => $breadcrumb)
                {
                    "@type": "ListItem",
                    "position": {{ $index + 1 }},
                    "name": "{{ $breadcrumb['title'] }}",
                    "item": "{{ $breadcrumb['url'] }}"
                }@if(!$loop->last),@endif
                @endforeach
            ]
        }
        </script>
    @endif
    
    {{-- Additional CSS/JS can be yielded here --}}
    @stack('head')
</head>