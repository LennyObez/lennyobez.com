<header class="site-header">
    <div class="section-bar">
        <span class="section-bar__world">@t($sectionBar['world'] ?? 'Lenny Obez')</span>
        <span class="section-bar__sep">/</span>
        <span>@t($sectionBar['tagline'] ?? '')</span>
        @if(!empty($sectionBar['links']))
            <span class="section-bar__links">
                @foreach($sectionBar['links'] as $link)
                    <a href="{{ $link['href'] }}"@if(isset($currentPath) && rtrim($link['href'], '/') === rtrim($currentPath, '/')) aria-current="page"@endif>@t($link['label'])</a>
                @endforeach
            </span>
        @endif
    </div>

    <nav class="main-nav" aria-label="@t('navigation.nav_primary')">
        {{-- @route resolves the locale home: "/" for unprefixed EN (a hardcoded
             /{locale} prefix sent every EN page's logo through a 301). --}}
        <a class="main-nav__logo" href="@route('home')">Lenny<span>.</span>Obez</a>

        <div class="main-nav__identities">
            @foreach(($megaWorlds ?? []) as $w)
                <div class="megahost">
                    <a class="main-nav__identity" href="{{ $w['href'] }}" data-world="{{ $w['key'] }}"
                       aria-expanded="false"
                       @if(($section ?? '') === $w['key']) aria-current="page" @endif>
                        <i class="dot dot--{{ $w['dot'] }}"></i>{{ $w['label'] }}
                    </a>
                    <div class="megamenu" data-section="{{ $w['key'] }}" role="group" aria-label="{{ $w['label'] }}">
                        <div class="megamenu__head">
                            <span class="megamenu__dot" aria-hidden="true"></span>
                            <span class="megamenu__world">{{ $w['label'] }}</span>
                            <span class="megamenu__tag">{{ $w['tagline'] }}</span>
                        </div>
                        <div class="megamenu__body">
                            <a class="megamenu__featured" href="{{ $w['featured']['href'] }}">
                                <span class="megamenu__featured-thumb">
                                    <picture>
                                        <source type="image/avif" srcset="/assets/images/mega/{{ $w['key'] }}.avif">
                                        <source type="image/webp" srcset="/assets/images/mega/{{ $w['key'] }}.webp">
                                        <img src="/assets/images/mega/{{ $w['key'] }}.jpg" alt="@t('home.zone_' . $w['key'] . '_img_alt')" width="320" height="180" loading="lazy" decoding="async">
                                    </picture>
                                </span>
                                <span class="megamenu__featured-kicker">{{ $megaLabels['featured'] ?? 'Featured' }}</span>
                                <span class="megamenu__featured-title">{{ $w['featured']['title'] }}</span>
                                <span class="megamenu__featured-blurb">{{ $w['featured']['blurb'] }}</span>
                                <span class="megamenu__featured-cta">{{ $megaLabels['open'] ?? 'Open' }} <span aria-hidden="true">&#8594;</span></span>
                            </a>
                            <div class="megamenu__grid">
                                @foreach($w['items'] as $item)
                                    <a class="megamenu__item" href="{{ $item['href'] }}">
                                        <span class="megamenu__label">{{ $item['label'] }}</span>
                                        <span class="megamenu__sub">{{ $item['sub'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="main-nav__right">
            @include('theme.partials.lang-switcher', ['variant' => 'desktop'])
            @include('theme.partials.lang-dropdown')

            <button class="cmdk-hint hide-mobile" type="button" data-command-open aria-label="@t('navigation.palette_label')">
                {{-- Both modifiers ship; head-init.js stamps .is-apple before first paint
                     and the CSS keeps one. Ctrl is the no-JS default. --}}
                <kbd class="kbd-mod kbd-mod--ctrl">Ctrl</kbd><kbd class="kbd-mod kbd-mod--cmd">&#8984;</kbd><kbd>K</kbd>
            </button>

            <button class="theme-toggle" data-toggle-theme type="button" aria-label="@t('messages.theme_light')" data-label-dark="@t('messages.theme_dark')" data-label-light="@t('messages.theme_light')">
                <svg class="theme-toggle__icon icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M19.1 4.9l-1.8 1.8M6.7 17.3l-1.8 1.8" stroke-linecap="round"/></svg>
                <svg class="theme-toggle__icon icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.3 6.3 0 0 0 10.5 10.5z" stroke-linejoin="round"/></svg>
            </button>

            <button class="btn btn--icon nav-burger" type="button" data-toggle="#drawer" aria-controls="drawer" aria-expanded="false" aria-label="@t('messages.open_menu')">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/></svg>
            </button>
        </div>
    </nav>
</header>
