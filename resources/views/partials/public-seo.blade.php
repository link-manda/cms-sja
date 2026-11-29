@php
    $seoTitle = $title ?? setting('site_title', 'Construction Company in Bali | PT Sistem Jaya Abadi');
    $seoDescription = $description ?? setting('site_description', 'Bali-based general contractor for villa, residential, commercial, and civil construction projects across Indonesia.');
    $seoUrl = $url ?? url()->current();
    $seoImage = $image ?? asset('assets/hero_villa.jpg');
    $seoImageAlt = $imageAlt ?? $seoTitle;
@endphp

<meta name="description" content="{{ $seoDescription }}">
<meta name="robots" content="{{ $robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
<link rel="canonical" href="{{ $seoUrl }}">
<meta property="og:type" content="{{ $type ?? 'website' }}">
<meta property="og:site_name" content="PT Sistem Jaya Abadi">
<meta property="og:locale" content="{{ app()->getLocale() === 'id' ? 'id_ID' : 'en_US' }}">
@if (request()->routeIs('home') || request()->routeIs('id.home'))
    <meta property="og:locale:alternate" content="{{ app()->getLocale() === 'id' ? 'en_US' : 'id_ID' }}">
@endif
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:image:alt" content="{{ $seoImageAlt }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoImage }}">
<meta name="twitter:image:alt" content="{{ $seoImageAlt }}">
