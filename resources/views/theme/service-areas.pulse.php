@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index">/</span> @t('service_areas.kicker')</span>
            <h1 class="hero__h1 r r--d1">@t('seo.h1_service_areas')</h1>
            <p class="hero__lead r r--d2">@t('service_areas.lead')</p>
        </div>
    </section>

    <section class="section u-pt-0" aria-labelledby="sa-regions-h">
        <h2 id="sa-regions-h" class="r u-mb-6">@t('service_areas.regions_heading')</h2>
        <div class="svc-grid">
            <article class="svc-card r"><h3 class="svc-card__name">@t('service_areas.region_huy_name')</h3><p class="svc-card__text">@t('service_areas.region_huy_text')</p></article>
            <article class="svc-card r"><h3 class="svc-card__name">@t('service_areas.region_liege_name')</h3><p class="svc-card__text">@t('service_areas.region_liege_text')</p></article>
            <article class="svc-card r"><h3 class="svc-card__name">@t('service_areas.region_namur_name')</h3><p class="svc-card__text">@t('service_areas.region_namur_text')</p></article>
            <article class="svc-card r"><h3 class="svc-card__name">@t('service_areas.region_wallonia_name')</h3><p class="svc-card__text">@t('service_areas.region_wallonia_text')</p></article>
            <article class="svc-card r"><h3 class="svc-card__name">@t('service_areas.region_brussels_name')</h3><p class="svc-card__text">@t('service_areas.region_brussels_text')</p></article>
            <article class="svc-card r"><h3 class="svc-card__name">@t('service_areas.region_luxembourg_name')</h3><p class="svc-card__text">@t('service_areas.region_luxembourg_text')</p></article>
            <article class="svc-card r"><h3 class="svc-card__name">@t('service_areas.region_france_name')</h3><p class="svc-card__text">@t('service_areas.region_france_text')</p></article>
            <article class="svc-card r"><h3 class="svc-card__name">@t('service_areas.region_remote_name')</h3><p class="svc-card__text">@t('service_areas.region_remote_text')</p></article>
        </div>
    </section>

    @if(!empty($localPages))
    <section class="section u-pt-0" aria-labelledby="sa-local-h">
        <div class="sec-head r"><h2 id="sa-local-h">@t('service_areas.local_pages_heading')</h2><p>@t('service_areas.local_pages_text')</p></div>
        <div class="svc-grid u-mt-6">
            @foreach($localPages as $page)
                <article class="svc-card r"><h3 class="svc-card__name"><a href="{{ $page['href'] }}">{{ $page['name'] }}</a></h3></article>
            @endforeach
        </div>
    </section>
    @endif

    <section class="section section--alt section--prose" aria-labelledby="sa-travel-h">
        <div class="prose r">
            <h2 id="sa-travel-h">@t('service_areas.travel_heading')</h2>
            <p>@t('service_areas.travel_text')</p>
        </div>
        <p class="fineprint r u-mt-4">@t('service_areas.rate_note')</p>
    </section>

    <section class="section" aria-labelledby="sa-cta-h">
        <div class="sec-head r"><h2 id="sa-cta-h">@t('service_areas.cta_heading')</h2><p>@t('service_areas.cta_text')</p></div>
        <div class="hero__actions r u-mt-4">
            <a class="btn btn--primary" href="@route('quote')">@t('service_areas.cta_dev') <span class="btn__arrow">&#8594;</span></a>
            <a class="btn btn--secondary" href="@route('photography/quote')#pq-enquiry">@t('service_areas.cta_photo')</a>
            <a class="btn btn--secondary btn--mono" href="@route('contact')">@t('service_areas.cta_contact')</a>
        </div>
    </section>
@endsection
