@extends('theme.layouts.main')

@section('content')
<section class="hero">
    <div class="wrap">
        <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('photography.galleries_kicker')</span>
        <h1 class="hero__h1 r r--d1">@t('seo.h1_photo_galleries')</h1>
        <p class="hero__lead r r--d2">@if(empty($galleries))@t('photography.galleries_dev_lead')@else@t('photography.galleries_lead')@endif</p>
    </div>
</section>

<section class="section u-pt-0" aria-labelledby="sets-h">

        @if(empty($galleries))
            {{-- "Contact sheet in development" empty state. The
                 skeleton lives inside the standard gallery containers so real
                 .gallery__item markup drops in 1:1 with no relayout. --}}
            <div class="sec-head"><span class="kicker r"><span class="kicker__index">@t('photography.sheet_kicker_index')</span> @t('photography.sheet_kicker')</span><h2 id="sets-h" class="r">@t('photography.sheet_heading')</h2></div>

            <div class="dev-status r" role="status" aria-label="@t('photography.sheet_kicker')">
                <span class="dev-status__title">gallery.status</span>
                <span class="dev-status__item"><i class="ds-dot ds-dot--zero" aria-hidden="true"></i><span class="k">sets</span> <b>@t('photography.status_sets')</b></span>
                <span class="dev-status__item"><i class="ds-dot ds-dot--pending" aria-hidden="true"></i><span class="k">ingest</span> <b>@t('photography.status_ingest')</b></span>
                <span class="dev-status__item"><i class="ds-dot ds-dot--ready" aria-hidden="true"></i><span class="k">exif pipeline</span> <b>@t('photography.status_exif')</b></span>
            </div>

            <div class="gallery gallery--pending" aria-label="@t('photography.sheet_heading')">
                <div class="gallery__grid gallery__grid--masonry r" id="set-grid">
                    <div class="gallery__item pend"><span class="ph u-ar-4x5"><span class="pend__no">A-01</span></span><span class="pend__meta"><span class="pend__genre">@t('photography.index_genre_portrait')</span><span class="pend__state">@t('photography.pend_state')</span></span></div>
                    <div class="gallery__item pend"><span class="ph u-ar-3x2"><span class="pend__no">A-02</span></span><span class="pend__meta"><span class="pend__genre">@t('photography.index_genre_corporate')</span><span class="pend__state">@t('photography.pend_state')</span></span></div>
                    <div class="gallery__item pend"><span class="ph u-ar-16x10"><span class="pend__no">A-03</span></span><span class="pend__meta"><span class="pend__genre">@t('photography.index_genre_automobile')</span><span class="pend__state">@t('photography.pend_state')</span></span></div>
                    <div class="gallery__item pend"><span class="ph u-ar-4x3"><span class="pend__no">A-04</span></span><span class="pend__meta"><span class="pend__genre">@t('photography.index_genre_aerial')</span><span class="pend__state">@t('photography.pend_state')</span></span></div>
                    <div class="gallery__item pend"><span class="ph u-ar-3x4"><span class="pend__no">A-05</span></span><span class="pend__meta"><span class="pend__genre">@t('photography.index_genre_animals')</span><span class="pend__state">@t('photography.pend_state')</span></span></div>
                    <div class="gallery__item pend"><span class="ph u-ar-3x2"><span class="pend__no">A-06</span></span><span class="pend__meta"><span class="pend__genre">@t('photography.index_genre_events')</span><span class="pend__state">@t('photography.pend_state')</span></span></div>
                    <div class="gallery__item pend"><span class="ph u-ar-1x1"><span class="pend__no">A-07</span></span><span class="pend__meta"><span class="pend__genre">@t('photography.index_genre_product')</span><span class="pend__state">@t('photography.pend_state')</span></span></div>
                    <div class="gallery__item pend"><span class="ph u-ar-4x3"><span class="pend__no">A-08</span></span><span class="pend__meta"><span class="pend__genre">@t('photography.index_genre_realestate')</span><span class="pend__state">@t('photography.pend_state')</span></span></div>
                    <div class="gallery__item pend"><span class="ph u-ar-5x4"><span class="pend__no">A-09</span></span><span class="pend__meta"><span class="pend__genre">@t('photography.index_genre_reportage')</span><span class="pend__state">@t('photography.pend_state')</span></span></div>
                </div>
            </div>
        @else
            <div class="sec-head"><span class="kicker r"><span class="kicker__index">@t('photography.sets_kicker_index')</span> @t('photography.sets_kicker')</span><h2 id="sets-h" class="r">@t('photography.sets_heading')</h2></div>
            <div class="sets r">
                @foreach($galleries ?? [] as $gallery)
                    <a class="set" href="#set" data-set="{{ $gallery->title ?? '' }}" data-sub="{{ $gallery->subtitle ?? '' }}"><span class="set__img"></span><span class="set__meta"><span class="set__title">{{ $gallery->title ?? '' }}</span><span class="set__sub">{{ $gallery->subtitle ?? '' }}</span></span></a>
                @endforeach
            </div>
        @endif

</section>

@if(empty($galleries))
{{-- Reroutes: the click that landed on an in-development sheet is never wasted. --}}
<section class="section sec--routes" aria-labelledby="route-h">
        <div class="sec-head"><span class="kicker r"><span class="kicker__index">@t('photography.routes_kicker_index')</span> @t('photography.routes_kicker')</span><h2 id="route-h" class="r">@t('photography.routes_heading')</h2></div>
        <div class="route-grid r">
            <a class="route" href="@route('photography/behind-the-scenes')">
                <span class="route__no">01 /</span>
                <h3 class="route__title">@t('photography.route_gear_title')</h3>
                <p class="route__line">@t('photography.route_gear_line')</p>
                <span class="route__go">@t('photography.route_gear_go') <span class="arr">&#8594;</span></span>
            </a>
            <a class="route" href="@route('photography/quote')">
                <span class="route__no">02 /</span>
                <h3 class="route__title">@t('photography.route_quote_title')</h3>
                <p class="route__line">@t('photography.route_quote_line')</p>
                <span class="route__go">@t('photography.route_quote_go') <span class="arr">&#8594;</span></span>
            </a>
            <a class="route" href="@route('photography/services')">
                <span class="route__no">03 /</span>
                <h3 class="route__title">@t('photography.route_services_title')</h3>
                <p class="route__line">@t('photography.route_services_line')</p>
                <span class="route__go">@t('photography.route_services_go') <span class="arr">&#8594;</span></span>
            </a>
        </div>
</section>
@endif

@if(!empty($galleries))
<section class="section" id="set" aria-labelledby="set-h">

        <div class="sec-head sec-head--between">
            <div class="sec-head u-m0"><span class="kicker r"><span class="kicker__index">@t('photography.set_kicker_index')</span> <span data-set-name>{{ ($galleries[0]->title ?? '') }}</span></span><h2 id="set-h" class="r" data-set-title>{{ ($galleries[0]->title ?? '') }}</h2><p class="set-sub" data-set-sub>{{ ($galleries[0]->subtitle ?? '') }}</p></div>
            <div class="gallery-switch r" role="group" aria-label="@t('photography.grid_layout_label')">
                <span class="gallery-switch__label">@t('photography.layout_label')</span>
                <button type="button" data-grid="masonry" aria-pressed="true">@t('photography.layout_masonry')</button>
                <button type="button" data-grid="uniform" aria-pressed="false">@t('photography.layout_uniform')</button>
                <button type="button" data-grid="editorial" aria-pressed="false">@t('photography.layout_editorial')</button>
            </div>
        </div>

    <div class="gallery" aria-label="@t('photography.set_view_label', ['set' => ($galleries[0]->title ?? '')])">
        <div class="wrap">
            <div class="gallery__grid gallery__grid--masonry" id="set-grid">
                @if(empty($galleries[0]->photos))
                    <p class="set-sub">@t('photography.gallery_empty')</p>
                @else
                    @foreach($galleries[0]->photos ?? [] as $photo)
                        <button class="gallery__item" type="button" data-cat="{{ $photo->category ?? '' }}" data-title="{{ $photo->title ?? '' }}" data-exif="{{ $photo->exif ?? '' }}" aria-label="{{ $photo->alt ?? ($photo->title ?? '') }}"><span class="ph u-ar-{{ $photo->aspectRatio ?? '4x5' }}"></span><span class="gallery__category">{{ $photo->category ?? '' }}</span><span class="gallery__exif">{{ $photo->exif ?? '' }}</span></button>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</section>
@endif

<dialog class="lightbox" id="lightbox" aria-label="@t('photography.lightbox_label')">
    <span class="lightbox__counter">01 / 12</span>
    <button class="lightbox__close" type="button" aria-label="@t('photography.lightbox_close')"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/></svg></button>
    <button class="lightbox__prev" type="button" aria-label="@t('photography.lightbox_prev')"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M15 5l-7 7 7 7" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
    <div class="lightbox__image">
        <span data-lb-caption class="lightbox__caption"></span>
    </div>
    <button class="lightbox__next" type="button" aria-label="@t('photography.lightbox_next')"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
    <div class="lightbox__exif" hidden><span data-lb-exif></span></div>
    <button class="btn btn--mono lightbox__exif-toggle" type="button" data-exif-toggle aria-expanded="false">@t('photography.lightbox_exif_toggle')</button>
</dialog>
@endsection
