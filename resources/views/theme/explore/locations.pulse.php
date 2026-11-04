@extends('theme.layouts.main')

@section('content')
<section class="hero">
    <div class="wrap">
        <span class="kicker r"><span class="kicker__index">/</span> @t('explore.locations_kicker')</span>
        <h1 class="hero__h1 r r--d1">@t('seo.h1_explore_locations')</h1>
        <p class="hero__lead r r--d2">@t('explore.locations_intro_full')</p>
    </div>
</section>

<section class="section" aria-label="@t('explore.locations_map')">

        <div class="locmap r">
            <div class="locmap__stage">
                <svg class="locmap__svg" viewBox="0 0 640 480" data-draw aria-hidden="true">
                    <path class="locmap__contour" d="M40 120 Q160 60 320 110 T600 90"/>
                    <path class="locmap__contour" d="M20 200 Q180 150 340 200 T620 180"/>
                    <path class="locmap__contour" d="M40 300 Q200 250 360 300 T640 280"/>
                    <path class="locmap__route" d="M200 110 L130 250 L250 330 L300 150 L470 250 L560 340"/>
                </svg>
                <div id="locations-map"
                     class="locmap__svg"
                     role="img"
                     aria-label="@t('explore.locations_map')"
                     data-locations="{{ json_encode($locations ?? []) }}"
                     data-locmap></div>
            </div>
            <aside class="locmap__card" data-locmap-card aria-live="polite">
                <span class="locmap__no" data-loc-no>01</span>
                <span class="locmap__name" data-loc-name></span>
                <span class="locmap__type" data-loc-type></span>
                <p class="locmap__desc" data-loc-desc></p>
                <div class="locmap__rows">
                    <div><span>@t('explore.locations_best_light')</span><b data-loc-light></b></div>
                    <div><span>@t('explore.locations_access')</span><b data-loc-access></b></div>
                </div>
            </aside>
        </div>

</section>

<section class="section" aria-labelledby="sp-h">

        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index">@t('explore.locations_spots_prefix')</span> @t('explore.locations_spots_label')</span>
            <h2 id="sp-h" class="r">@t('explore.locations_list_heading')</h2>
        </div>
        @if(empty($locations))
            <p class="sg-label r fineprint">@t('explore.locations_empty')</p>
        @else
            <div class="features">
                @foreach($locations ?? [] as $index => $location)
                    <article class="project-card r @if($index % 3 === 1)r--d1@elseif($index % 3 === 2)r--d2@endif"
                             data-category="{{ $location->type ?? '' }}">
                        @if(!empty($location->image))
                            <img src="{{ $location->image }}"
                                 alt="{{ $location->imageAlt ?? '' }}"
                                 class="project-card__thumb"
                                 loading="lazy"
                                 width="400"
                                 height="250">
                        @else
                            <div class="project-card__thumb"></div>
                        @endif
                        <div class="project-card__head">
                            <div>
                                @if(!empty($location->type) || !empty($location->region))
                                    <div class="project-card__client">@if(!empty($location->type))@t('explore.locations_filter_' . $location->type)@endif@if(!empty($location->type) && !empty($location->region)) · @endif@if(!empty($location->region)){{ $regionLabels[$location->region] ?? $location->region }}@endif</div>
                                @endif
                                <h3 class="project-card__title">
                                    @if(!empty($location->url))
                                        <a href="{{ $location->url }}">{{ $location->name ?? '' }}</a>
                                    @else
                                        {{ $location->name ?? '' }}
                                    @endif
                                </h3>
                            </div>
                        </div>
                        @if(!empty($location->description))
                            <p class="project-card__role">{{ $location->description }}</p>
                        @endif
                        <div class="project-card__foot">
                            @if(!empty($location->bestLight))
                                <span class="project-card__metric">@t('explore.locations_best_light') <b>{{ $location->bestLight }}</b></span>
                            @endif
                            @if(!empty($location->access))
                                <span>@t('explore.locations_access'): {{ $location->access }}</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
        <p class="sg-label r fineprint">@t('explore.locations_fineprint')</p>

</section>
@endsection