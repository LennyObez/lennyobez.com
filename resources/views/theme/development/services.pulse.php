@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('navigation.development')</span>
            <h1 class="hero__h1 r r--d1">@t('seo.h1_dev_services')</h1>
            <p class="hero__lead r r--d2">@t('development.services_intro_lead')</p>
        </div>
    </section>

    <section class="section u-pt-0" aria-label="@t('development.services_offers_label')">

            <div class="offers">
                <article class="offer r">
                    <span class="offer__no">01</span>
                    <h2 class="offer__title">@t('development.offer_audit_title')</h2>
                    <p class="offer__desc">@t('development.offer_audit_desc')</p>
                    <ul class="offer__list">
                        <li>@t('development.offer_audit_item_1')</li>
                        <li>@t('development.offer_audit_item_2')</li>
                        <li>@t('development.offer_audit_item_3')</li>
                        <li>@t('development.offer_audit_item_4')</li>
                    </ul>
                </article>
                <article class="offer r r--d1">
                    <span class="offer__no">02</span>
                    <h2 class="offer__title">@t('development.offer_build_title')</h2>
                    <p class="offer__desc">@t('development.offer_build_desc')</p>
                    <ul class="offer__list">
                        <li>@t('development.offer_build_item_1')</li>
                        <li>@t('development.offer_build_item_2')</li>
                        <li>@t('development.offer_build_item_3')</li>
                        <li>@t('development.offer_build_item_4')</li>
                    </ul>
                </article>
                <article class="offer r r--d2">
                    <span class="offer__no">03</span>
                    <h2 class="offer__title">@t('development.offer_hardening_title')</h2>
                    <p class="offer__desc">@t('development.offer_hardening_desc')</p>
                    <ul class="offer__list">
                        <li>@t('development.offer_hardening_item_1')</li>
                        <li>@t('development.offer_hardening_item_2')</li>
                        <li>@t('development.offer_hardening_item_3')</li>
                        <li>@t('development.offer_hardening_item_4')</li>
                    </ul>
                </article>
                <article class="offer r r--d3">
                    <span class="offer__no">04</span>
                    <h2 class="offer__title">@t('development.offer_mentoring_title')</h2>
                    <p class="offer__desc">@t('development.offer_mentoring_desc')</p>
                    <ul class="offer__list">
                        <li>@t('development.offer_mentoring_item_1')</li>
                        <li>@t('development.offer_mentoring_item_2')</li>
                        <li>@t('development.offer_mentoring_item_3')</li>
                        <li>@t('development.offer_mentoring_item_4')</li>
                    </ul>
                </article>
                <article class="offer r r--d3">
                    <span class="offer__no">05</span>
                    <h2 class="offer__title">@t('development.offer_regie_title')</h2>
                    <p class="offer__desc">@t('development.offer_regie_desc')</p>
                    <ul class="offer__list">
                        <li>@t('development.offer_regie_item_1')</li>
                        <li>@t('development.offer_regie_item_2')</li>
                        <li>@t('development.offer_regie_item_3')</li>
                        <li>@t('development.offer_regie_item_4')</li>
                    </ul>
                </article>
            </div>
            {{-- Sits under the offers, next to the hardening card, because that is the
                 one a buyer has to take on trust. Verifiable, so the link is the point. --}}
            <p class="plans-note r u-mt-8">@tRaw('development.services_security_credential')</p>

    </section>

    <section class="section" aria-labelledby="how-h">

            <div class="sec-head">
                <span class="kicker r"><span class="kicker__index">@t('development.process_kicker_index')</span> @t('development.process_kicker')</span>
                <h2 id="how-h" class="r">@t('development.process_heading')</h2>
                <p class="r">@t('development.process_intro')</p>
            </div>
            <ol class="proc r">
                <li class="proc__step"><span class="proc__no">01</span><span class="proc__name">@t('development.process_step_1_name')</span><span class="proc__desc">@t('development.process_step_1_desc')</span></li>
                <li class="proc__step"><span class="proc__no">02</span><span class="proc__name">@t('development.process_step_2_name')</span><span class="proc__desc">@t('development.process_step_2_desc')</span></li>
                <li class="proc__step"><span class="proc__no">03</span><span class="proc__name">@t('development.process_step_3_name')</span><span class="proc__desc">@t('development.process_step_3_desc')</span></li>
                <li class="proc__step"><span class="proc__no">04</span><span class="proc__name">@t('development.process_step_4_name')</span><span class="proc__desc">@t('development.process_step_4_desc')</span></li>
            </ol>

            <div class="sec-head u-mt-12"><span class="kicker r"><span class="kicker__index">@t('development.scope_kicker_index')</span> @t('development.scope_kicker')</span><h2 class="r">@t('development.scope_heading')</h2></div>
            <div class="compare-wrap r">
                <table class="compare">
                    <thead><tr><th scope="col">@t('development.compare_col_included')</th><th scope="col">@t('development.compare_col_audit')</th><th scope="col">@t('development.compare_col_build')</th><th scope="col">@t('development.compare_col_hardening')</th><th scope="col">@t('development.compare_col_mentoring')</th></tr></thead>
                    <tbody>
                        <tr><th scope="row">@t('development.compare_row_report')</th><td class="yes">●</td><td class="yes">●</td><td class="yes">●</td><td class="no">·</td></tr>
                        <tr><th scope="row">@t('development.compare_row_design_build')</th><td class="no">·</td><td class="yes">●</td><td class="no">·</td><td class="no">·</td></tr>
                        <tr><th scope="row">@t('development.compare_row_perf_security')</th><td class="yes">●</td><td class="yes">●</td><td class="yes">●</td><td class="no">·</td></tr>
                        <tr><th scope="row">@t('development.compare_row_cicd_tests')</th><td class="no">·</td><td class="yes">●</td><td class="yes">●</td><td class="yes">●</td></tr>
                        <tr><th scope="row">@t('development.compare_row_pairing_review')</th><td class="no">·</td><td class="no">·</td><td class="no">·</td><td class="yes">●</td></tr>
                        <tr><th scope="row">@t('development.compare_row_support')</th><td class="no">·</td><td class="yes">●</td><td class="yes">●</td><td class="yes">●</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="hero__actions r u-mt-12">
                <a class="btn btn--primary" href="@route('quote')">@t('development.cta_estimate') <span class="btn__arrow">→</span></a>
                <a class="btn btn--secondary" href="@route('development/case-studies')">@t('development.cta_past_work')</a>
            </div>

    </section>

    @if(!empty($serviceAreaLinks))
    <section class="section u-pt-0" aria-labelledby="svc-areas-h">
        <div class="sec-head r"><h2 id="svc-areas-h">@t('development.service_areas_heading')</h2><p>@t('development.service_areas_lead')</p></div>
        <div class="svc-grid u-mt-6">
            @foreach($serviceAreaLinks as $areaLink)
                <article class="svc-card r"><h3 class="svc-card__name"><a href="{{ $areaLink['href'] }}">{{ $areaLink['name'] }}</a></h3></article>
            @endforeach
        </div>
        <div class="hero__actions r u-mt-6">
            <a class="btn btn--secondary btn--mono" href="{{ $serviceAreasUrl ?? '#' }}">@t('development.service_areas_all')</a>
            {{-- Inbound link to the national pillar (silo head): the pillar's only
                 entry point besides the sitemap, by design (no megamenu entry). --}}
            <a class="btn btn--secondary btn--mono" href="@route('development/belgium')">@t('seo.h1_dev_belgium')</a>
        </div>
    </section>
    @endif

    @include('theme.partials.faq')

    @include('theme.partials.dev-further-reading')
@endsection
