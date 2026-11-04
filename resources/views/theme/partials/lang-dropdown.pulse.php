{{-- Small-viewport language selector: a native <details> works with JS off, and screens.js adds outside-click
     and Escape to close. The inner switcher reuses the shared partial and its cookie-writing handler. --}}
<details class="lang-pop" data-lang-pop>
    {{-- Accessible name leads with the visible locale code (WCAG 2.5.3
         label-in-name: the name must contain the text shown on the control) --}}
    <summary class="lang-pop__btn" aria-label="{{ strtoupper($locale ?? 'en') }}, @t('navigation.footer_languages')" aria-haspopup="true">
        <svg class="lang-pop__globe" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18" stroke-linecap="round"/><path d="M12 3c2.6 2.7 2.6 15.3 0 18M12 3c-2.6 2.7-2.6 15.3 0 18" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <span class="lang-pop__code">{{ strtoupper($locale ?? 'en') }}</span>
        <svg class="lang-pop__caret" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </summary>
    <div class="lang-pop__menu">
        @include('theme.partials.lang-switcher', ['variant' => 'pop'])
    </div>
</details>
