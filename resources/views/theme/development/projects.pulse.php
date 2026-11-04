@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r r--eager"><span class="kicker__index kicker__index--auto"></span> @t('navigation.development')</span>
            <h1 class="hero__h1 r r--eager r--d1">@t('seo.h1_dev_projects')</h1>
            <p class="hero__lead r r--eager r--d2">@t('development.projects_lead')</p>
            @if(!empty($projects))
                {{-- Mono tally line. Decorative duplicate of the live [data-filter-count]
                     readout below, hence aria-hidden. --}}
                <p class="index-tally r r--d2" aria-hidden="true">{{ $idxTotal }} @t('development.projidx_tally_sel') // <b>{{ $idxFeatured }}</b> @t('development.projidx_tally_featured') // <b>{{ $idxArchive }}</b> @t('development.projidx_tally_index')</p>
            @endif
            <div class="filters r r--d3" data-filters="#grid" role="group" aria-label="@t('development.projects_filter_aria')">
                <span class="filters__label">@t('development.projects_filter_label')</span>
                {{-- Pills mirror the families actually present in the corpus: a pill that matches nothing is removed. --}}
                <button class="filter-pill filter-pill--active" type="button" data-filter="all">@t('development.projects_filter_all')</button>
                <button class="filter-pill" type="button" data-filter="events">@t('development.projects_filter_events')</button>
                <button class="filter-pill" type="button" data-filter="enterprise">@t('development.projects_filter_enterprise')</button>
                <button class="filter-pill" type="button" data-filter="wordpress">@t('development.projects_filter_wordpress')</button>
                <button class="filter-pill" type="button" data-filter="government">@t('development.projects_filter_government')</button>
                <button class="filter-pill" type="button" data-filter="laravel">@t('development.projects_filter_laravel')</button>
                <button class="filter-pill" type="button" data-filter="opensource">@t('development.projects_filter_opensource')</button>
                <span class="filters__count" data-filter-count aria-live="polite"></span>
            </div>
        </div>
    </section>

    @if(empty($projects))
        <section class="section u-pt-0">
            <div class="wrap"><p class="r u-text-muted">@t('development.projects_empty')</p></div>
        </section>
    @else
        {{-- #grid wraps both registers so one screens.js filter group drives every [data-tags] card and row;
             each [data-filter-group] collapses when a filter empties it and mirrors its own count. --}}
        <div id="grid">
            @if(!empty($featured))
                {{-- ============ Register 1 · featured ============ --}}
                <section class="sec sec--reg-feat" aria-label="@t('development.featured_projects_heading')" data-filter-group>
                    <div class="wrap">
                        <h2 class="reg-label r">@t('development.projidx_reg_featured') // <b data-filter-group-count>{{ $idxFeatured }}</b></h2>
                        <div class="feat-grid">
                            @foreach($featured as $i => $card)
                                <a class="feat{{ !empty($card['lead']) ? ' feat--lead' : '' }} r{{ $i % 2 ? ' r--d1' : '' }}" href="@route('development/case-studies')/{{ $card['slug'] }}" data-tags="{{ $card['tags'] }}">
                                    <span class="feat__bar">
                                        <span class="feat__no">{{ $card['no'] }} /</span>
                                        <span>@t($card['sectorKey'])</span>
                                        @if($card['online'])
                                            <span class="feat__status"><i aria-hidden="true"></i>@t('development.projidx_status_live')</span>
                                        @endif
                                    </span>
                                    @if(!empty($card['lead']))
                                        {{-- Lead card: identity + metric left, bar sparkline right. The
                                             bars illustrate the documented ramp to the 4,500 election-day
                                             peak (stated in the project excerpt); no invented data points. --}}
                                        <div class="feat__body">
                                            <div>
                                                <div class="feat__id">
                                                    @if(!empty($card['logo']))
                                                        <span class="feat__logo"><img src="{{ $card['logo'] }}" alt="" loading="lazy" width="108" height="62"></span>
                                                    @endif
                                                    <div>
                                                        <h3 class="feat__client">{{ $card['name'] }}</h3>
                                                        @if(!empty($card['excerpt']))
                                                            <p class="feat__role">{{ $card['excerpt'] }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                @if(!empty($card['metricValueKey']))
                                                    <div class="feat__metric">
                                                        <span class="feat__val">@t($card['metricValueKey'])</span>
                                                        <span class="feat__cap">@t($card['metricCaptionKey'])</span>
                                                    </div>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fspark" role="img" aria-label="@t('development.projidx_gebel_spark_aria')">
                                                    <span class="s-18"></span><span class="s-30"></span><span class="s-42"></span><span class="s-56"></span><span class="s-72"></span><span class="s-100"></span>
                                                </div>
                                                <span class="fspark-cap">@t('development.projidx_gebel_spark_cap')</span>
                                            </div>
                                        </div>
                                    @else
                                        {{-- Secondary cards: identity, plus the headline number when the
                                             project has a verified statistic, never an estimate;
                                             the foot pins to the card base either way. --}}
                                        <div class="feat__id">
                                            @if(!empty($card['logo']))
                                                <span class="feat__logo"><img src="{{ $card['logo'] }}" alt="" loading="lazy" width="96" height="54"></span>
                                            @endif
                                            <div>
                                                <h3 class="feat__client">{{ $card['name'] }}</h3>
                                                @if(!empty($card['excerpt']))
                                                    <p class="feat__role">{{ $card['excerpt'] }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        @if(!empty($card['metricValueKey']))
                                            <div class="feat__metric">
                                                <span class="feat__val">@t($card['metricValueKey'])</span>
                                                <span class="feat__cap">@t($card['metricCaptionKey'])</span>
                                            </div>
                                        @endif
                                    @endif
                                    <div class="feat__foot">
                                        @if(!empty($card['technologies']))
                                            <span class="feat__stack">@foreach($card['technologies'] as $tech)<span class="chip">{{ $tech }}</span>@endforeach</span>
                                        @endif
                                        <span class="feat__go">@t('development.projidx_case_study') <span class="arr" aria-hidden="true">→</span></span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            {{-- ============ Register 2 · archive index ============ --}}
            <section class="sec sec--reg-arch" aria-label="@t('development.projects_heading')" data-filter-group>
                <div class="wrap">
                    <h2 class="reg-label r">@t('development.projidx_reg_index') // <b data-filter-group-count>{{ $idxArchive }}</b></h2>
                    <div class="arch">
                        @foreach($families as $family)
                            <div data-filter-group>
                                <h3 class="arch__fam">@t($family['labelKey']) // <b data-filter-group-count>{{ $family['count'] }}</b></h3>
                                <div class="arch__list">
                                    @foreach($family['rows'] as $row)
                                        <a class="arch-row" href="@route('development/case-studies')/{{ $row['slug'] }}" data-tags="{{ $row['tags'] }}">
                                            <span class="arch-row__no">{{ $row['no'] }}</span>
                                            <span class="arch-row__name">{{ $row['name'] }}</span>
                                            <span class="arch-row__client">{{ $row['client'] }}</span>
                                            <span class="arch-row__chipcell">@if(!empty($row['chip']))<span class="chip">{{ $row['chip'] }}</span>@endif</span>
                                            <span class="arch-row__st {{ $row['online'] ? 'arch-row__st--live' : 'arch-row__st--off' }}"><i aria-hidden="true"></i><span class="arch-row__st-txt">{{ $row['online'] ? t('development.projidx_status_live') : t('development.projidx_status_sunset') }}</span></span>
                                            <span class="arch-row__arr" aria-hidden="true">→</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>

        {{-- Shown by screens.js when a filter matches nothing anywhere; the
             button resets to the "all" pill. Hidden by default, JS-off safe.
             Bare .wrap (no .section) so the hidden state adds no dead band. --}}
        <div class="wrap">
            <div class="filters-empty" data-filter-empty hidden>
                <p class="muted">@t('development.projects_filter_empty')</p>
                <button class="btn btn--secondary btn--mono" type="button" data-filter-reset>@t('development.projects_filter_reset')</button>
            </div>
        </div>
    @endif
@endsection
