@php
    $seoTitle = $title ?? setting('site_title', 'PT Sistem Jaya Abadi - Professional Contractor');
    $seoDescription = $description ?? setting('site_description', 'Professional contractors for premium, on-time construction projects.');
    $seoUrl = $url ?? url()->current();
    $seoImage = $image ?? asset('assets/logo.png');
    $seoImageAlt = $imageAlt ?? $seoTitle;
@endphp

<meta name="description" content="{{ $seoDescription }}">
<meta name="robots" content="{{ $robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
<link rel="canonical" href="{{ $seoUrl }}">
<meta property="og:type" content="{{ $type ?? 'website' }}">
<meta property="og:site_name" content="PT Sistem Jaya Abadi">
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
