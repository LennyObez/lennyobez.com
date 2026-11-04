<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#0D0D1A" media="(prefers-color-scheme: dark)">
<meta name="theme-color" content="#FFFFFF" media="(prefers-color-scheme: light)">

{{-- Covers the first paint when the page was reached through a world transition. External and deferred so
     script-src stays 'self' with no nonce; it is pure ornament, skipped under reduced motion, and the page renders
     normally if it runs after paint. --}}
<script src="/assets/wipe-arrive.min.js?v={{ @filemtime(public_path('assets/wipe-arrive.min.js')) }}" defer></script>

<title>{{ $metaTitle ?? 'Lenny Obez' }}</title>
<meta name="description" content="{{ $metaDescription ?? '' }}">
{{-- max-image-preview:large allows large image previews in search results (harmless on noindex pages). --}}
<meta name="robots" content="{{ $metaRobots ?? 'index, follow' }}, max-image-preview:large">

@if(isset($canonicalUrl))
<link rel="canonical" href="{{ $canonicalUrl }}">
@endif

@foreach(($hreflangs ?? []) as $hl => $url)
<link rel="alternate" hreflang="{{ $hl }}" href="{{ $url }}">
@endforeach
@if(isset($hreflangs['en']))
<link rel="alternate" hreflang="x-default" href="{{ $hreflangs['en'] }}">
@endif
{{-- Legacy geo tags for search engines and audit tools that ignore the GeoCoordinates JSON-LD; keep them equal
     to the LocalBusiness node in PageController. --}}
<meta name="geo.region" content="BE-WLG">
<meta name="geo.placename" content="Huy">
<meta name="geo.position" content="50.5187;5.2391">
<meta name="ICBM" content="50.5187, 5.2391">
<link rel="llms" type="text/plain" href="/llms.txt">
<link rel="alternate" type="text/plain" title="llms.txt" href="/llms.txt">
{{-- Feed for the current locale: /feed.xml is English, /{locale}/feed.xml the localized feed. --}}
<link rel="alternate" type="application/rss+xml" title="Lenny Obez · Blog" href="{{ ($locale ?? 'en') === 'en' ? '/feed.xml' : '/' . ($locale ?? 'en') . '/feed.xml' }}">

<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:title" content="{{ $metaTitle ?? 'Lenny Obez' }}">
<meta property="og:description" content="{{ $metaDescription ?? '' }}">
@if(isset($canonicalUrl))
<meta property="og:url" content="{{ $canonicalUrl }}">
@endif
<meta property="og:image" content="{{ $ogImage ?? '/assets/og/default.png' }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:type" content="image/png">
<meta property="og:image:alt" content="{{ $metaTitle ?? 'Lenny Obez' }}">
<meta property="og:locale" content="{{ $ogLocale ?? 'en_US' }}">
@foreach(($ogLocaleAlternates ?? []) as $altLocale)
<meta property="og:locale:alternate" content="{{ $altLocale }}">
@endforeach
<meta property="og:site_name" content="Lenny Obez">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $metaTitle ?? 'Lenny Obez' }}">
<meta name="twitter:description" content="{{ $metaDescription ?? '' }}">
<meta name="twitter:image" content="{{ $ogImage ?? '/assets/og/default.png' }}">

{{-- Bump ?v= on any favicon change, so browsers and search engines refetch it instead of waiting out their
     favicon cache. --}}
<link rel="icon" href="/favicon.ico?v=2" sizes="any">
<link rel="icon" type="image/svg+xml" href="/favicon.svg?v=2">
<link rel="icon" type="image/png" sizes="48x48" href="/favicon-48.png?v=2">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png?v=2">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16.png?v=2">
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=2">
<link rel="mask-icon" href="/favicon-mono.svg" color="#0039CB">
<link rel="manifest" href="/site.webmanifest">
<script src="/assets/favicon.min.js?v={{ @filemtime(public_path('assets/favicon.min.js')) }}" defer></script>

{{-- Deliberately render-blocking and deliberately first: it stamps .is-apple so
     the shortcut hint paints the right modifier once. ~200 bytes, same-origin,
     cached immutably. Inline would need a CSP nonce we do not have. --}}
<script src="/assets/head-init.min.js?v={{ @filemtime(public_path('assets/head-init.min.js')) }}"></script>
<link rel="preload" as="font" type="font/woff2" href="/assets/fonts/montserrat-var.woff2" crossorigin>
<link rel="preload" as="font" type="font/woff2" href="/assets/fonts/redhattext-var.woff2" crossorigin>
{{-- Fetches the module screens.min.js imports in parallel instead of after it. Deliberately unversioned: a
     modulepreload only matches a byte-identical URL, and the compiled import is the bare "./util.min.js", so a
     ?v= here would download the file twice. --}}
<link rel="modulepreload" href="/assets/util.min.js">
@if($isHome ?? false)
{{-- LCP: imagesrcset/imagesizes must stay identical to the triptych <img> in home.pulse.php, or the preload
     and the image pick different candidates and download twice. Phones stack the triptych, so only the first
     image is above the fold there; the other two preloads apply from 761px. --}}
<link rel="preload" as="image" type="image/avif" imagesrcset="/assets/images/worlds/development-480.avif 480w, /assets/images/worlds/development-800.avif 800w, /assets/images/worlds/development-1080.avif 1080w, /assets/images/worlds/development-1300.avif 1300w, /assets/images/worlds/development-1600.avif 1600w, /assets/images/worlds/development-2000.avif 2000w, /assets/images/worlds/development-2600.avif 2600w, /assets/images/worlds/development-3000.avif 3000w" imagesizes="(max-width: 760px) max(100vw, 48vh), max(55vw, 120vh)">
<link rel="preload" as="image" type="image/avif" media="(min-width: 761px)" imagesrcset="/assets/images/worlds/photography-480.avif 480w, /assets/images/worlds/photography-800.avif 800w, /assets/images/worlds/photography-1080.avif 1080w, /assets/images/worlds/photography-1300.avif 1300w, /assets/images/worlds/photography-1600.avif 1600w, /assets/images/worlds/photography-2000.avif 2000w, /assets/images/worlds/photography-2600.avif 2600w, /assets/images/worlds/photography-3000.avif 3000w" imagesizes="max(55vw, 120vh)">
<link rel="preload" as="image" type="image/avif" media="(min-width: 761px)" imagesrcset="/assets/images/worlds/explore-480.avif 480w, /assets/images/worlds/explore-800.avif 800w, /assets/images/worlds/explore-1080.avif 1080w, /assets/images/worlds/explore-1300.avif 1300w, /assets/images/worlds/explore-1600.avif 1600w, /assets/images/worlds/explore-2000.avif 2000w, /assets/images/worlds/explore-2600.avif 2600w, /assets/images/worlds/explore-3000.avif 3000w" imagesizes="max(55vw, 120vh)">
@endif
@if(isset($heroPreload))
{{-- LCP: identical to the hero's AVIF <source>, so the preload and the image resolve to the same candidate;
     browsers without AVIF skip the hint. --}}
<link rel="preload" as="image" type="image/avif" imagesrcset="{{ $heroPreload['imagesrcset'] }}" imagesizes="{{ $heroPreload['imagesizes'] }}">
@endif
<link rel="stylesheet" href="/assets/app.min.css?v={{ @filemtime(public_path('assets/app.min.css')) }}">
@foreach(($styles ?? []) as $href)
<link rel="stylesheet" href="{{ $href }}?v={{ @filemtime(public_path(ltrim($href, '/'))) }}">
@endforeach

{{-- Prefetches a same-origin link only on real intent (hover, pointerdown). Inert JSON, allowed by the
     'inline-speculation-rules' keyword in config/security.php; browsers without support ignore it. --}}
<script type="speculationrules">
{"prefetch":[{"where":{"href_matches":"/*"},"eagerness":"moderate"}]}
</script>

@if(isset($jsonLd)){!! $jsonLd !!}@endif
@if(isset($faqJsonLd)){!! $faqJsonLd !!}@endif
@if(isset($softwareJsonLd)){!! $softwareJsonLd !!}@endif
@if(isset($pressJsonLd)){!! $pressJsonLd !!}@endif
