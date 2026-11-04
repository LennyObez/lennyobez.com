{{-- Internal-linking block driven by $furtherReading. Every href is localized in the controller; labels are
     translation keys, except city names, which are already-localized proper nouns. --}}
@if(!empty($furtherReading) && (!empty($furtherReading['belgiumHref']) || !empty($furtherReading['cities']) || !empty($furtherReading['articles']) || !empty($furtherReading['alternatives'])))
    <section class="section" aria-labelledby="dev-more-h">
        <div class="sec-head r"><h2 id="dev-more-h">@t('development.read_more_heading')</h2></div>
        <div class="hero__actions r u-mt-6">
            @if(!empty($furtherReading['belgiumHref']))
                <a class="btn btn--secondary btn--mono" href="{{ $furtherReading['belgiumHref'] }}">@t('seo.h1_dev_belgium')</a>
            @endif
            @foreach(($furtherReading['cities'] ?? []) as $city)
                <a class="btn btn--secondary btn--mono" href="{{ $city['href'] }}">{{ $city['city'] }}</a>
            @endforeach
            @foreach(($furtherReading['articles'] ?? []) as $article)
                <a class="btn btn--secondary" href="{{ $article['href'] }}">@t($article['labelKey'])</a>
            @endforeach
            {{-- Comparison pages: this is their internal link besides the sitemap. Product names are proper
                 nouns, so they are printed, not translated. --}}
            @foreach(($furtherReading['alternatives'] ?? []) as $alt)
                <a class="btn btn--secondary btn--mono" href="{{ $alt['href'] }}">@t('navigation.alternatives') {{ $alt['name'] }}</a>
            @endforeach
        </div>
    </section>
@endif
