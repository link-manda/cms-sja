<meta charset="utf-8" />
<meta content="width=device-width, initial-scale=1.0" name="viewport" />
<meta http-equiv="content-language" content="{{ str_replace('_', '-', app()->getLocale()) }}" />
<title>{{ $pageTitle ?? setting('site_title', 'Construction Company in Bali | PT Sistem Jaya Abadi') }}</title>

@php
    $hreflangAlternates = $seoAlternates ?? locale_alternates();
@endphp

@include('partials.public-seo', [
    'title' => $seoTitle ?? ($pageTitle ?? null),
    'description' => $seoDescription ?? null,
    'url' => $seoUrl ?? null,
    'image' => $seoImage ?? null,
    'type' => $seoType ?? 'website',
    'alternates' => $hreflangAlternates,
    'robots' => $seoRobots ?? null,
])

@foreach ($hreflangAlternates as $hreflang => $href)
    <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $href }}">
@endforeach

<link rel="icon" type="image/png" href="{{ asset('assets/logo-256.png') }}" />

@php
    $siteUrl = rtrim(url('/'), '/');
    $phone = preg_replace('/[^0-9+]/', '', (string) setting('contact_whatsapp', ''));
    if (str_starts_with($phone, '0')) {
        $phone = '+62'.substr($phone, 1);
    } elseif (str_starts_with($phone, '62')) {
        $phone = '+'.$phone;
    }

    $companyAddress = trim((string) setting('company_address', ''));
    $addressSchema = [
        '@type' => 'PostalAddress',
        'streetAddress' => $companyAddress,
        'addressCountry' => 'ID',
    ];
    if (stripos($companyAddress, 'Denpasar') !== false) {
        $addressSchema['addressLocality'] = 'Denpasar';
    }
    if (stripos($companyAddress, 'Bali') !== false) {
        $addressSchema['addressRegion'] = 'Bali';
    }
    if (preg_match('/\b(\d{5})\b/', $companyAddress, $postalCodeMatch)) {
        $addressSchema['postalCode'] = $postalCodeMatch[1];
    }

    $organizationSchema = [
        '@context' => 'https://schema.org',
        '@type' => ['Organization', 'GeneralContractor'],
        '@id' => $siteUrl.'/#organization',
        'name' => 'PT Sistem Jaya Abadi',
        'url' => $siteUrl,
        'logo' => asset('assets/logo-256.png'),
        'image' => asset('assets/hero_villa.jpg'),
        'areaServed' => [
            '@type' => 'Country',
            'name' => 'Indonesia',
        ],
        'description' => app()->getLocale() === 'en'
            ? setting('site_description', 'Professional contractors for premium, on-time construction and engineering developments.')
            : __('public.seo.description'),
    ];

    if ($companyAddress !== '') {
        $organizationSchema['address'] = $addressSchema;
    }

    if ($email = setting('contact_email')) {
        $organizationSchema['email'] = $email;
    }

    if ($phone) {
        $organizationSchema['telephone'] = $phone;
        $organizationSchema['contactPoint'] = [
            '@type' => 'ContactPoint',
            'telephone' => $phone,
            'contactType' => 'customer service',
            'availableLanguage' => ['English', 'Indonesian', 'Spanish', 'Russian'],
        ];
    }

    $sameAs = array_values(array_filter([
        setting('social_instagram'),
        setting('social_linkedin'),
    ]));
    if ($sameAs !== []) {
        $organizationSchema['sameAs'] = $sameAs;
    }

    $websiteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        '@id' => $siteUrl.'/#website',
        'url' => $siteUrl,
        'name' => 'PT Sistem Jaya Abadi',
        'publisher' => ['@id' => $siteUrl.'/#organization'],
        'inLanguage' => str_replace('_', '-', app()->getLocale()),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

<!-- Self-hosted fonts: eliminate third-party render-blocking requests. -->
<link rel="preload" href="{{ asset('fonts/syne-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/plus-jakarta-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/material-symbols-outlined-v2.woff2') }}" as="font" type="font/woff2" crossorigin>
@if (app()->getLocale() === 'ru')
    <link rel="preload" href="{{ asset('fonts/manrope-cyrillic.woff2') }}" as="font" type="font/woff2" crossorigin>
@endif

@vite('resources/css/public.css')

<style>
    /* Self-hosted Material Symbols subset (only icons used by public pages). */
    @font-face {
        font-family: 'Material Symbols Outlined';
        font-style: normal;
        font-weight: 400 700;
        font-display: swap;
        src: url('{{ asset('fonts/material-symbols-outlined-v2.woff2') }}') format('woff2');
    }

    .material-symbols-outlined {
        font-family: 'Material Symbols Outlined';
        font-weight: normal;
        font-style: normal;
        font-size: 24px;
        line-height: 1;
        letter-spacing: normal;
        text-transform: none;
        display: inline-block;
        white-space: nowrap;
        word-wrap: normal;
        direction: ltr;
        -webkit-font-feature-settings: 'liga';
        -webkit-font-smoothing: antialiased;
        font-variation-settings: 'FILL' 0, 'GRAD' 0, 'opsz' 24;
    }

    /* Architectural Base Foundations */
    :root {
        --color-bg: #FAF9F6;
        --color-primary: #11161B;
        --color-secondary: #D9531E;
        font-feature-settings: 'cv02', 'cv03', 'cv04', 'cv11';
    }

    body {
        font-family: 'Plus Jakarta Sans', 'Manrope', sans-serif;
        background-color: var(--color-bg);
        color: var(--color-primary);
        letter-spacing: -0.012em;
    }

    /* Ambient Spatial Glow Orbs */
    .ambient-mesh-1 {
        position: fixed;
        top: -8%;
        left: -6%;
        width: 48vw;
        height: 48vw;
        background: radial-gradient(circle, rgba(217, 83, 30, 0.045) 0%, rgba(250, 249, 246, 0) 70%);
        z-index: -1;
        pointer-events: none;
    }

    .ambient-mesh-2 {
        position: fixed;
        bottom: -10%;
        right: -8%;
        width: 55vw;
        height: 55vw;
        background: radial-gradient(circle, rgba(13, 92, 58, 0.038) 0%, rgba(250, 249, 246, 0) 70%);
        z-index: -1;
        pointer-events: none;
    }

    /* Glassmorphic Double-Bezel Panels */
    .glass-pill {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.8);
        box-shadow: 0 10px 30px -5px rgba(17, 22, 27, 0.05), 0 0 0 1px rgba(17, 22, 27, 0.04);
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.7);
        box-shadow: 0 16px 40px -10px rgba(17, 22, 27, 0.04), 0 0 0 1px rgba(17, 22, 27, 0.035);
    }

    /* Custom Micro-Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    ::-webkit-scrollbar-track {
        background: #FAF9F6;
    }
    ::-webkit-scrollbar-thumb {
        background: #CBD5E1;
        border-radius: 9999px;
        border: 2px solid #FAF9F6;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #94A3B8;
    }
</style>

@include('partials.public-animations')
