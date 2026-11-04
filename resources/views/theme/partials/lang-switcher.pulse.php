<div class="lang-switcher{{ ($variant ?? 'desktop') === 'desktop' ? ' hide-mobile' : '' }}"
     role="group" aria-label="@t('navigation.footer_languages')">
    {{-- Listed in the Belgian institutional order (NL, FR, DE, then EN as the
         international option), not the supported_locales order. Display only:
         the canonical/default locale stays EN (unprefixed root). --}}
    @foreach(['nl' => 'NL', 'fr' => 'FR', 'de' => 'DE', 'en' => 'EN'] as $code => $label)
        <a class="lang-switcher__option{{ ($locale ?? 'en') === $code ? ' lang-switcher__option--active' : '' }}"
           href="{{ $localeUrls[$code] ?? ('/' . $code) }}"
           data-lang="{{ $code }}"
           hreflang="{{ $code }}"
           lang="{{ $code }}"
           @if(($locale ?? 'en') === $code) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</div>
