@extends('theme.layouts.main')

{{-- Photography city pages share the development city components (local-seo.css); the wording comes from
     ServiceAreas::cityLabels(locale, 'photography') and the accent from [data-section=photography]. --}}
@section('content')
    <nav class="breadcrumbs wrap" aria-label="@t('photography.breadcrumbs_label')">
        <ol>
            <li><a href="@route('home')">@t('navigation.home')</a></li>
            <li><a href="@route('photography')">@t('navigation.photography')</a></li>
            <li><a href="{{ $servicesUrl ?? '#' }}">@t('navigation.services')</a></li>
            <li aria-current="page">{{ $area['h1'] }}</li>
        </ol>
    </nav>

    <div class="wrap">
        <header class="city-head">
            <span class="kicker r"><span class="kicker__index">{{ $cityLabels['kicker'] }} /</span> {{ $cityMeta['province'] }}</span>
            <h1 class="r r--d1">{{ $area['h1'] }}</h1>
            <p class="city-lead r r--d2">{{ $area['intro'] }}</p>
            <p class="city-meta r r--d2">
                <span><span class="k">{{ $cityLabels['meta_base'] }}</span>{{ $cityMeta['distance_km'] === 0 ? $cityLabels['meta_base_home'] : sprintf($cityLabels['meta_base_v'], $cityMeta['distance_km']) }}</span>
                <span><span class="k">{{ $cityLabels['meta_radius'] }}</span>{{ implode(', ', $cityMeta['nearby']) }}</span>
                <span><span class="k">{{ $cityLabels['meta_reply'] }}</span>{{ $cityLabels['meta_reply_v'] }}</span>
            </p>
        </header>
    </div>

    {{-- Local anchoring, the text that keeps the page from being a doorway page: quiet prose under the head,
         as on the development city pages, with no box or large heading. --}}
    <section class="sec" aria-label="{{ $area['local_heading'] }}">
        <div class="wrap">
            <p class="city-local r">{{ $area['local'] }}</p>
        </div>
    </section>

    {{-- Real local references only: omitted entirely when the city has none. --}}
    @if(!empty($cityMeta['clients']))
    <section class="sec sec--proof" aria-labelledby="proof-h">
        <div class="wrap">
            <div class="sec-head">
                <span class="kicker r"><span class="kicker__index">{{ $cityLabels['proof_kicker'] }} /</span> {{ sprintf('%02d', count($cityMeta['clients'])) }}</span>
                <h2 id="proof-h" class="r">{{ $cityLabels['proof_h2'] }}</h2>
            </div>
            <div class="cityproof__list r">
                @foreach($cityMeta['clients'] as $client)
                    <a class="cityproof-row" href="{{ $client['href'] }}">
                        <span class="cityproof-row__client">{{ $client['name'] }}<small>{{ $client['place'] }}</small></span>
                        <span class="cityproof-row__what">{{ $client['what'] }}</span>
                        <span class="chip">{{ $client['chip'] }}</span>
                        <span class="cityproof-row__arr" aria-hidden="true">&#8594;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Real local reviews only (same catalog as the testimonials wall). --}}
    @if(!empty($cityMeta['reviews']))
    {{-- aria-labels strip the decorative " //" suffix (screen readers announce it). --}}
    <section class="sec sec--voices" aria-label="{{ trim(str_replace('//', '', $cityLabels['reviews_label'])) }}">
        <div class="wrap">
            <p class="city-voices__label r">{{ $cityLabels['reviews_label'] }}</p>
            <div class="city-voices r">
                @foreach($cityMeta['reviews'] as $review)
                <figure class="city-voice">
                    <blockquote class="city-voice__text">{{ $review['text'] }}</blockquote>
                    <figcaption class="city-voice__by">{{ $review['author'] }}<small>{{ $review['org'] }} · {{ $review['place'] }}</small></figcaption>
                </figure>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section class="sec sec--svc" aria-labelledby="svc-h">
        <div class="wrap">
            <div class="sec-head">
                <span class="kicker r"><span class="kicker__index">{{ $cityLabels['svc_kicker'] }} /</span> {{ $cityLabels['svc_kicker_v'] }}</span>
                <h2 id="svc-h" class="r">{{ sprintf($cityLabels['svc_h2'], $cityName ?? $area['city']) }}</h2>
            </div>
            <div class="city-svc-grid r">
                <a class="city-svc" href="{{ $servicesUrl ?? '#' }}">
                    <span class="city-svc__no">01 /</span>
                    <h3 class="city-svc__title">{{ $cityLabels['svc1_title'] }}</h3>
                    <p class="city-svc__line">{{ $cityLabels['svc1_line'] }}</p>
                    <span class="city-svc__go">{{ $cityLabels['svc_go'] }} <span class="arr">&#8594;</span></span>
                </a>
                <a class="city-svc" href="{{ $servicesUrl ?? '#' }}">
                    <span class="city-svc__no">02 /</span>
                    <h3 class="city-svc__title">{{ $cityLabels['svc2_title'] }}</h3>
                    <p class="city-svc__line">{{ $cityLabels['svc2_line'] }}</p>
                    <span class="city-svc__go">{{ $cityLabels['svc_go'] }} <span class="arr">&#8594;</span></span>
                </a>
                <a class="city-svc" href="{{ $servicesUrl ?? '#' }}">
                    <span class="city-svc__no">03 /</span>
                    <h3 class="city-svc__title">{{ $cityLabels['svc3_title'] }}</h3>
                    <p class="city-svc__line">{{ $cityLabels['svc3_line'] }}</p>
                    <span class="city-svc__go">{{ $cityLabels['svc_go'] }} <span class="arr">&#8594;</span></span>
                </a>
            </div>
            <div class="city-why r">
                <span class="city-why__label">{{ $cityLabels['why_label'] }}</span>
                <p class="city-svc__line city-why__line">{{ $cityLabels['why_line'] }}</p>
                <p class="city-why__facts">
                    <span><span class="k">{{ $cityLabels['why_base'] }}</span><b>{{ $cityLabels['why_base_v'] }}</b></span>
                    <span><span class="k">{{ $cityLabels['why_travel'] }}</span><b>{{ $cityLabels['why_travel_v'] }}</b></span>
                    <span><span class="k">{{ $cityLabels['why_contact'] }}</span><b>{{ $cityLabels['why_contact_v'] }}</b></span>
                </p>
            </div>
        </div>
    </section>

    <section class="sec sec--ccta" aria-labelledby="cta-h">
        <div class="wrap">
            <div class="city-cta r">
                <span class="city-cta__meta">{{ $cityLabels['cta_meta'] }}</span>
                <h2 id="cta-h">{{ $area['cta_heading'] }}</h2>
                <p>{{ $cityLabels['cta_line'] }}</p>
                <div class="city-cta__row">
                    <a class="btn btn--primary" href="@route('photography/quote')">{{ $cityLabels['cta_btn'] }} <span class="btn__arrow">&#8594;</span></a>
                    <a class="city-cta__alt" href="@route('photography/galleries')">{{ $cityLabels['cta_alt'] }} &#8594;</a>
                    @include('theme.partials.reviews-button', ['rbUrl' => 'https://g.page/LennyObez', 'rbCount' => '17', 'rbScoreKey' => 'testimonials.rating_google_score', 'rbWordKey' => 'testimonials.rating_google_word', 'rbAriaKey' => 'testimonials.rating_google_aria'])
                </div>
            </div>
        </div>
    </section>

    <nav class="city-zones" aria-label="{{ trim(str_replace('//', '', $cityLabels['zones_label'])) }}">
        <div class="wrap">
            <p class="city-zones__inner">
                <span class="city-zones__label">{{ $cityLabels['zones_label'] }}</span>
                @foreach($neighbors as $n)
                    <a href="{{ $n['href'] }}">{{ $n['city'] }}</a>
                    <span class="sep">&#183;</span>
                @endforeach
                <span aria-current="page">{{ $cityName ?? $area['city'] }}</span>
                <span class="city-zones__note">{{ $cityLabels['zones_note'] }}</span>
            </p>
        </div>
    </nav>
@endsection
