@extends('theme.layouts.main')

{{-- National pillar page: country-level queries land here, and it links down to the city pages, the plans and
     the case studies. Copy lives in resources/lang/*/belgium.php, the FAQ in the shared faq catalog. --}}
@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('navigation.development')</span>
            <h1 class="hero__h1 r r--d1">@t('seo.h1_dev_belgium')</h1>
            <p class="hero__lead r r--d2">@t('belgium.lead')</p>
            <div class="hero__actions r r--d3">
                <a class="btn btn--primary" href="@route('quote')">@t('belgium.cta_quote') <span class="btn__arrow">&#8594;</span></a>
                <a class="btn btn--secondary" href="@route('development/case-studies')">@t('belgium.cta_cases')</a>
            </div>
            {{-- Fact band, same component as the city pages (local-seo.css). --}}
            <p class="city-why__facts r r--d4 u-mt-6">
                <span><span class="k">@t('belgium.fact1_k')</span><b>@t('belgium.fact1_v', ['years' => \App\Support\Experience::years()])</b></span>
                <span><span class="k">@t('belgium.fact2_k')</span><b>@t('belgium.fact2_v')</b></span>
                <span><span class="k">@t('belgium.fact3_k')</span><b>@t('belgium.fact3_v')</b></span>
            </p>
        </div>
    </section>

    <section class="section section--prose u-pt-0" aria-labelledby="be-why-h">
        <div class="prose r">
            <h2 id="be-why-h">@t('belgium.why_heading')</h2>
            <p>@t('belgium.why_body1')</p>
            <p>@t('belgium.why_body2')</p>
        </div>
    </section>

    <section class="section section--alt" aria-labelledby="be-prices-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('belgium.prices_kicker')</span>
            <h2 id="be-prices-h" class="r">@t('belgium.prices_heading')</h2>
            <p class="r">@t('belgium.prices_intro')</p>
        </div>
        <article class="offer r">
            <ul class="offer__list">
                <li>@t('belgium.price_1')</li>
                <li>@t('belgium.price_2')</li>
                <li>@t('belgium.price_3')</li>
                <li>@t('belgium.price_4')</li>
                <li>@t('belgium.price_5')</li>
                <li>@t('belgium.price_6')</li>
                <li>@t('belgium.price_7')</li>
            </ul>
        </article>
        <p class="r u-mt-4">@t('belgium.prices_note')</p>
        <div class="hero__actions r u-mt-4">
            <a class="btn btn--secondary" href="@route('quote')">@t('belgium.prices_cta')</a>
            <a class="btn btn--secondary" href="@route('development/migration')">@t('belgium.prices_migration')</a>
        </div>
    </section>

    <section class="section" aria-labelledby="be-process-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('belgium.process_kicker')</span>
            <h2 id="be-process-h" class="r">@t('belgium.process_heading')</h2>
        </div>
        <ol class="proc proc--4 r">
            <li class="proc__step"><span class="proc__no">01</span><span class="proc__name">@t('belgium.step_1_name')</span><span class="proc__desc">@t('belgium.step_1_desc')</span></li>
            <li class="proc__step"><span class="proc__no">02</span><span class="proc__name">@t('belgium.step_2_name')</span><span class="proc__desc">@t('belgium.step_2_desc')</span></li>
            <li class="proc__step"><span class="proc__no">03</span><span class="proc__name">@t('belgium.step_3_name')</span><span class="proc__desc">@t('belgium.step_3_desc')</span></li>
            <li class="proc__step"><span class="proc__no">04</span><span class="proc__name">@t('belgium.step_4_name')</span><span class="proc__desc">@t('belgium.step_4_desc')</span></li>
        </ol>
    </section>

    <section class="section section--prose section--alt" aria-labelledby="be-proof-h">
        <div class="prose r">
            <h2 id="be-proof-h">@t('belgium.proof_heading')</h2>
            <p>@t('belgium.proof_body1')</p>
            <p>@t('belgium.proof_body2')</p>
        </div>
        {{-- Three flagship studies as proof rows (same component as the city pages). --}}
        <div class="cityproof__list r u-mt-8">
            @foreach(($pillarCases ?? []) as $case)
                <a class="cityproof-row" href="{{ $case['href'] }}">
                    <span class="cityproof-row__client">{{ $case['name'] }}<small>{{ $case['place'] }}</small></span>
                    <span class="cityproof-row__what">{{ $case['what'] }}</span>
                    <span class="chip">{{ $case['chip'] }}</span>
                    <span class="cityproof-row__arr" aria-hidden="true">&#8594;</span>
                </a>
            @endforeach
        </div>
        @if(!empty($pillarQuote))
        <div class="city-voices r u-mt-4">
            <figure class="city-voice">
                <blockquote class="city-voice__text">{{ $pillarQuote['text'] }}</blockquote>
                <figcaption class="city-voice__by">{{ $pillarQuote['author'] }}<small>{{ $pillarQuote['role'] }}</small></figcaption>
            </figure>
        </div>
        @endif
        <div class="hero__actions r u-mt-8">
            <a class="btn btn--secondary" href="@route('development/case-studies')">@t('belgium.proof_cta')</a>
            <a class="btn btn--secondary" href="@route('testimonials')">@t('belgium.proof_reviews')</a>
        </div>
    </section>

    <section class="section" aria-labelledby="be-areas-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('belgium.areas_kicker')</span>
            <h2 id="be-areas-h" class="r">@t('belgium.areas_heading')</h2>
            <p class="r">@t('belgium.areas_body')</p>
        </div>
        <div class="hero__actions r">
            @foreach(($cities ?? []) as $c)
                <a class="btn btn--secondary btn--mono" href="{{ $c['href'] }}">{{ $c['city'] }}</a>
            @endforeach
        </div>
    </section>

    @include('theme.partials.faq')

    @include('theme.partials.dev-further-reading')

    <section class="section section--alt" aria-labelledby="be-cta-h">
        <div class="sec-head">
            <h2 id="be-cta-h" class="r">@t('belgium.cta_heading')</h2>
            <p class="r">@t('belgium.cta_line')</p>
        </div>
        <div class="hero__actions r u-mt-4">
            <a class="btn btn--primary" href="@route('quote')">@t('belgium.cta_quote') <span class="btn__arrow">&#8594;</span></a>
            <a class="btn btn--secondary" href="@route('contact')">@t('belgium.cta_contact')</a>
        </div>
    </section>
@endsection
