@extends('theme.layouts.main')

{{-- One template per discipline (App\Support\Disciplines, built by DisciplineController). No invented numbers:
     the fact band renders only when a fact has a value. Content sits directly in .section (a nested .wrap would
     double the gutter); the hero and fact band are not .section, so they keep their own .wrap. --}}
@section('content')
<div class="disc">

    {{-- ============ hero ============ --}}
    <header class="hero disc-hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index">@t('disciplines.kicker_world') /</span> @t('disciplines.kicker_discipline') {{ $discipline['index'] }} @t('disciplines.kicker_of') 06</span>
            <h1 class="hero__h1 r r--d1">{{ $discipline['name'] }}</h1>
            <p class="hero__lead r r--d2">{{ $discipline['def'] }}</p>
            <figure class="disc-photo disc-photo--hero r r--d3">
                <span class="disc-photo__frame"><span>@t('disciplines.photo_frame')</span></span>
                <figcaption class="disc-photo__cap"><span class="loc">@t('disciplines.photo_cap')</span><span>@t('disciplines.photo_credit')</span></figcaption>
            </figure>
        </div>
    </header>

    {{-- ============ fact band (renders only when at least one fact has a value) ============ --}}
    @if($discipline['facts'] !== [])
    <section class="disc-facts-sec" aria-label="@t('disciplines.facts_aria')">
        <div class="wrap">
            <div class="disc-facts">
                @foreach($discipline['facts'] as $fact)
                <div class="disc-fact">
                    <span class="disc-fact__k">{{ $fact['k'] }}</span>
                    <span class="disc-fact__v">{{ $fact['v'] }}@if($fact['unit'] !== null)<small> {{ $fact['unit'] }}</small>@endif</span>
                    @if($fact['note'] !== null)<span class="disc-fact__note">{{ $fact['note'] }}</span>@endif
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ============ 01 · on the field ============ --}}
    <section class="section" aria-labelledby="disc-field-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index">@t('disciplines.sec_field_kick') /</span> 01</span>
            <h2 id="disc-field-h" class="r">@t('disciplines.field_h2')</h2>
        </div>
        <div class="disc-field">
            <div class="disc-field__prose">
                <p class="disc-field__lead">{{ $discipline['field'][0] }}</p>
                <p>{{ $discipline['field'][1] }}</p>
                <p><b>@t('disciplines.field_transfer_label')</b> {{ $discipline['transfer'] }}</p>
            </div>
            <div class="disc-field__photos" aria-label="@t('disciplines.field_photos_aria')">
                <figure class="disc-photo disc-photo--p1">
                    <span class="disc-photo__frame"><span>@t('disciplines.photo_frame')</span></span>
                    <figcaption class="disc-photo__cap"><span class="loc">@t('disciplines.photo_cap')</span><span>@t('disciplines.photo_credit')</span></figcaption>
                </figure>
                <figure class="disc-photo disc-photo--p2">
                    <span class="disc-photo__frame"><span>@t('disciplines.photo_frame')</span></span>
                    <figcaption class="disc-photo__cap"><span class="loc">@t('disciplines.photo_cap')</span><span>@t('disciplines.photo_credit')</span></figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- ============ 02 · where and how + safety frame ============ --}}
    {{-- The safety frame is content, reached in reading order right after (or,
         for free solo / urbex, before) "where". No red, no drama. --}}
    <section class="section" aria-labelledby="disc-practice-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index">@t('disciplines.sec_practice_kick') /</span> 02</span>
            <h2 id="disc-practice-h" class="r">@t('disciplines.practice_h2')</h2>
        </div>
        <div class="disc-practice@if($discipline['safetyLead']) disc-practice--safety @endif">
            @if($discipline['safetyLead'])
            <aside class="disc-frame" aria-label="@t('disciplines.frame_aria')">
                <span class="disc-frame__k">@t('disciplines.frame_kick')</span>
                <p class="disc-frame__lead">{{ $discipline['safety']['lead'] }}</p>
                <ul class="disc-nots">
                    <li>{{ $discipline['safety']['nots'][0] }}</li>
                    <li>{{ $discipline['safety']['nots'][1] }}</li>
                    <li>{{ $discipline['safety']['nots'][2] }}</li>
                </ul>
                <p class="disc-frame__close">{{ $discipline['safety']['close'] }}</p>
            </aside>
            <div class="disc-where">
                <p>{{ $discipline['where'] }}</p>
                <p class="disc-where__note">@t('disciplines.where_spots_note')</p>
                <a class="disc-where__cta" href="{{ $locationsUrl }}">@t('disciplines.where_locations_cta') <span aria-hidden="true">&#8594;</span></a>
            </div>
            @else
            <div class="disc-where">
                <p>{{ $discipline['where'] }}</p>
                <p class="disc-where__note">@t('disciplines.where_spots_note')</p>
                <a class="disc-where__cta" href="{{ $locationsUrl }}">@t('disciplines.where_locations_cta') <span aria-hidden="true">&#8594;</span></a>
            </div>
            <aside class="disc-frame" aria-label="@t('disciplines.frame_aria')">
                <span class="disc-frame__k">@t('disciplines.frame_kick')</span>
                <p class="disc-frame__lead">{{ $discipline['safety']['lead'] }}</p>
                <ul class="disc-nots">
                    <li>{{ $discipline['safety']['nots'][0] }}</li>
                    <li>{{ $discipline['safety']['nots'][1] }}</li>
                    <li>{{ $discipline['safety']['nots'][2] }}</li>
                </ul>
                <p class="disc-frame__close">{{ $discipline['safety']['close'] }}</p>
            </aside>
            @endif
        </div>
    </section>

    {{-- ============ 03 · what it brings to your productions ============ --}}
    <section class="section" aria-labelledby="disc-bridge-h">
        <div class="disc-bridge">
            <div class="disc-bridge__txt">
                <span class="kicker r"><span class="kicker__index">@t('disciplines.sec_bridge_kick') /</span> 03</span>
                <h2 id="disc-bridge-h" class="r">@t('disciplines.bridge_h2')</h2>
                <p class="r">@t('disciplines.bridge_intro')</p>
                <ul class="disc-bridge__list r">
                    <li><a href="{{ $servicesUrl }}">@t('disciplines.bridge_a')</a></li>
                    <li><a href="{{ $servicesUrl }}">@t('disciplines.bridge_b')</a></li>
                    <li><a href="{{ $servicesUrl }}">@t('disciplines.bridge_c')</a></li>
                </ul>
            </div>
            <a class="btn btn--primary r" href="{{ $contactUrl }}">@t('disciplines.bridge_cta') <span class="btn__arrow">&#8594;</span></a>
        </div>
    </section>

    {{-- ============ 04 · field log (empty state drawn) ============ --}}
    <section class="section" aria-labelledby="disc-log-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index">@t('disciplines.sec_log_kick') /</span> 04</span>
            <h2 id="disc-log-h" class="r">@t('disciplines.log_h2')</h2>
            <p class="r">@t('disciplines.log_intro')</p>
        </div>
        <div class="disc-log-state">
            <span class="disc-log-state__label">@t('disciplines.log_state_label')</span>
            <div class="disc-log-empty"><i aria-hidden="true"></i>@t('disciplines.log_empty')</div>
        </div>
    </section>

    {{-- ============ 05 · the five other terrains ============ --}}
    <section class="section" aria-labelledby="disc-others-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index">@t('disciplines.sec_others_kick') /</span> 05</span>
            <h2 id="disc-others-h" class="r">@t('disciplines.others_h2')</h2>
        </div>
        <nav class="disc-others" aria-label="@t('disciplines.others_aria')">
            @foreach($others as $other)
            <a class="disc-other" href="{{ $other['href'] }}"><span class="no">{{ $other['no'] }}</span>{{ $other['name'] }}</a>
            @endforeach
        </nav>
        <div class="disc-others__more">
            <a href="{{ $locationsUrl }}">@t('disciplines.others_more_locations') <span aria-hidden="true">&#8594;</span></a>
            <a href="{{ $gearUrl }}">@t('disciplines.others_more_gear') <span aria-hidden="true">&#8594;</span></a>
        </div>
    </section>

</div>
@endsection
