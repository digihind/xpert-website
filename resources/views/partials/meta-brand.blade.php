@php
    use App\Support\Seo;

    $pageTitle = trim($__env->yieldContent('title', Seo::siteName()));
    $documentTitle = trim($__env->yieldContent('document_title', ''));
    if ($documentTitle === '') {
        $documentTitle = str_contains(mb_strtolower($pageTitle), mb_strtolower(Seo::siteName()))
            ? $pageTitle
            : $pageTitle.' — '.Seo::siteName();
    }

    $metaDescription = trim($__env->yieldContent('meta_description', Seo::defaultDescription()));
    if (mb_strlen($metaDescription) > 160) {
        $metaDescription = mb_substr($metaDescription, 0, 157).'…';
    }

    $canonical = trim($__env->yieldContent('canonical', url()->current()));
    $robots = trim($__env->yieldContent('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'));
    $ogType = trim($__env->yieldContent('og_type', 'website'));
    $ogImage = trim($__env->yieldContent('og_image', Seo::defaultOgImage()));
    if ($ogImage !== '' && ! preg_match('#^https?://#i', $ogImage)) {
        $ogImage = url(ltrim($ogImage, '/'));
    }
    $ogUrl = $canonical !== '' ? $canonical : url()->current();
@endphp
<title>{{ $documentTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<meta name="robots" content="{{ $robots }}">
<meta name="googlebot" content="{{ $robots }}">
<meta name="author" content="{{ Seo::siteName() }}">
<meta name="theme-color" content="#9B1B2E">
<meta name="format-detection" content="telephone=yes">
<meta name="geo.region" content="IN-JH">
<meta name="geo.placename" content="Jamshedpur">
<link rel="canonical" href="{{ $ogUrl }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<link rel="alternate" hreflang="en-IN" href="{{ $ogUrl }}">
<link rel="alternate" hreflang="x-default" href="{{ $ogUrl }}">

<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

<meta property="og:locale" content="en_IN">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:site_name" content="{{ Seo::siteName() }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ $ogUrl }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:secure_url" content="{{ $ogImage }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ Seo::siteName() }} — {{ Seo::tagline() }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">

@stack('seo_meta')

@php
    $jsonLd = [
        \App\Support\Seo::organizationSchema(),
        \App\Support\Seo::websiteSchema(),
        \App\Support\Seo::localBusinessSchema(),
    ];
@endphp
@foreach ($jsonLd as $schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP) !!}</script>
@endforeach
@stack('json_ld')
