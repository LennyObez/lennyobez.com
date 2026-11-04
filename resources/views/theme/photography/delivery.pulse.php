@extends('theme.layouts.main')

@section('content')
    {{-- Delivery header: ref, client, lead, mono meta strip + licensed chip. --}}
    <div class="wrap">
        <header class="dlv-head">
            <span class="kicker r r--eager"><span class="kicker__index">@t('photography.dlv_kicker_index')</span> {{ $delivery['ref'] }}</span>
            <h1 class="r r--eager r--d1">@if(!empty($clientUrl))<a href="{{ $clientUrl }}">{{ $delivery['client'] }}</a>@else{{ $delivery['client'] }}@endif</h1>
            <p class="dlv-lead r r--eager r--d2">{{ $deliveryLead }}</p>
            <p class="dlv-meta r r--d3">
                <span><span class="k">@t('photography.dlv_k_ref')</span>{{ $delivery['ref'] }}</span>
                <span><span class="k">@t('photography.dlv_k_delivered')</span>{{ $delivery['delivered'] }}</span>
                <span><span class="k">@t('photography.dlv_k_shoot')</span>@t('photography.dlv_shoot_' . $delivery['shootKey'])</span>
                <span><span class="k">@t('photography.dlv_k_frames')</span>{{ $frameCount }}</span>
                <a class="dlv-lic-chip" href="#licence"><i aria-hidden="true"></i>@t('photography.dlv_licensed')</a>
            </p>
        </header>
    </div>

    {{-- Licence panel: the heart of the page. Two rules, nothing else. --}}
    <section class="section sec--lic" id="licence" aria-labelledby="lic-h">
        <div class="lic r">
            <h2 class="lic__head" id="lic-h"><i aria-hidden="true"></i>@t('photography.dlv_lic_head')</h2>
            <p class="lic__statement">@tRaw('photography.dlv_lic_statement', ['client' => '<b>' . $delivery['client'] . '</b>'])</p>
            <div class="lic__rules">
                <div class="lic__rule">
                    <span class="lic__rule-label">@t('photography.dlv_rule1_label')</span>
                    <p class="lic__rule-text">@t('photography.dlv_rule1_text')</p>
                    <span class="lic__credit">
                        <code>Photo : Lenny Obez · lennyobez.com</code>
                        <button class="copy-pill" type="button" data-copy="Photo : Lenny Obez · lennyobez.com" data-copied-label="@t('photography.dlv_copied')" aria-label="@t('photography.dlv_copy')"><i aria-hidden="true"></i><span data-copy-label>@t('photography.dlv_copy')</span></button>
                    </span>
                </div>
                <div class="lic__rule">
                    <span class="lic__rule-label">@t('photography.dlv_rule2_label')</span>
                    <p class="lic__rule-text">@t('photography.dlv_rule2_text')</p>
                </div>
            </div>
            <p class="lic__foot">@t('photography.dlv_lic_foot')</p>
        </div>
    </section>

    {{-- The frames: one figure per delivered image, EXIF readout always visible. --}}
    <section class="section sec--frames" id="frames" aria-labelledby="frames-h">
        <div class="sec-head sec-head--between">
            <div class="sec-head u-m0"><span class="kicker r"><span class="kicker__index">frames /</span> {{ $frameCount }}</span><h2 id="frames-h" class="r">@t('photography.dlv_frames_heading')</h2></div>
            <span class="dlv-meta r" aria-hidden="true"><span><span class="k">@t('photography.dlv_k_resolution')</span>2048px · jpg</span></span>
        </div>

        <div class="dlv-grid r" style="--frame-ratio: {{ $frameRatio }}">
            @foreach($frames as $frame)
            <figure class="frame" id="{{ $frame['anchor'] }}">
                <div class="frame__media">
                    <span class="frame__no">{{ $frame['no'] }}</span>
                    <picture>
                        @if($frame['has1024'])
                        {{-- Responsive pair when the pipeline produced the -1024 variant:
                             phones and the half-width grid columns pick the 1024 file,
                             large viewports keep the full 2048 export. --}}
                        <source type="image/avif" srcset="{{ $frame['src'] }}-1024.avif {{ $frame['width1024'] }}w, {{ $frame['src'] }}.avif {{ $frame['width'] }}w" sizes="(max-width: 900px) 100vw, 50vw">
                        <source type="image/webp" srcset="{{ $frame['src'] }}-1024.webp {{ $frame['width1024'] }}w, {{ $frame['src'] }}.webp {{ $frame['width'] }}w" sizes="(max-width: 900px) 100vw, 50vw">
                        <img src="{{ $frame['src'] }}.jpg" srcset="{{ $frame['src'] }}-1024.jpg {{ $frame['width1024'] }}w, {{ $frame['src'] }}.jpg {{ $frame['width'] }}w" sizes="(max-width: 900px) 100vw, 50vw" alt="{{ $frame['caption'] }}" width="{{ $frame['width'] }}" height="{{ $frame['height'] }}" loading="lazy" decoding="async">
                        @else
                        <source type="image/avif" srcset="{{ $frame['src'] }}.avif">
                        <source type="image/webp" srcset="{{ $frame['src'] }}.webp">
                        <img src="{{ $frame['src'] }}.jpg" alt="{{ $frame['caption'] }}" width="{{ $frame['width'] }}" height="{{ $frame['height'] }}" loading="lazy" decoding="async">
                        @endif
                    </picture>
                </div>
                <figcaption class="frame__body">
                    <p class="frame__cap">{{ $frame['caption'] }}</p>
                    <span class="frame__row">
                        <span>&copy; {{ $delivery['year'] }} Lenny Obez</span>
                        <span class="frame__links">
                            <a class="frame__lic" href="#licence">@t('photography.dlv_nav_licence')</a>
                            <a class="frame__anchor" href="#{{ $frame['anchor'] }}" data-copied-label="@t('photography.dlv_copied')" title="@t('photography.dlv_anchor_title')" aria-label="@t('photography.dlv_anchor_title') · {{ $frame['num'] }}">&para; #{{ $frame['num'] }}</a>
                            <a class="frame__dl" href="{{ $frame['src'] }}.jpg" download>@t('photography.dlv_download') &darr;</a>
                        </span>
                    </span>
                </figcaption>
                <div class="exif">
                    <span class="exif__label">exif</span>
                    <div class="exif__grid">
                        @if($frame['captured'])<span class="exif__row"><span class="k">@t('photography.dlv_x_captured')</span><span class="v">{{ $frame['captured'] }}</span></span>@endif
                        @if($frame['body'])<span class="exif__row"><span class="k">@t('photography.dlv_x_body')</span><span class="v">{{ $frame['body'] }}</span></span>@endif
                        @if($frame['lens'])<span class="exif__row"><span class="k">@t('photography.dlv_x_lens')</span><span class="v">{{ $frame['lens'] }}</span></span>@endif
                        @if($frame['exposure'])<span class="exif__row"><span class="k">@t('photography.dlv_x_exposure')</span><span class="v">{{ $frame['exposure'] }}</span></span>@endif
                    </div>
                </div>
            </figure>
            @endforeach
        </div>
    </section>

    {{-- Closing band: the visitor who wants images like these. --}}
    <section class="section sec--close" aria-label="@t('photography.dlv_cta_heading')">
        <div class="dlv-cta r">
            <span class="dlv-cta__meta">@t('photography.dlv_cta_meta')</span>
            <h2 class="dlv-cta__h">@t('photography.dlv_cta_heading')</h2>
            <p class="dlv-cta__line">@t('photography.dlv_cta_line')</p>
            <div class="dlv-cta__row">
                <a class="btn btn--primary" href="@route('photography/quote')">@t('photography.dlv_cta_btn') <span class="btn__arrow">&#8594;</span></a>
                <a class="dlv-cta__lic" href="@route('photography/quote')#licences">@t('photography.dlv_cta_lic') &#8594;</a>
            </div>
        </div>
    </section>
@endsection
