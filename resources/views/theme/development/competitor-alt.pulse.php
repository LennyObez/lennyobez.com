@extends('theme.layouts.main')

{{-- Comparison page: a factual record, not a duel; both columns weigh the same and every source is dated.
     .section centres itself on the grid, so its content sits directly inside it (a nested .wrap doubles the gutter). --}}
@section('content')
    <nav class="breadcrumbs wrap" aria-label="@t('development.breadcrumbs_label')">
        <ol>
            <li><a href="@route('home')">@t('navigation.home')</a></li>
            <li><a href="@route('development')">@t('navigation.development')</a></li>
            <li aria-current="page">{{ $comp['name'] }}</li>
        </ol>
    </nav>

    {{-- ============ hero ============ --}}
    <header class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index">@t('competitors.hero_kicker') /</span> {{ $comp['name'] }}</span>
            <h1 class="hero__h1 r r--d1">{{ $comp['h1'] }}</h1>
            <p class="hero__lead r r--d2">{{ $comp['lead'] }}</p>
            <div class="hero__actions r r--d3">
                <a class="btn btn--primary" href="{{ $quoteUrl }}">@t('competitors.cta_quote') <span class="btn__arrow">&#8594;</span></a>
                <a class="btn btn--secondary" href="{{ $casesUrl }}">@t('competitors.cta_cases')</a>
            </div>
            <p class="cmp-legal r r--d4 u-mt-4">@t('competitors.hero_legal')</p>
        </div>
    </header>

    {{-- ============ 01 · comparison ============ --}}
    <section class="section" id="comparaison" aria-labelledby="cmp-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index">@t('competitors.cmp_kicker') /</span> 01</span>
            <h2 id="cmp-h" class="r">@t('competitors.cmp_h2')</h2>
            <p class="r">@t('competitors.cmp_intro')</p>
        </div>

        <div class="cmp r">
            <div class="cmp__head" aria-hidden="true">
                <span class="lbl">@t('competitors.col_crit')</span>
                <span class="cmp__col">Lenny Obez <span class="who">@t('competitors.lenny_who')</span></span>
                <span class="cmp__col">{{ $comp['header']['comp_name'] }} <span class="who">{{ $comp['header']['comp_who'] }}</span></span>
            </div>

            @foreach($comp['rows'] as $row)
            <div class="cmp__row">
                <div class="cmp__crit">
                    <h3>{{ $row['crit'] }}</h3>
                    <span class="why">{{ $row['why'] }}</span>
                </div>

                <div class="cmp__cell">
                    <span class="cmp__who">@t('competitors.lenny_wholabel')</span>
                    <span class="v">{{ $row['lenny']['v'] }}</span>
                    @if($row['lenny']['sub'] !== null)
                    <span class="sub">{{ $row['lenny']['sub'] }}@if($row['lenny']['pill']) <span class="vtag">@t('competitors.verified')</span>@endif</span>
                    @endif
                    @if(!empty($row['lenny']['scope']))
                    <span class="sub cmp__scope">{{ $row['lenny']['scope'] }}</span>
                    @endif
                </div>

                <div class="cmp__cell{{ $row['comp']['nc'] ? ' cmp__cell--nc' : '' }}">
                    <span class="cmp__who">{{ $comp['header']['comp_wholabel'] }}</span>
                    <span class="v">{{ $row['comp']['v'] }}</span>
                    @if($row['comp']['sub'] !== null)
                    <span class="sub">{{ $row['comp']['sub'] }}@if($row['comp']['pill']) <span class="vtag">@t('competitors.verified')</span>@endif</span>
                    @endif
                    @if(!empty($row['comp']['scope']))
                    <span class="sub cmp__scope">{{ $row['comp']['scope'] }}</span>
                    @endif
                </div>
            </div>
            @endforeach

            <div class="cmp__src">
                <span class="k">@t('competitors.src_label')</span>
                @foreach($comp['sources'] as $src)
                    @if(!empty($src['url']))
                    <span><a href="{{ $src['url'] }}" target="_blank" rel="noopener nofollow">{{ $src['label'] }}</a> &#183; @t('competitors.src_dated')</span>
                    @else
                    <span>{{ $src['label'] }} &#183; @t('competitors.src_dated')</span>
                    @endif
                @endforeach
                <span>@t('competitors.src_archived')</span>
            </div>
        </div>

        <p class="cmp-note r">{{ $comp['note'] }}</p>
    </section>

    {{-- ============ 02 · what we have in common ============ --}}
    <section class="section section--alt" aria-labelledby="common-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index">@t('competitors.common_kicker') /</span> 02</span>
            <h2 id="common-h" class="r">@t('competitors.common_h2')</h2>
        </div>
        <div class="common r">
            <p>{{ $comp['common']['p1'] }}</p>
            <p>{{ $comp['common']['p2'] }}</p>
            <p>{{ $comp['common']['p3'] }}</p>
        </div>
    </section>

    {{-- ============ 03 · evidence ============ --}}
    <section class="section" id="preuves" aria-labelledby="proof-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index">@t('competitors.proof_kicker') /</span> 03</span>
            <h2 id="proof-h" class="r">@t('competitors.proof_h2')</h2>
            <p class="r">@t('competitors.proof_intro')</p>
        </div>
        <div class="cases r">
            @foreach($proofs as $p)
            <a class="case" href="{{ $p['href'] }}">
                <span class="case__no">{{ $p['no'] }}</span>
                <span class="case__name">{{ $p['name'] }}</span>
                <span class="case__client">{{ $p['client'] }}</span>
                <span class="case__metric">{{ $p['metric'] }}</span>
                <span class="case__arr" aria-hidden="true">&#8594;</span>
            </a>
            @endforeach
        </div>

        @if(!empty($clientQuote))
        <figure class="cmp-quote r">
            <span class="cmp-quote__k">@t('competitors.quote_k')</span>
            <blockquote>{{ $clientQuote['text'] }}</blockquote>
            <figcaption>{{ $clientQuote['author'] }}@if(!empty($clientQuote['role'])), {{ $clientQuote['role'] }}@endif</figcaption>
        </figure>
        @endif

        <div class="hero__actions r u-mt-4">
            <a class="btn btn--secondary" href="{{ $casesUrl }}">@t('competitors.cta_cases') <span class="btn__arrow">&#8594;</span></a>
        </div>
    </section>

    {{-- ============ 04 · FAQ (shared partial, native details) ============ --}}
    <div class="wrap">
        @include('theme.partials.faq')
    </div>

    {{-- ============ 05 · closing ============ --}}
    <section class="section section--alt" aria-labelledby="close-h">
        <div class="close-band">
            <div class="close-band__txt">
                <span class="kicker"><span class="kicker__index">@t('competitors.close_kicker') /</span> 05</span>
                <h2 id="close-h">@t('competitors.close_h2')</h2>
                <p>@t('competitors.close_body')</p>
            </div>
            <div class="close-band__ctas">
                <a class="btn btn--primary" href="{{ $quoteUrl }}">@t('competitors.cta_quote') <span class="btn__arrow">&#8594;</span></a>
                <a class="btn btn--secondary" href="{{ $contactUrl }}">@t('competitors.cta_contact')</a>
            </div>
        </div>
    </section>
@endsection
