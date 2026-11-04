@extends('theme.layouts.main')

@section('content')
<section class="hero">
    <div class="wrap">
        <span class="kicker r"><span class="kicker__index">/</span> @t('photography.services_kicker')</span>
        <h1 class="hero__h1 r r--d1">@t('seo.h1_photo_services')</h1>
        <p class="hero__lead r r--d2">@t('photography.services_intro')</p>
    </div>
</section>

<section class="section u-pt-0" aria-label="@t('photography.services_shoot_types_label')">

        <div class="offers">
            <article class="offer r">
                <span class="offer__no">01</span>
                <h2 class="offer__title">@t('photography.services_offer_portrait_title')</h2>
                <p class="offer__price">@t('photoquote.price_portrait')</p>
                <p class="offer__desc">@t('photography.services_offer_portrait_desc')</p>
                <ul class="offer__list"><li>@t('photography.services_offer_portrait_item1')</li><li>@t('photography.services_offer_portrait_item2')</li><li>@t('photography.services_offer_portrait_item3')</li><li>@t('photography.services_offer_portrait_item4')</li></ul>
            </article>
            <article class="offer r r--d1">
                <span class="offer__no">02</span>
                <h2 class="offer__title">@t('photography.services_offer_corporate_title')</h2>
                <p class="offer__price">@t('photoquote.price_corporate')</p>
                <p class="offer__desc">@t('photography.services_offer_corporate_desc')</p>
                <ul class="offer__list"><li>@t('photography.services_offer_corporate_item1')</li><li>@t('photography.services_offer_corporate_item2')</li><li>@t('photography.services_offer_corporate_item3')</li><li>@t('photography.services_offer_corporate_item4')</li></ul>
            </article>
            <article class="offer r r--d2">
                <span class="offer__no">03</span>
                <h2 class="offer__title">@t('photography.services_offer_auto_title')</h2>
                <p class="offer__price">@t('photography.services_offer_auto_price')</p>
                <p class="offer__desc">@t('photography.services_offer_auto_desc')</p>
                <ul class="offer__list"><li>@t('photography.services_offer_auto_item1')</li><li>@t('photography.services_offer_auto_item2')</li><li>@t('photography.services_offer_auto_item3')</li><li>@t('photography.services_offer_auto_item4')</li></ul>
            </article>
            <article class="offer r r--d3">
                <span class="offer__no">04</span>
                <h2 class="offer__title">@t('photography.services_offer_events_title')</h2>
                <p class="offer__price">@t('photoquote.price_event')</p>
                <p class="offer__desc">@t('photography.services_offer_events_desc')</p>
                <ul class="offer__list"><li>@t('photography.services_offer_events_item1')</li><li>@t('photography.services_offer_events_item2')</li><li>@t('photography.services_offer_events_item3')</li><li>@t('photography.services_offer_events_item4')</li></ul>
            </article>
        </div>

        <div class="sec-head u-my-16-8"><span class="kicker r"><span class="kicker__index">@t('photography.services_session_kicker_index')</span> @t('photography.services_session_kicker')</span><h2 class="r">@t('photography.services_session_title')</h2></div>
        <ol class="proc r">
            <li class="proc__step"><span class="proc__no">01</span><span class="proc__name">@tRaw('photography.services_proc_step1_name')</span><span class="proc__desc">@t('photography.services_proc_step1_desc')</span></li>
            <li class="proc__step"><span class="proc__no">02</span><span class="proc__name">@t('photography.services_proc_step2_name')</span><span class="proc__desc">@t('photography.services_proc_step2_desc')</span></li>
            <li class="proc__step"><span class="proc__no">03</span><span class="proc__name">@t('photography.services_proc_step3_name')</span><span class="proc__desc">@t('photography.services_proc_step3_desc')</span></li>
            <li class="proc__step"><span class="proc__no">04</span><span class="proc__name">@tRaw('photography.services_proc_step4_name')</span><span class="proc__desc">@t('photography.services_proc_step4_desc')</span></li>
        </ol>
        <div class="sec-head u-mt-12"><span class="kicker r"><span class="kicker__index">@t('photography.services_scope_kicker_index')</span> @t('photography.services_scope_kicker')</span><h2 class="r">@t('photography.services_scope_title')</h2></div>
        <div class="compare-wrap r">
            <table class="compare">
                <thead><tr><th scope="col"><span class="sr-only">@t('photography.services_compare_feature')</span></th><th scope="col">@t('photography.services_compare_col_portrait')</th><th scope="col">@t('photography.services_compare_col_corporate')</th><th scope="col">@t('photography.services_compare_col_event')</th></tr></thead>
                <tbody>
                    <tr><th scope="row">@t('photography.services_compare_row_retouched')</th><td class="yes">✓</td><td class="yes">✓</td><td class="yes">✓</td></tr>
                    <tr><th scope="row">@t('photography.services_compare_row_preview')</th><td class="no">·</td><td class="yes">✓</td><td class="yes">✓</td></tr>
                    <tr><th scope="row">@t('photography.services_compare_row_brand')</th><td class="no">·</td><td class="yes">✓</td><td class="no">·</td></tr>
                    <tr><th scope="row">@t('photography.services_compare_row_location')</th><td class="yes">✓</td><td class="yes">✓</td><td class="yes">✓</td></tr>
                    <tr><th scope="row">@t('photography.services_compare_row_drone')</th><td class="no">·</td><td class="yes">✓</td><td class="yes">✓</td></tr>
                    <tr><th scope="row">@t('photography.services_compare_row_full_set')</th><td class="no">·</td><td class="no">·</td><td class="yes">✓</td></tr>
                </tbody>
            </table>
        </div>
        {{-- The drone row above is the only line a client has to take on trust,
             so the credentials sit under the table rather than in the terms of sale alone. --}}
        <p class="plans-note r u-mt-8">@t('photography.services_drone_credentials')</p>
        <div class="hero__actions r u-mt-12">
            <a class="btn btn--primary" href="@route('photography/quote')#pq-enquiry">@t('photography.services_cta_book') <span class="btn__arrow">→</span></a>
            <a class="btn btn--secondary" href="@route('photography/quote')">@t('photography.services_cta_estimate')</a>
        </div>

</section>

@if(!empty($serviceAreaLinks))
<section class="section u-pt-0" aria-labelledby="svc-areas-h">
    <div class="sec-head r"><h2 id="svc-areas-h">@t('photography.service_areas_heading')</h2><p>@t('photography.service_areas_lead')</p></div>
    <div class="svc-grid u-mt-6">
        @foreach($serviceAreaLinks as $areaLink)
            <article class="svc-card r"><h3 class="svc-card__name"><a href="{{ $areaLink['href'] }}">{{ $areaLink['name'] }}</a></h3></article>
        @endforeach
    </div>
    <div class="hero__actions r u-mt-6">
        <a class="btn btn--secondary btn--mono" href="{{ $serviceAreasUrl ?? '#' }}">@t('photography.service_areas_all')</a>
    </div>
</section>
@endif

@include('theme.partials.faq')
@endsection
