<!DOCTYPE html>
<html lang="@t('errors.html_lang')" data-theme="{{ $theme ?? 'dark' }}" data-section="neutral">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | Lenny Obez</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    {{-- The theme comes from the `theme` cookie server-side, so no inline script is needed and script-src stays
         'self'. The arrival-cover script is a no-op here, kept for parity with the main layout. --}}
    <script src="/assets/wipe-arrive.min.js" defer></script>
    <link rel="stylesheet" href="/assets/app.min.css">
    <style>
        body { display: flex; flex-direction: column; min-block-size: 100dvh; }
        .errpage { flex: 1; display: flex; align-items: center; justify-content: center; padding: var(--space-16) var(--space-8); }
        .errpage__inner { max-inline-size: 34rem; text-align: center; }
        .errpage__code { font-family: var(--font-mono); font-size: clamp(4rem, 16vw, 9rem); font-weight: var(--weight-bold); line-height: 1; letter-spacing: -0.04em; color: var(--accent); }
        .errpage__title { font-family: var(--font-heading); font-size: clamp(var(--text-2xl), 5vw, var(--text-4xl)); font-weight: var(--weight-bold); letter-spacing: var(--tracking-tight); color: var(--color-text); margin-block-start: var(--space-4); }
        .errpage__text { color: var(--color-text-secondary); font-size: var(--text-lg); line-height: var(--leading-relaxed); margin-block-start: var(--space-4); }
        .errpage__actions { display: flex; gap: var(--space-3); justify-content: center; flex-wrap: wrap; margin-block-start: var(--space-8); }
        .errpage__links { display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap; margin-block-start: var(--space-8); font-family: var(--font-mono); font-size: var(--text-sm); }
        .errpage__links a { color: var(--color-text-tertiary); text-decoration: none; }
        .errpage__links a:hover { color: var(--accent); }
    </style>
    @yield('head')
</head>
<body data-section="neutral">
    <a class="skip-link" href="#main-content">@t('messages.skip_to_content')</a>

    @include('theme.partials.header')
    @include('theme.partials.drawer')

    <main id="main-content" class="errpage" role="main">
        <div class="errpage__inner">
            <p class="errpage__code" aria-hidden="true">{{ $status ?? '' }}</p>
            @yield('content')
            <nav class="errpage__actions" aria-label="Recovery">
                @yield('actions')
            </nav>
            @yield('extra')
        </div>
    </main>

    @include('theme.partials.footer')

    @if(isset($navJson))<script type="application/json" id="site-nav">{!! $navJson !!}</script>@endif

    <script src="/assets/screens.min.js" type="module"></script>
    <script src="/assets/favicon.min.js" defer></script>
</body>
</html>
