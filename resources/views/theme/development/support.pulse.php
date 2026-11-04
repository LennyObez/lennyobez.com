@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('navigation.development')</span>
            <h1 class="hero__h1 r r--d1">@t('seo.h1_dev_support')</h1>
            <p class="hero__lead r r--d2">@t('development.support_intro_lead')</p>
            <div class="hero__actions r r--d3">
                <a class="btn btn--primary" href="@route('quote')">@t('development.cta_estimate') <span class="btn__arrow">&#8594;</span></a>
                <a class="btn btn--secondary" href="@route('contact')">@t('development.support_cta_contact')</a>
            </div>
        </div>
    </section>

    <section class="section u-pt-0" aria-label="@t('development.support_offers_label')">
        <div class="feature-cards">
            <article class="feature-card r">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h2 class="feature-card__title">@t('development.support_p1_title')</h2>
                <p class="feature-card__desc">@t('development.support_p1_desc')</p>
                <ul class="feature-card__list">
                    <li>@t('development.support_p1_1')</li>
                    <li>@t('development.support_p1_2')</li>
                    <li>@t('development.support_p1_3')</li>
                </ul>
            </article>
            <article class="feature-card r r--d1">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h2 class="feature-card__title">@t('development.support_p2_title')</h2>
                <p class="feature-card__desc">@t('development.support_p2_desc')</p>
                <ul class="feature-card__list">
                    <li>@t('development.support_p2_1')</li>
                    <li>@t('development.support_p2_2')</li>
                    <li>@t('development.support_p2_3')</li>
                </ul>
            </article>
            <article class="feature-card r r--d2">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h2 class="feature-card__title">@t('development.support_p3_title')</h2>
                <p class="feature-card__desc">@t('development.support_p3_desc')</p>
                <ul class="feature-card__list">
                    <li>@t('development.support_p3_1')</li>
                    <li>@t('development.support_p3_2')</li>
                    <li>@t('development.support_p3_3')</li>
                </ul>
            </article>
        </div>
    </section>

    <section class="section" aria-labelledby="how-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('development.support_process_kicker')</span>
            <h2 id="how-h" class="r">@t('development.support_process_heading')</h2>
            <p class="r">@t('development.support_process_intro')</p>
        </div>
        <ol class="proc proc--4 r">
            <li class="proc__step"><span class="proc__no">01</span><span class="proc__name">@t('development.support_step_1_name')</span><span class="proc__desc">@t('development.support_step_1_desc')</span></li>
            <li class="proc__step"><span class="proc__no">02</span><span class="proc__name">@t('development.support_step_2_name')</span><span class="proc__desc">@t('development.support_step_2_desc')</span></li>
            <li class="proc__step"><span class="proc__no">03</span><span class="proc__name">@t('development.support_step_3_name')</span><span class="proc__desc">@t('development.support_step_3_desc')</span></li>
            <li class="proc__step"><span class="proc__no">04</span><span class="proc__name">@t('development.support_step_4_name')</span><span class="proc__desc">@t('development.support_step_4_desc')</span></li>
        </ol>

        <div class="hero__actions r u-mt-12">
            <a class="btn btn--primary" href="@route('quote')">@t('development.cta_estimate') <span class="btn__arrow">&#8594;</span></a>
            <a class="btn btn--secondary" href="@route('development/migration')">@t('development.support_cta_migration')</a>
        </div>
    </section>

    @include('theme.partials.dev-further-reading')
@endsection
