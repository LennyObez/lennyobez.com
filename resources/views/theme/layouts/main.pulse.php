<!--
  ┌─────────────────────────────────────────────┐
  │  Built with Pulsar Framework                │
  │  https://pulsar-framework.com               │
  │                                             │
  │  Curious about the code?                    │
  │  → github.com/LennyObez                     │
  │                                             │
  │  Lenny Obez · Developer, Photographer,      │
  │  Explorer · Huy, Belgium                    │
  └─────────────────────────────────────────────┘
-->
<!DOCTYPE html>
<html lang="{{ $locale ?? 'en' }}" data-theme="{{ $theme ?? 'dark' }}" data-section="{{ $section ?? 'development' }}" data-linkcta="@t('messages.open_page')">
<head>
    @include('theme.partials.head')
</head>
<body data-section="{{ $section ?? 'development' }}"@if($isHome ?? false) data-home @endif>
    <a class="skip-link" href="#main">@t('messages.skip_to_content')</a>

    <div class="page {{ $pageClass ?? '' }}"
         data-section="{{ $section ?? 'development' }}"
         data-default-section="{{ $section ?? 'development' }}">

        @if(($glow ?? 'standard') === 'home')
            <div class="home-glow" aria-hidden="true"></div>
        @else
            <div class="page__glow" aria-hidden="true"></div>
            <div class="page__motif" aria-hidden="true"></div>
            @if(($section ?? '') === 'explore')
                @include('theme.partials.topo')
            @endif
        @endif

        @include('theme.partials.header')
        @include('theme.partials.drawer')

        <main id="main" tabindex="-1" class="{{ $mainClass ?? 'page__main' }}">
            @yield('content')
        </main>

        @include('theme.partials.footer')
    </div>

    @if(isset($navJson))<script type="application/json" id="site-nav">{!! $navJson !!}</script>@endif

    {{-- Path to OG-card map (window.LINK_CARDS) for the in-content hover preview, loaded before screens.js.
         One file per locale, so only the active language ships. --}}
    <script src="/assets/og/_links.{{ $locale ?? 'en' }}.js?v={{ @filemtime(public_path('assets/og/_links.' . ($locale ?? 'en') . '.js')) }}" defer></script>
    <script src="/assets/screens.min.js?v={{ @filemtime(public_path('assets/screens.min.js')) }}" type="module"></script>
    <script src="/assets/world-transition.min.js?v={{ @filemtime(public_path('assets/world-transition.min.js')) }}" defer></script>
    @foreach(($scripts ?? []) as $src)
    <script src="{{ $src }}?v={{ @filemtime(public_path(ltrim($src, '/'))) }}" type="module"></script>
    @endforeach
</body>
</html>
