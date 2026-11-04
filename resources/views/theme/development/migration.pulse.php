@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('navigation.development')</span>
            <h1 class="hero__h1 r r--d1">@t('seo.h1_dev_migration')</h1>
            <p class="hero__lead r r--d2">@t('development.migration_intro_lead')</p>
            <div class="hero__actions r r--d3">
                {{-- Primary goes to the contact form with the migration subject preselected
                     (?sujet=migration, read by ContactController::show); the estimator has
                     no migration option, so it stays as the secondary path. --}}
                <a class="btn btn--primary" href="@route('contact')?sujet=migration">@t('development.migration_cta_contact') <span class="btn__arrow">&#8594;</span></a>
                <a class="btn btn--secondary" href="@route('quote')">@t('development.cta_estimate')</a>
                <a class="btn btn--secondary" href="@route('development/support')">@t('development.migration_cta_support')</a>
            </div>
        </div>
    </section>

    <section class="section u-pt-0" aria-label="@t('development.migration_offers_label')">
        <div class="feature-cards">
            <article class="feature-card r">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h2 class="feature-card__title">@t('development.migration_free_title')</h2>
                <p class="feature-card__desc">@t('development.migration_free_desc')</p>
                <ul class="feature-card__list">
                    <li>@t('development.migration_free_1')</li>
                    <li>@t('development.migration_free_2')</li>
                    <li>@t('development.migration_free_3')</li>
                    <li>@t('development.migration_free_4')</li>
                    <li>@t('development.migration_free_5')</li>
                </ul>
            </article>
            <article class="feature-card r r--d1">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h2 class="feature-card__title">@t('development.migration_paid_title')</h2>
                <p class="feature-card__desc">@t('development.migration_paid_desc')</p>
                <ul class="feature-card__list">
                    <li>@t('development.migration_paid_1')</li>
                    <li>@t('development.migration_paid_2')</li>
                    <li>@t('development.migration_paid_3')</li>
                    <li>@t('development.migration_paid_4')</li>
                    <li><a class="link" href="@route('quote')">@t('development.migration_paid_5')</a></li>
                </ul>
            </article>
        </div>
    </section>

    <section class="section" aria-labelledby="how-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('development.migration_process_kicker')</span>
            <h2 id="how-h" class="r">@t('development.migration_process_heading')</h2>
            <p class="r">@t('development.migration_process_intro')</p>
        </div>
        <ol class="proc proc--5 r">
            <li class="proc__step"><span class="proc__no">01</span><span class="proc__name">@t('development.migration_step_1_name')</span><span class="proc__desc">@t('development.migration_step_1_desc')</span></li>
            <li class="proc__step"><span class="proc__no">02</span><span class="proc__name">@t('development.migration_step_2_name')</span><span class="proc__desc">@t('development.migration_step_2_desc')</span></li>
            <li class="proc__step"><span class="proc__no">03</span><span class="proc__name">@t('development.migration_step_3_name')</span><span class="proc__desc">@t('development.migration_step_3_desc')</span></li>
            <li class="proc__step"><span class="proc__no">04</span><span class="proc__name">@t('development.migration_step_4_name')</span><span class="proc__desc">@t('development.migration_step_4_desc')</span></li>
            <li class="proc__step"><span class="proc__no">05</span><span class="proc__name">@t('development.migration_step_5_name')</span><span class="proc__desc">@t('development.migration_step_5_desc')</span></li>
        </ol>

        <div class="hero__actions r u-mt-12">
            <a class="btn btn--primary" href="@route('contact')?sujet=migration">@t('development.migration_cta_contact') <span class="btn__arrow">&#8594;</span></a>
            <a class="btn btn--secondary" href="@route('quote')">@t('development.cta_estimate')</a>
            <a class="btn btn--secondary" href="@route('development/case-studies')">@t('development.cta_past_work')</a>
        </div>
    </section>

    @include('theme.partials.dev-further-reading')
@endsection
