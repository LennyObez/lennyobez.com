@extends('theme.layouts.main')

{{-- Long-form legal page: the controller passes $lfHeading, $lfIntro and $lfBody pre-resolved, so one template
     serves several localized namespaces. The body is trusted HTML built from a validated source. --}}
@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index">/</span> @t($lfKicker)</span>
            <h1 class="hero__h1 r r--d1">{{ $lfHeading }}</h1>
            <p class="hero__lead r r--d2">{{ $lfIntro }}</p>
        </div>
    </section>

    <section class="section u-pt-0 section--prose" aria-labelledby="lf-h">
        <h2 id="lf-h" class="sr-only">{{ $lfHeading }}</h2>
        <div class="prose prose--legal r">
            {!! $lfBody !!}
        </div>
        @if(($lfDownloadUrl ?? null))
            <p class="u-mt-4"><a class="btn btn--secondary" href="{{ $lfDownloadUrl }}" download>{{ $lfDownloadLabel }} <span class="btn__arrow">&#8595;</span></a></p>
        @endif
    </section>
@endsection
