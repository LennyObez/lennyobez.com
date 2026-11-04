@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index">/</span> @t('testimonials.kicker')</span>
            <h1 class="hero__h1 r r--d1">@t('seo.h1_testimonials')</h1>
            <p class="hero__lead r r--d2">@t('testimonials.page_lead')</p>
            <div class="hero__actions r r--d3">
                <a class="btn btn--primary" href="@route('contact')">@t('navigation.get_in_touch') <span class="btn__arrow">&#8594;</span></a>
            </div>
            @include('theme.partials.reviews-button', ['rbUrl' => 'https://g.page/LennyObez', 'rbCount' => '17', 'rbScoreKey' => 'testimonials.rating_google_score', 'rbWordKey' => 'testimonials.rating_google_word', 'rbAriaKey' => 'testimonials.rating_google_aria', 'rbClass' => 'r r--d3'])
            @include('theme.partials.reviews-button', ['rbUrl' => 'https://www.pagesdor.be/entreprise/Huy/L13433699/Lenny+Obez/', 'rbCount' => '3', 'rbScoreKey' => 'testimonials.rating_score', 'rbWordKey' => 'testimonials.rating_word', 'rbAriaKey' => 'testimonials.rating_aria', 'rbClass' => 'r r--d3'])
        </div>
    </section>

    <section class="section u-pt-0" aria-label="@t('testimonials.heading')">
        <div class="tmnls__grid r">
            @foreach($testimonials as $t)
            <figure class="tmnl">
                <blockquote class="tmnl__quote">{{ $t['text'] }}</blockquote>
                <figcaption class="tmnl__by">
                    @if($t['photo'])
                        <img class="tmnl__photo" src="{{ $t['photo'] }}" alt="{{ $t['author'] }}" width="48" height="48" loading="lazy" decoding="async">
                    @else
                        <span class="tmnl__photo tmnl__photo--initials" aria-hidden="true">{{ $t['initials'] }}</span>
                    @endif
                    <span class="tmnl__meta">
                        <span class="tmnl__name">{{ $t['author'] }}</span>
                        @if($t['role'])<span class="tmnl__role">{{ $t['role'] }}</span>@endif
                    </span>
                </figcaption>
            </figure>
            @endforeach
        </div>
    </section>

    <section class="section section--alt" aria-labelledby="t-cta-h">
        <div class="sec-head r"><h2 id="t-cta-h">@t('testimonials.cta_heading')</h2><p>@t('testimonials.cta_text')</p></div>
        <a class="btn btn--primary r u-mt-4" href="@route('contact')">@t('testimonials.cta_button') <span class="btn__arrow">&#8594;</span></a>
    </section>
@endsection
