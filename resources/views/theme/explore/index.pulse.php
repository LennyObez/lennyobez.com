@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap hero__grid">
            <div>
                <span class="kicker r r--eager"><span class="kicker__index kicker__index--auto"></span> @t('navigation.explore')</span>
                <h1 class="hero__h1 r r--eager r--d1">@t('seo.h1_explore')</h1>
                <p class="hero__lead r r--eager r--d2">@t('explore.index_hero_lead')</p>
                <div class="hero__actions r r--d3">
                    <a class="btn btn--primary" href="@route('explore/locations')">@t('explore.index_hero_cta_primary') <span class="btn__arrow">&#8594;</span></a>
                    <a class="btn btn--secondary" href="#climbing">@t('explore.index_hero_cta_secondary')</a>
                </div>
            </div>
            <aside class="hero__media" aria-label="@t('explore.index_hero_aria')">
                <picture>
                    <source type="image/avif" srcset="/assets/images/explore/overview-500.avif 500w, /assets/images/explore/overview-1000.avif 1000w" sizes="(max-width: 920px) 100vw, 40vw">
                    <source type="image/webp" srcset="/assets/images/explore/overview-500.webp 500w, /assets/images/explore/overview-1000.webp 1000w" sizes="(max-width: 920px) 100vw, 40vw">
                    <img class="hero__media-img hero__media-img--zoom-out" src="/assets/images/explore/overview-1000.jpg" alt="@t('explore.overview_alt')" width="1000" height="1250" loading="eager" fetchpriority="high" decoding="async">
                </picture>
            </aside>
        </div>
    </section>

    <div class="elevation r" aria-hidden="true">
        <div class="wrap">
            <div class="elevation__head"><span class="elevation__title">@tRaw('explore.index_elevation_title')</span><span class="elevation__title">@t('explore.index_elevation_highpoint')</span></div>
            <svg viewBox="0 0 1200 220" preserveAspectRatio="none" data-draw role="img" aria-label="@t('explore.index_elevation_aria')">
                <path class="elevation__area" d="M0,220 L0,198.4 Q120,168.5 180,179.55 Q240,190.6 300,171.7 Q360,152.8 430,142.95 Q500,133.1 570,139 Q640,144.9 710,117.35 Q780,89.8 850,70.15 Q920,50.5 990,40.25 Q1060,30 1200,66.2 L1200,220 Z"></path>
                <path class="elevation__line" d="M0,198.4 Q120,168.5 180,179.55 Q240,190.6 300,171.7 Q360,152.8 430,142.95 Q500,133.1 570,139 Q640,144.9 710,117.35 Q780,89.8 850,70.15 Q920,50.5 990,40.25 Q1060,30 1200,66.2"></path>
                <circle class="elevation__pt" cx="180" cy="179.55" r="5"></circle>
                <circle class="elevation__pt" cx="570" cy="139" r="5"></circle>
                <circle class="elevation__pt" cx="990" cy="40.25" r="5"></circle>
                <text class="elevation__alt" x="180" y="169" text-anchor="middle">@t('explore.index_elevation_pt_fall')</text>
                <text class="elevation__alt" x="570" y="128" text-anchor="middle">@t('explore.index_elevation_pt_freesolo')</text>
                <text class="elevation__alt" x="990" y="30" text-anchor="middle">@tRaw('explore.index_elevation_pt_high')</text>
            </svg>
        </div>
    </div>

    <section class="section" id="pursuits" aria-labelledby="t-h">

            <div class="sec-head">
                <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('explore.index_disciplines_kicker')</span>
                <h2 id="t-h" class="r">@t('explore.index_disciplines_title')</h2>
            </div>
            <div class="genres">
                <a class="genre r" href="{{ $disciplineUrls['airsoft'] }}"><span class="genre__img"><picture><source type="image/avif" srcset="/assets/images/explore/genres/airsoft.avif"><source type="image/webp" srcset="/assets/images/explore/genres/airsoft.webp"><img src="/assets/images/explore/genres/airsoft.jpg" alt="@t('explore.index_genre_airsoft_img_alt')" width="640" height="800" loading="lazy" decoding="async"></picture></span><span class="genre__label"><span class="genre__name">@t('explore.index_genre_airsoft_name')</span><span class="genre__count">@t('explore.index_genre_airsoft_count')</span></span></a>
                <a class="genre r r--d1" href="{{ $disciplineUrls['free-solo'] }}"><span class="genre__img"><picture><source type="image/avif" srcset="/assets/images/explore/genres/freesolo.avif"><source type="image/webp" srcset="/assets/images/explore/genres/freesolo.webp"><img src="/assets/images/explore/genres/freesolo.jpg" alt="@t('explore.index_genre_freesolo_img_alt')" width="640" height="800" loading="lazy" decoding="async"></picture></span><span class="genre__label"><span class="genre__name">@t('explore.index_genre_freesolo_name')</span><span class="genre__count">@t('explore.index_genre_freesolo_count')</span></span></a>
                <a class="genre r r--d2" href="{{ $disciplineUrls['franchissement'] }}"><span class="genre__img"><picture><source type="image/avif" srcset="/assets/images/explore/genres/offroad.avif"><source type="image/webp" srcset="/assets/images/explore/genres/offroad.webp"><img src="/assets/images/explore/genres/offroad.jpg" alt="@t('explore.index_genre_offroad_img_alt')" width="640" height="800" loading="lazy" decoding="async"></picture></span><span class="genre__label"><span class="genre__name">@t('explore.index_genre_offroad_name')</span><span class="genre__count">@t('explore.index_genre_offroad_count')</span></span></a>
                <a class="genre r" href="{{ $disciplineUrls['parkour'] }}"><span class="genre__img"><picture><source type="image/avif" srcset="/assets/images/explore/genres/parkour.avif"><source type="image/webp" srcset="/assets/images/explore/genres/parkour.webp"><img src="/assets/images/explore/genres/parkour.jpg" alt="@t('explore.index_genre_parkour_img_alt')" width="640" height="800" loading="lazy" decoding="async"></picture></span><span class="genre__label"><span class="genre__name">@t('explore.index_genre_parkour_name')</span><span class="genre__count">@t('explore.index_genre_parkour_count')</span></span></a>
                <a class="genre r r--d1" href="{{ $disciplineUrls['urbex'] }}"><span class="genre__img"><picture><source type="image/avif" srcset="/assets/images/explore/genres/urbex.avif"><source type="image/webp" srcset="/assets/images/explore/genres/urbex.webp"><img src="/assets/images/explore/genres/urbex.jpg" alt="@t('explore.index_genre_urbex_img_alt')" width="640" height="800" loading="lazy" decoding="async"></picture></span><span class="genre__label"><span class="genre__name">@t('explore.index_genre_urbex_name')</span><span class="genre__count">@t('explore.index_genre_urbex_count')</span></span></a>
                <a class="genre r r--d2" href="@route('explore/locations')"><span class="genre__img"></span><span class="genre__label"><span class="genre__name">@t('explore.index_genre_mtb_name')</span><span class="genre__count">@tRaw('explore.index_genre_mtb_count')</span></span></a>
            </div>

    </section>

    {{-- Field log, no invented telemetry: the high point is the verified figure already on this page, the spot
         and note counters are live database counts, and the discipline count matches the cards above. --}}
    <section class="fieldlog r" id="fieldlog" aria-label="@t('explore.flog_aria')">
        <div class="wrap">
            <div class="flog__head"><span>field.log // <b>@t('explore.flog_scope')</b></span><span class="flog__since">@t('explore.flog_since')</span></div>
            <div class="flog__grid">
                <div class="flog__cell" style="--x: 82%">
                    <span class="flog__k">@t('explore.flog_high_k')</span>
                    <span class="flog__v">216<small>m</small></span>
                    <span class="flog__base" aria-hidden="true"></span>
                    <span class="flog__sub">@t('explore.flog_high_sub')</span>
                </div>
                {{-- A running-totals band showing zeros reads as neglect: the
                     dynamic counters only appear once their tables have rows. --}}
                @if(($locationCount ?? 0) > 0)
                <div class="flog__cell" style="--x: 38%">
                    <span class="flog__k">@t('explore.flog_spots_k')</span>
                    <span class="flog__v">{{ $locationCount }}</span>
                    <span class="flog__base" aria-hidden="true"></span>
                    <span class="flog__sub">@t('explore.flog_spots_sub')</span>
                </div>
                @endif
                <div class="flog__cell" style="--x: 64%">
                    <span class="flog__k">@t('explore.flog_disciplines_k')</span>
                    <span class="flog__v">6</span>
                    <span class="flog__base" aria-hidden="true"></span>
                    <span class="flog__sub">@t('explore.flog_disciplines_sub')</span>
                </div>
                {{-- Drone telemetry, taken from the recorded flight logs. --}}
                <div class="flog__cell" style="--x: 50%">
                    <span class="flog__k">@t('explore.flog_drone_k')</span>
                    <span class="flog__v">@t('explore.flog_drone_v')<small>h</small></span>
                    <span class="flog__base" aria-hidden="true"></span>
                    <span class="flog__sub">@t('explore.flog_drone_sub')</span>
                </div>
                @if(($fieldNoteCount ?? 0) > 0)
                <div class="flog__cell" style="--x: 26%">
                    <span class="flog__k">@t('explore.flog_notes_k')</span>
                    <span class="flog__v">{{ $fieldNoteCount }}</span>
                    <span class="flog__base" aria-hidden="true"></span>
                    <span class="flog__sub">@t('explore.flog_notes_sub')</span>
                </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Latest field notes, or the honest zero-posts state when nothing is
         published yet (server-side either/or, never both). --}}
    <section class="section" id="articles" aria-labelledby="fn-h">
        <div class="sec-head fnotes-head">
            <div><span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('explore.fnotes_kicker')</span><h2 id="fn-h" class="r">@t('explore.fnotes_title')</h2></div>
            <a class="fnotes-all r" href="@route('explore/articles')">@t('explore.fnotes_all') &#8594;</a>
        </div>
        @if(!empty($fieldNotes))
            <div class="fnotes r">
                @foreach($fieldNotes as $note)
                    <a class="fnote" href="{{ $fieldNotesBase ?? '/explore/articles' }}/{{ $note->slug }}">
                        @if(!empty($note->category))<span class="fnote__kicker">{{ $note->category }}</span>@endif
                        <h3 class="fnote__title">{{ $note->title }}</h3>
                        <span class="fnote__foot"><span>{{ $note->dateLabel ?? $note->date }}@if(!empty($note->readMinutes)) &middot; @t('articles.read_minutes', ['minutes' => $note->readMinutes])@endif</span><span class="arr">&#8594;</span></span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="fnotes-state r">
                <span class="fnotes-state__label">state // @t('explore.fnotes_state')</span>
                <div class="fnote fnote--empty">
                    <span class="fnote__pending"><i aria-hidden="true"></i>@t('explore.fnotes_pending')</span>
                    <p class="fnote__line">@t('explore.fnotes_pending_line')</p>
                    <span><a href="@route('blog')">@t('explore.fnotes_browse') &#8594;</a></span>
                </div>
            </div>
        @endif
    </section>

    {{-- Locations teaser: static contour motif reused from the page contour SVG. --}}
    <section class="section sec--loct" id="locations" aria-labelledby="loc-h">
        <div class="loct r">
            <div class="loct__motif" aria-hidden="true">
                <svg viewBox="150 150 300 300" aria-hidden="true">
                    <path d="M436.7 300.0C435.4 316.0 434.8 333.2 428.0 346.6C421.1 359.9 408.0 372.6 395.5 380.2C383.1 387.8 365.6 385.7 353.2 392.2C340.8 398.6 334.3 409.1 321.0 418.9C307.7 428.7 289.4 449.0 273.4 451.0C257.3 452.9 236.0 442.4 224.8 430.3C213.6 418.3 211.8 393.8 206.3 378.7C200.7 363.5 196.2 352.7 191.3 339.6C186.3 326.5 177.9 313.7 176.7 300.0C175.4 286.3 180.3 272.1 183.6 257.6C186.9 243.2 189.8 228.2 196.4 213.0C203.0 197.9 210.0 175.4 223.2 167.0C236.4 158.6 259.9 158.2 275.8 162.8C291.7 167.5 305.4 187.9 318.5 194.9C331.7 202.0 340.3 202.4 354.8 205.1C369.2 207.9 392.0 204.0 405.4 211.5C418.9 219.1 430.4 235.9 435.6 250.6C440.8 265.4 437.9 284.0 436.7 300.0Z" stroke-opacity="0.30" stroke-width="2"></path>
                    <path d="M411.1 300.0C410.2 313.0 409.9 327.2 404.0 337.9C398.2 348.5 386.1 357.6 376.0 363.7C365.8 369.9 352.8 368.5 343.1 374.7C333.4 380.9 328.7 392.5 317.8 400.9C306.9 409.3 290.9 424.7 277.9 425.1C265.0 425.6 249.0 414.0 240.2 403.6C231.4 393.2 230.3 374.5 225.3 362.6C220.4 350.8 214.9 343.0 210.5 332.6C206.1 322.1 200.0 311.2 199.1 300.0C198.2 288.8 202.4 277.5 204.8 265.4C207.2 253.3 208.2 239.8 213.6 227.5C218.9 215.1 225.9 197.0 237.1 191.1C248.4 185.2 268.0 187.9 281.0 192.1C293.9 196.3 303.9 211.7 314.7 216.4C325.6 221.0 334.0 218.3 346.2 220.0C358.4 221.7 377.2 219.7 387.7 226.4C398.3 233.1 405.8 247.8 409.7 260.1C413.6 272.3 412.0 287.0 411.1 300.0Z" stroke-opacity="0.42" stroke-width="1.2"></path>
                    <path d="M385.8 300.0C385.2 310.0 384.8 321.1 380.0 329.1C375.3 337.1 364.9 343.2 357.2 348.0C349.4 352.8 340.6 352.4 333.5 358.0C326.3 363.5 322.8 374.7 314.3 381.3C305.9 387.9 292.6 398.3 282.8 397.8C272.9 397.2 261.6 386.2 255.1 377.8C248.5 369.5 247.5 356.3 243.3 347.6C239.1 338.9 233.6 333.4 230.0 325.5C226.4 317.5 222.5 308.7 221.8 300.0C221.2 291.3 224.3 282.6 225.9 273.0C227.6 263.5 227.3 252.1 231.6 242.6C235.8 233.1 242.4 219.7 251.5 215.9C260.5 212.1 275.9 216.4 285.9 219.8C295.8 223.2 302.7 233.6 311.2 236.3C319.8 238.9 327.4 234.8 337.1 235.8C346.7 236.8 361.1 236.6 368.9 242.2C376.8 247.8 381.3 259.7 384.1 269.4C386.9 279.0 386.5 290.0 385.8 300.0Z" stroke-opacity="0.54" stroke-width="1.2"></path>
                    <path d="M360.7 300.0C360.3 307.0 359.7 314.9 356.1 320.4C352.6 325.9 344.7 329.5 339.4 333.0C334.0 336.5 328.8 337.0 324.0 341.5C319.2 346.0 316.6 355.2 310.5 359.8C304.5 364.5 294.7 370.4 287.8 369.4C280.9 368.3 273.8 359.4 269.2 353.4C264.6 347.3 263.6 339.1 260.4 333.2C257.2 327.4 252.5 323.8 249.9 318.2C247.3 312.7 245.2 306.2 244.7 300.0C244.3 293.8 246.2 287.7 247.1 280.8C248.1 273.8 247.4 265.1 250.5 258.5C253.6 251.8 259.3 243.2 266.0 241.0C272.6 238.9 283.4 243.2 290.4 245.6C297.4 247.9 301.8 253.9 307.9 255.1C314.0 256.3 320.3 252.3 327.2 252.9C334.1 253.5 344.0 254.4 349.3 258.7C354.5 262.9 357.0 271.7 358.9 278.5C360.9 285.4 361.2 293.0 360.7 300.0Z" stroke-opacity="0.62" stroke-width="2"></path>
                    <circle cx="303" cy="303" r="5" fill="currentColor" stroke="none"></circle>
                </svg>
            </div>
            <div class="loct__body">
                <span class="loct__meta">@if(($locationCount ?? 0) > 0)@t('explore.loct_meta', ['count' => $locationCount])@else@t('explore.loct_meta_zero')@endif</span>
                <h2 class="loct__title" id="loc-h">@t('explore.loct_title')</h2>
                <p class="loct__line">@t('explore.loct_line')</p>
                <div class="loct__row">
                    <a class="btn btn--primary" href="@route('explore/locations')">@t('explore.loct_cta') <span class="btn__arrow">&#8594;</span></a>
                    <span class="loct__coords"><i aria-hidden="true"></i>@t('explore.loct_coords')</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--alt" id="climbing" aria-labelledby="gp-h">
        <div class="wrap gp-band">
            <div class="gp-band__intro">
                <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('explore.index_gp_kicker')</span>
                <h2 id="gp-h" class="hero__h1 r r--d1 hero__h1--sm">@t('explore.index_gp_title')</h2>
                <p class="hero__lead r r--d2">@t('explore.index_gp_lead')</p>
            </div>
            <div class="cs-figure cs-figure--photo cs-figure--wide r r--d2"><picture><source type="image/avif" srcset="/assets/images/explore/urban-climbing.avif"><source type="image/webp" srcset="/assets/images/explore/urban-climbing.webp"><img src="/assets/images/explore/urban-climbing.jpg" alt="@t('explore.index_gp_figure_img_alt')" width="1600" height="900" loading="lazy" decoding="async"></picture></div>
        </div>
    </section>

    @include('theme.partials.faq')

    <section class="section" id="stack" aria-labelledby="explore-deeper-h">

            <div class="sec-head">
                <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('explore.index_deeper_kicker')</span>
                <h2 id="explore-deeper-h" class="r">@t('explore.index_deeper_title')</h2>
            </div>
            <div class="hub-path" data-section="explore">
                <div class="hub-path__line" aria-hidden="true"></div>
                <div class="hub-path__steps">
                    <div class="hub-path__step"><span class="hub-path__node">1</span><p>@t('explore.hub_step1')</p><a class="hub-path__skip" href="@route('contact')"><span class="hub-path__skip-label">@t('explore.hub_skip')</span><span class="hub__arrow">&rarr;</span></a></div>
                    <div class="hub-path__step"><span class="hub-path__node">2</span><p>@t('explore.hub_step2')</p>
                        <div class="hub-path__ramps">
                            <a class="hub-path__ramp" href="@route('explore/locations')"><span class="hub-path__thumb" aria-hidden="true"><svg class="hub-path__svg" viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" role="img" aria-hidden="true"><rect class="pv-chrome" x="0" y="0" width="160" height="17"/><rect class="pv-tab" x="5" y="3" width="72" height="14" rx="3"/><svg class="pv-favicon" x="10" y="6.5" width="7" height="7" viewBox="0 0 32 32"><rect class="pv-fav-tile" width="32" height="32" rx="7"/><circle class="pv-fav-ring" cx="19" cy="15.5" r="4.9"/><circle class="pv-fav-spin" cx="19" cy="15.5" r="4.9"/><path class="pv-fav-l" d="M7 9H10.5V18.5H15V22H7Z"/></svg><text class="pv-tabtitle" x="20" y="10.2" dominant-baseline="central">@t('navigation.locations')</text><line class="pv-ctrl" x1="130" y1="10" x2="135" y2="10"/><rect class="pv-ctrl" x="139" y="7.2" width="5.4" height="5.4" rx="1" fill="none"/><path class="pv-ctrl" d="M148 7.3 L153 12.3 M153 7.3 L148 12.3"/><line class="pv-sep" x1="0" y1="17" x2="160" y2="17"/><g class="pv-body"><rect class="pv-h" x="12" y="24" width="34" height="4.5" rx="2"/><rect class="pv-ghost" x="118" y="23" width="30" height="6.5" rx="3.25"/><rect class="pv-card" x="12" y="35" width="65" height="47" rx="3"/><rect class="pv-thumb" x="16" y="39" width="57" height="18" rx="2"/><circle class="pv-live" cx="67" cy="45.1" r="2.1"/><rect class="pv-strong" x="16" y="61" width="44" height="3.2" rx="1.6"/><rect class="pv-chip2" x="16" y="69" width="17" height="6" rx="3"/><rect class="pv-chip2" x="36" y="69" width="22" height="6" rx="3"/><rect class="pv-card" x="83" y="35" width="65" height="47" rx="3"/><rect class="pv-thumb" x="87" y="39" width="57" height="18" rx="2"/><circle class="pv-live" cx="138" cy="45.1" r="2.1"/><rect class="pv-strong" x="87" y="61" width="38" height="3.2" rx="1.6"/><rect class="pv-chip2" x="87" y="69" width="19" height="6" rx="3"/><rect class="pv-chip2" x="109" y="69" width="15" height="6" rx="3"/></g></svg></span><span class="hub-path__rbody"><span class="hub-path__rname">@t('navigation.locations')</span><small>@t('navigation.sub_locations')</small></span></a>
                            <a class="hub-path__ramp" href="@route('explore/gear')"><span class="hub-path__thumb" aria-hidden="true"><svg class="hub-path__svg" viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" role="img" aria-hidden="true"><rect class="pv-chrome" x="0" y="0" width="160" height="17"/><rect class="pv-tab" x="5" y="3" width="72" height="14" rx="3"/><svg class="pv-favicon" x="10" y="6.5" width="7" height="7" viewBox="0 0 32 32"><rect class="pv-fav-tile" width="32" height="32" rx="7"/><circle class="pv-fav-ring" cx="19" cy="15.5" r="4.9"/><circle class="pv-fav-spin" cx="19" cy="15.5" r="4.9"/><path class="pv-fav-l" d="M7 9H10.5V18.5H15V22H7Z"/></svg><text class="pv-tabtitle" x="20" y="10.2" dominant-baseline="central">@t('navigation.gear')</text><line class="pv-ctrl" x1="130" y1="10" x2="135" y2="10"/><rect class="pv-ctrl" x="139" y="7.2" width="5.4" height="5.4" rx="1" fill="none"/><path class="pv-ctrl" d="M148 7.3 L153 12.3 M153 7.3 L148 12.3"/><line class="pv-sep" x1="0" y1="17" x2="160" y2="17"/><g class="pv-body"><rect class="pv-ico" x="14" y="24" width="13" height="13" rx="2.5"/><rect class="pv-mut" x="33" y="26" width="30" height="3" rx="1.5"/><rect class="pv-val" x="33" y="32" width="54" height="3.4" rx="1.7"/><rect class="pv-ghost" x="120" y="27" width="26" height="6" rx="3"/><rect class="pv-ico" x="14" y="44" width="13" height="13" rx="2.5"/><rect class="pv-mut" x="33" y="46" width="30" height="3" rx="1.5"/><rect class="pv-val" x="33" y="52" width="54" height="3.4" rx="1.7"/><rect class="pv-ghost" x="120" y="47" width="26" height="6" rx="3"/><rect class="pv-ico" x="14" y="64" width="13" height="13" rx="2.5"/><rect class="pv-mut" x="33" y="66" width="30" height="3" rx="1.5"/><rect class="pv-val" x="33" y="72" width="54" height="3.4" rx="1.7"/><rect class="pv-ghost" x="120" y="67" width="26" height="6" rx="3"/></g></svg></span><span class="hub-path__rbody"><span class="hub-path__rname">@t('navigation.gear')</span><small>@t('navigation.sub_gear')</small></span></a>
                            <a class="hub-path__ramp" href="@route('explore/services')"><span class="hub-path__thumb" aria-hidden="true"><svg class="hub-path__svg" viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" role="img" aria-hidden="true"><rect class="pv-chrome" x="0" y="0" width="160" height="17"/><rect class="pv-tab" x="5" y="3" width="72" height="14" rx="3"/><svg class="pv-favicon" x="10" y="6.5" width="7" height="7" viewBox="0 0 32 32"><rect class="pv-fav-tile" width="32" height="32" rx="7"/><circle class="pv-fav-ring" cx="19" cy="15.5" r="4.9"/><circle class="pv-fav-spin" cx="19" cy="15.5" r="4.9"/><path class="pv-fav-l" d="M7 9H10.5V18.5H15V22H7Z"/></svg><text class="pv-tabtitle" x="20" y="10.2" dominant-baseline="central">@t('navigation.services')</text><line class="pv-ctrl" x1="130" y1="10" x2="135" y2="10"/><rect class="pv-ctrl" x="139" y="7.2" width="5.4" height="5.4" rx="1" fill="none"/><path class="pv-ctrl" d="M148 7.3 L153 12.3 M153 7.3 L148 12.3"/><line class="pv-sep" x1="0" y1="17" x2="160" y2="17"/><g class="pv-body"><rect class="pv-pill pv-pill--on" x="12" y="24" width="22" height="7" rx="3.5"/><rect class="pv-pill" x="38" y="24" width="28" height="7" rx="3.5"/><rect class="pv-pill" x="70" y="24" width="22" height="7" rx="3.5"/><rect class="pv-card pv-scard s1" x="12" y="37" width="66" height="20" rx="3"/><rect class="pv-acc" x="17" y="42" width="6" height="3.2" rx="1.6"/><rect class="pv-mut" x="17" y="49" width="42" height="2.6" rx="1.3"/><rect class="pv-card pv-scard s2" x="82" y="37" width="66" height="20" rx="3"/><rect class="pv-acc" x="87" y="42" width="6" height="3.2" rx="1.6"/><rect class="pv-mut" x="87" y="49" width="38" height="2.6" rx="1.3"/><rect class="pv-card pv-scard s3" x="12" y="61" width="66" height="20" rx="3"/><rect class="pv-acc" x="17" y="66" width="6" height="3.2" rx="1.6"/><rect class="pv-mut" x="17" y="73" width="46" height="2.6" rx="1.3"/><rect class="pv-card pv-scard s4" x="82" y="61" width="66" height="20" rx="3"/><rect class="pv-acc" x="87" y="66" width="6" height="3.2" rx="1.6"/><rect class="pv-mut" x="87" y="73" width="34" height="2.6" rx="1.3"/></g></svg></span><span class="hub-path__rbody"><span class="hub-path__rname">@t('navigation.services')</span><small>@t('navigation.sub_services')</small></span></a>
                            <a class="hub-path__ramp" href="@route('explore/articles')"><span class="hub-path__thumb" aria-hidden="true"><svg class="hub-path__svg" viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" role="img" aria-hidden="true"><rect class="pv-chrome" x="0" y="0" width="160" height="17"/><rect class="pv-tab" x="5" y="3" width="72" height="14" rx="3"/><svg class="pv-favicon" x="10" y="6.5" width="7" height="7" viewBox="0 0 32 32"><rect class="pv-fav-tile" width="32" height="32" rx="7"/><circle class="pv-fav-ring" cx="19" cy="15.5" r="4.9"/><circle class="pv-fav-spin" cx="19" cy="15.5" r="4.9"/><path class="pv-fav-l" d="M7 9H10.5V18.5H15V22H7Z"/></svg><text class="pv-tabtitle" x="20" y="10.2" dominant-baseline="central">@t('navigation.articles')</text><line class="pv-ctrl" x1="130" y1="10" x2="135" y2="10"/><rect class="pv-ctrl" x="139" y="7.2" width="5.4" height="5.4" rx="1" fill="none"/><path class="pv-ctrl" d="M148 7.3 L153 12.3 M153 7.3 L148 12.3"/><line class="pv-sep" x1="0" y1="17" x2="160" y2="17"/><g class="pv-body"><rect class="pv-ico" x="14" y="24" width="13" height="13" rx="2.5"/><rect class="pv-mut" x="33" y="26" width="30" height="3" rx="1.5"/><rect class="pv-val" x="33" y="32" width="54" height="3.4" rx="1.7"/><rect class="pv-ghost" x="120" y="27" width="26" height="6" rx="3"/><rect class="pv-ico" x="14" y="44" width="13" height="13" rx="2.5"/><rect class="pv-mut" x="33" y="46" width="30" height="3" rx="1.5"/><rect class="pv-val" x="33" y="52" width="54" height="3.4" rx="1.7"/><rect class="pv-ghost" x="120" y="47" width="26" height="6" rx="3"/><rect class="pv-ico" x="14" y="64" width="13" height="13" rx="2.5"/><rect class="pv-mut" x="33" y="66" width="30" height="3" rx="1.5"/><rect class="pv-val" x="33" y="72" width="54" height="3.4" rx="1.7"/><rect class="pv-ghost" x="120" y="67" width="26" height="6" rx="3"/></g></svg></span><span class="hub-path__rbody"><span class="hub-path__rname">@t('navigation.articles')</span><small>@t('navigation.sub_articles')</small></span></a>
                        </div>
                    </div>
                    <div class="hub-path__step hub-path__step--end">
                        <span class="hub-path__node hub-path__node--end">&rarr;</span>
                        <a class="hub-path__cta" href="@route('contact')"><span class="hub-path__cta-grid" aria-hidden="true"></span><span class="hub-path__cta-glow" aria-hidden="true"></span><b>@t('navigation.get_in_touch')</b><span>@t('explore.hub_cta_sub')</span><span class="hub__arrow">&rarr;</span></a>
                    </div>
                </div>
            </div>

    </section>
@endsection
