@extends('theme.layouts.main')

@section('content')
<div class="cs-progress" aria-hidden="true"></div>

@if(count($caseToc ?? []) >= 2)
<nav class="cs-toc" aria-label="@t('development.case_toc_label')">
    @foreach($caseToc as $i => $s)
        <a href="#{{ $s['id'] }}"@if($i === 0) class="is-active"@endif><i>{{ $s['n'] }}</i><span>{{ $s['title'] }}</span></a>
    @endforeach
    @if(!empty($project->screenshots))
        <a href="#s-screens"><i>{{ str_pad((string) (count($caseToc) + 1), 2, '0', STR_PAD_LEFT) }}</i><span>@t('development.screens')</span></a>
    @endif
</nav>
@endif

<div class="cd-wrap cd-wrap--case">
    <nav class="breadcrumbs" aria-label="@t('development.breadcrumbs_label')">
        <ol><li><a href="@route('home')">@t('navigation.home')</a></li><li><a href="@route('development')">@t('navigation.development')</a></li><li><a href="{{ $projectsUrl ?? '#' }}">@t('navigation.case_studies')</a></li><li aria-current="page">{{ $project->name }}</li></ol>
    </nav>

    <article>
        {{-- 1 · COVER: branded motif hero, works without a photo --}}
        <header class="ca__cover{{ !empty($project->image) ? ' ca__cover--image' : '' }}">
            @if(!empty($project->image))
                <img class="ca__cover-media" src="{{ $project->image }}" alt="{{ $project->imageAlt ?? $project->name }}" width="1600" height="1000" fetchpriority="high" decoding="async">
                <span class="ca__cover-overlay" aria-hidden="true"></span>
            @endif
            <span class="ca__cover-ghost" aria-hidden="true">{{ $caseIndex }}</span>
            <div class="ca__cover-top">
                <span class="ca__cover-tag">@t('development.case_study')</span>
                <span class="ca__cover-id">@if($project->year){{ $project->year }} · @endif{{ $caseIndex }}</span>
            </div>
            <div class="ca__cover-inner">
                <span class="ck">@t('navigation.development')@if($project->role) · {{ $project->role }}@endif</span>
                <h1 class="ct">{{ $project->name }}</h1>
                @if(!empty($project->excerpt))<p class="ca__cover-dek">{{ $project->excerpt }}</p>@endif
            </div>
        </header>

        {{-- 2 · CLIENT BAND --}}
        @if(!empty($project->client))
        <div class="client-band">
            <span class="client-band__logo">@if(!empty($project->clientLogo))<img class="client-band__logo-img" src="{{ $project->clientLogo }}" alt="{{ $project->client }}" loading="lazy">@else<span class="client-band__logo-txt">{{ $project->clientShort ?? $project->client }}</span>@endif</span>
            <div class="client-band__body">
                <span class="client-band__role">@t('development.built_for')</span>
                <span class="client-band__name">{{ $project->client }}</span>
                @if($project->engagementType || $project->engagementRole)
                <span class="engagement">
                    @if($project->engagementType)<span class="tag-emp"><i></i> {{ $project->engagementType }}</span>@endif
                    @if($project->engagementRole)<span>{{ $project->engagementRole }}@if($project->engagementStart) · <b>{{ $project->engagementStart }}@if($project->engagementEnd) – {{ $project->engagementEnd }}@endif</b>@endif</span>@endif
                </span>
                @endif
            </div>
            <div class="client-band__actions">
                @if(!empty($project->url))
                    <a class="client-band__cta client-band__cta--secondary" href="{{ $project->url }}" target="_blank" rel="noopener">@t('development.visit_site') <span aria-hidden="true">↗</span></a>
                @endif
                @if(!empty($clientUrl))
                    <a class="client-band__cta client-band__cta--tertiary" href="{{ $clientUrl }}">@t('development.client_page') <span aria-hidden="true">→</span></a>
                @endif
                <a class="client-band__cta client-band__cta--tertiary" href="{{ $projectsUrl ?? '#' }}">@t('development.all_work') <span aria-hidden="true">→</span></a>
            </div>
        </div>
        @endif

        {{-- 3 · BODY GRID --}}
        <div class="ca__grid">
            <div class="ca__body">
                {{-- Trusted HTML: import-authored (single author), sectioned server-side. --}}
                {!! $caseBody ?? '' !!}
            </div>
            <aside class="ca__rail">
                <p class="ca__rail-h">@t('development.case_details')</p>
                @if($project->year)
                <div class="facts">
                    <div class="fact"><b>{{ $project->year }}</b><span>@t('development.case_year')</span></div>
                </div>
                @endif
                @if(!empty($project->technologies))
                <div class="ca__spec">
                    <span class="ca__spec-label">@t('development.case_stack')</span>
                    <div class="ca__spec-chips">@foreach($project->technologies as $tech)<span>{{ $tech }}</span>@endforeach</div>
                </div>
                @endif
            </aside>
        </div>

        {{-- 3b · METRICS: numeric facts other than years, shown large --}}
        @if(!empty($caseMetrics))
        <section class="ca__metrics" aria-label="@t('development.case_details')">
            @foreach($caseMetrics as $mtr)
            <div class="ca__metric">
                <span class="ca__metric-v">@if($mtr['prefix'] !== '')<em>{{ $mtr['prefix'] }}</em>@endif<b class="cs-cnt" data-to="{{ $mtr['to'] }}"@if($mtr['comma']) data-comma="1"@endif>{{ $mtr['comma'] ? number_format($mtr['to']) : $mtr['to'] }}</b>@if($mtr['suffix'] !== '')<em>{{ $mtr['suffix'] }}</em>@endif</span>
                <span class="ca__metric-l">{{ $mtr['label'] }}</span>
            </div>
            @endforeach
        </section>
        @endif

        {{-- 4 · SCREENS --}}
        @if(!empty($project->screenshots))
        <div class="cd-sec-h" id="s-screens"><span>@t('development.screens')</span></div>
        <div class="cd-shots">
            @foreach($project->screenshots as $i => $shot)
                <span class="cd-shot{{ $i === 0 ? ' is-wide' : '' }}">
                    <picture class="cover-img"><img src="{{ $shot->image }}" alt="{{ $shot->alt ?? $project->name }}" width="1600" height="1000" loading="lazy" decoding="async"></picture>
                </span>
            @endforeach
        </div>
        @endif

        {{-- 5 · PRESS --}}
        @if(!empty($project->press))
        <div class="cd-sec-h"><span>@t('development.press_heading')</span></div>
        <ul class="cd-press">
            @foreach($project->press as $item)
                <li class="cd-press__item">
                    <a class="cd-press__link" href="{{ $item['url'] }}" target="_blank" rel="noopener">
                        <span class="cd-press__title">{{ $item['title'] }}</span>
                        <span class="cd-press__meta">
                            <span class="cd-press__media">{{ $item['media'] }}</span>
                            @if(!empty($item['date']))<span class="cd-press__date">{{ $item['date'] }}</span>@endif
                        </span>
                        <span class="cd-press__ext" aria-hidden="true">↗</span>
                    </a>
                </li>
            @endforeach
        </ul>
        @endif

        {{-- 6 · RELATED WRITING --}}
        @if(!empty($related))
        <section class="pd-related" aria-labelledby="cdrel-h">
            <p class="pd-related__h" id="cdrel-h">@t('development.related_writing')</p>
            <div class="cd-rel-grid">
                @foreach($related as $item)
                    <a class="cd-rel" href="@route('development/articles')/{{ $item->slug }}">
                        <span class="cd-rel__img">
                            <picture class="cover-img">
                                @if(!empty($item->thumbImage))
                                    <img src="{{ $item->thumbImage }}" alt="{{ $item->thumbAlt ?? $item->title }}" width="1600" height="1000" loading="lazy" decoding="async">
                                @else
                                    <source type="image/avif" srcset="/assets/images/placeholders/cover-16x10.avif">
                                    <img src="/assets/images/placeholders/cover-16x10.jpg" alt="{{ $item->title }}" width="1600" height="1000" loading="lazy" decoding="async">
                                @endif
                            </picture>
                        </span>
                        <span class="cd-rel__b">
                            @if($item->category)<span class="ck">{{ $item->category }}</span>@endif
                            <span class="cd-rel__t">{{ $item->title }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- 6b · CTA: the case study is proof, so a convinced reader gets a next step beyond prev/next. --}}
        <section class="pd-related" aria-labelledby="case-cta-h">
            <p class="pd-related__h" id="case-cta-h">@t('development.case_cta_heading')</p>
            <p>@t('development.case_cta_line')</p>
            <div class="hero__actions u-mt-4">
                <a class="btn btn--primary" href="@route('quote')">@t('development.case_cta_btn') <span class="btn__arrow">&#8594;</span></a>
                @include('theme.partials.reviews-button', ['rbUrl' => 'https://g.page/LennyObez', 'rbCount' => '17', 'rbScoreKey' => 'testimonials.rating_google_score', 'rbWordKey' => 'testimonials.rating_google_word', 'rbAriaKey' => 'testimonials.rating_google_aria'])
            </div>
        </section>

        {{-- 7 · PREV / NEXT --}}
        @if(!empty($prevProject) || !empty($nextProject))
        <nav class="cd-nav" aria-label="@t('development.project_nav_label')">
            @if(!empty($prevProject))
                <a class="is-prev" href="@route('development/case-studies')/{{ $prevProject->slug }}">
                    <span class="cd-nav__arrow" aria-hidden="true">←</span>
                    <span class="cd-nav__txt"><span class="cd-nav__d">@t('development.prev_project')</span><span class="cd-nav__t">{{ $prevProject->name }}</span></span>
                </a>
            @else
                <span></span>
            @endif
            @if(!empty($nextProject))
                <a class="is-next" href="@route('development/case-studies')/{{ $nextProject->slug }}">
                    <span class="cd-nav__txt"><span class="cd-nav__d">@t('development.next_project')</span><span class="cd-nav__t">{{ $nextProject->name }}</span></span>
                    <span class="cd-nav__arrow" aria-hidden="true">→</span>
                </a>
            @endif
        </nav>
        @endif
    </article>
</div>
@endsection
