@extends('theme.layouts.main')

@section('content')
    <section class="section" aria-label="{{ $confirmTitle ?? '' }}">
        <div class="wrap">
            <div class="confirm">
                <div class="confirm__inner r">
                    @if($confirmOk ?? false)
                        <div class="confirm__check" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12.5 9.5 18 20 6.5"/></svg>
                        </div>
                    @endif
                    <h1 class="confirm__title">{{ $confirmTitle ?? '' }}</h1>
                    @if(($confirmMessage ?? '') !== '')
                        <p class="confirm__msg">{{ $confirmMessage }}</p>
                    @endif
                    @if(!($nlShowForm ?? false))
                        <a class="btn btn--primary" href="{{ $backHref ?? '/blog' }}">@t('newsletter.back_to_blog') <span class="btn__arrow">&#8594;</span></a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if($nlShowForm ?? false)
        @include('theme.partials.newsletter')
    @endif
@endsection
