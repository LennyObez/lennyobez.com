<div class="drawer-host" id="drawer" hidden>
    <div class="drawer-host__scrim" data-close="#drawer"></div>
    <div class="mobile-drawer" role="dialog" aria-modal="true" aria-label="@t('navigation.menu')">
        <button class="btn btn--icon mobile-drawer__close" type="button" data-close="#drawer" aria-label="@t('messages.close_menu')">&#10005;</button>

        <nav class="mobile-drawer__nav" aria-label="@t('navigation.nav_mobile')">
            <a href="@route('development')"><i class="dot dot--dev"></i>@t('navigation.development')</a>
            <a href="@route('quote')"><i class="dot dot--dev"></i>@t('navigation.quote')</a>
            <a href="@route('photography')"><i class="dot dot--photo"></i>@t('navigation.photography')</a>
            <a href="@route('photography/quote')"><i class="dot dot--photo"></i>@t('navigation.photo_quote')</a>
            <a href="@route('explore')"><i class="dot dot--explore"></i>@t('navigation.explore')</a>
            <a href="@route('about')"><i class="dot dot--muted"></i>@t('navigation.about')</a>
            <a href="@route('contact')"><i class="dot dot--muted"></i>@t('navigation.contact')</a>
        </nav>

        {{-- Theme toggle relocates here at watch / tiny-phone widths, where the
             header bar has no room for it (see .mobile-drawer .theme-toggle). --}}
        <button class="theme-toggle mobile-drawer__theme" data-toggle-theme type="button" aria-label="@t('messages.theme_light')" data-label-dark="@t('messages.theme_dark')" data-label-light="@t('messages.theme_light')">
            <svg class="theme-toggle__icon icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="4.2"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M19.1 4.9l-1.8 1.8M6.7 17.3l-1.8 1.8" stroke-linecap="round"/></svg>
            <svg class="theme-toggle__icon icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M20 14.5A8 8 0 1 1 9.5 4a6.3 6.3 0 0 0 10.5 10.5z" stroke-linejoin="round"/></svg>
        </button>
    </div>
</div>
