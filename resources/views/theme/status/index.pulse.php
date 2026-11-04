@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index">/</span> @t('navigation.status')</span>
            <h1 class="hero__h1 r r--d1">@t('status.heading')</h1>
            <p class="hero__lead r r--d2">@t('status.lead')</p>
        </div>
    </section>

    {{-- Overall answer: colour, dot, words and figures, never colour alone. --}}
    <section class="sec sec--band" aria-labelledby="band-h">
        <div class="wrap">
            <h2 class="st-sr" id="band-h">@t('status.global_state')</h2>
            {{-- Variant follows the WORST live state: red only for a real outage,
                 amber when the worst ongoing issue is a degradation. --}}
            <div class="st-banner r@if(($overall ?? 'healthy') === 'unhealthy') st-banner--down@elseif(($overall ?? 'healthy') === 'degraded') st-banner--deg@endif">
                <span class="st-banner__dot" aria-hidden="true"></span>
                <div>
                    <p class="st-banner__t">{{ $headline ?? '' }}</p>
                    <p class="st-banner__d">{{ $bannerSub ?? '' }}</p>
                </div>
                @if(($overallUptime ?? null) !== null)
                <div class="st-banner__stat">
                    <span class="k">@t('status.stat_k')</span>
                    <span class="v">{{ $overallUptime }}&nbsp;%</span>
                </div>
                @endif
            </div>

            <p class="st-legend r">
                <span class="st-legend__label">@t('status.legend_label')</span>
                <span class="st-legend__items">
                    <span class="st-legend__item"><span class="d d--ok" aria-hidden="true"></span>@t('status.operational')</span>
                    <span class="st-legend__item"><span class="d d--deg" aria-hidden="true"></span>@t('status.degraded')</span>
                    <span class="st-legend__item"><span class="d d--down" aria-hidden="true"></span>@t('status.down')</span>
                    <span class="st-legend__item"><span class="d d--nd" aria-hidden="true"></span>@t('status.legend_nodata')</span>
                </span>
            </p>
        </div>
    </section>

    {{-- One reading per service and day; each cell's aria-label doubles as its tooltip (CSS attr()). Today's
         cell carries the tabindex, status.js adds a roving tabindex, and the page stays complete without it. --}}
    <section class="sec sec--svcs" aria-labelledby="svcs-h">
        <div class="wrap">
            <div class="sec-head"><span class="kicker r"><span class="kicker__index">@t('status.svc_kicker')</span> {{ str_pad((string) count($checks ?? []), 2, '0', STR_PAD_LEFT) }}</span><h2 id="svcs-h" class="r">@t('status.svc_heading')</h2></div>

            <div class="st-list r">
                @foreach(($checks ?? []) as $check)
                <div class="st-row">
                    <div class="st-row__top">
                        <i class="st-dot st-dot--{{ ($check['stateKey'] ?? 'healthy') === 'unhealthy' ? 'down' : (($check['stateKey'] ?? '') === 'degraded' ? 'deg' : 'ok') }}" aria-hidden="true"></i>
                        <span class="st-row__name">{{ $check['nameShort'] ?? $check['name'] }}<span class="st-sr">, {{ mb_strtolower($check['state']) }} @t('status.today_suffix')</span>@if(!empty($check['tech']))<small>{{ $check['tech'] }}</small>@endif</span>
                        @if($check['uptime'] !== null)<span class="st-row__pct"><b>{{ $check['uptime'] }}&nbsp;%</b><small>@t('status.pct_window')</small></span>@endif
                    </div>
                    {{-- role="img": the strip's aria-label is the text alternative for the whole row. --}}
                    <div class="st-days" role="img" aria-label="{{ $check['daysAria'] ?? $check['name'] }}">@foreach($check['bars'] as $bar)<span class="d d--{{ $bar['state'] === 'up' ? 'ok' : ($bar['state'] === 'degraded' ? 'deg' : ($bar['state'] === 'down' ? 'down' : 'nd')) }}" role="listitem"@if($bar['today']) tabindex="0"@endif aria-label="{{ $bar['label'] }} · @if($bar['state'] === 'up')@t('status.operational')@elseif($bar['state'] === 'degraded')@t('status.degraded')@elseif($bar['state'] === 'down')@t('status.down')@else@t('status.legend_nodata')@endif"></span>@endforeach</div>
                    <div class="st-ticks" aria-hidden="true">@foreach(($ticks ?? []) as $tick)<span class="gc-{{ $tick['col'] }}">{{ $tick['label'] }}</span>@endforeach</div>
                </div>
                @endforeach
            </div>

            <p class="st-window-note">@t('status.window_note')</p>

            <p class="st-how">@t('status.how_note') <a href="@route('colophon')">@t('status.how_link')</a></p>
        </div>
    </section>

    <section class="sec sec--inc" aria-labelledby="inc-h">
        <div class="wrap">
            <div class="sec-head"><span class="kicker r"><span class="kicker__index">@t('status.inc_kicker')</span> @t('status.inc_window')</span><h2 id="inc-h" class="r">@t('status.past_incidents')</h2></div>

            @if(empty($incidents))
                <span class="st-state-label r">@t('status.state_label_zero')</span>
                <div class="inc-empty r">
                    <span class="inc-empty__line"><i aria-hidden="true"></i>@t('status.inc_empty_line')</span>
                    <p class="inc-empty__sub">@t('status.inc_empty_sub')</p>
                </div>
            @else
                <div class="inc-list r">
                    @foreach($incidents as $incident)
                    <article class="inc">
                        <span class="inc__date">{{ $incident['date'] }}</span>
                        <div class="inc__body">
                            <h3 class="inc__title">{{ $incident['service'] }} · {{ $incident['state'] }}</h3>
                            @if(!empty($incident['desc']))<p class="inc__note">{{ $incident['desc'] }}</p>@endif
                            <p class="inc__meta"><span>@t('status.inc_service') {{ $incident['serviceInline'] ?? $incident['service'] }}</span><span>@t('status.inc_duration') {{ $incident['durationLabel'] ?? '' }}</span>@if(empty($incident['ongoing']))<span class="inc__resolved"><i aria-hidden="true"></i>@t('status.inc_resolved')</span>@else<span>@t('status.inc_ongoing')</span>@endif</p>
                        </div>
                    </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
