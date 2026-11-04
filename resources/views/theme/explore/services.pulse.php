@extends('theme.layouts.main')

@section('content')
<section class="hero">
    <div class="wrap">
        <span class="kicker r"><span class="kicker__index">/</span> @t('navigation.explore')</span>
        <h1 class="hero__h1 r r--d1">@t('seo.h1_explore_services')</h1>
        <p class="hero__lead r r--d2">@t('explore.services_intro')</p>
    </div>
</section>

<section class="section u-pt-0" aria-label="@t('seo.h1_explore_services')">

        <div class="offers">
            <article class="offer r">
                <span class="offer__no">01</span>
                <h2 class="offer__title">@t('explore.services_a_title')</h2>
                <p class="offer__desc">@t('explore.services_a_desc')</p>
            </article>
            <article class="offer r r--d1">
                <span class="offer__no">02</span>
                <h2 class="offer__title">@t('explore.services_b_title')</h2>
                <p class="offer__desc">@t('explore.services_b_desc')</p>
            </article>
            <article class="offer r r--d2">
                <span class="offer__no">03</span>
                <h2 class="offer__title">@t('explore.services_c_title')</h2>
                <p class="offer__desc">@t('explore.services_c_desc')</p>
            </article>
            <article class="offer r r--d3">
                <span class="offer__no">04</span>
                <h2 class="offer__title">@t('explore.services_d_title')</h2>
                <p class="offer__desc">@t('explore.services_d_desc')</p>
            </article>
        </div>
        <div class="hero__actions r u-mt-12">
            <a class="btn btn--primary" href="@route('contact')">@t('explore.services_cta') <span class="btn__arrow">&#8594;</span></a>
        </div>

</section>
@endsection
