@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index">/</span> @t('navigation.faq')</span>
            <h1 class="hero__h1 r r--d1">@t('seo.h1_faq')</h1>
            <p class="hero__lead r r--d2">@t('faq.page_lead')</p>
        </div>
    </section>

    <div class="wrap">
        @include('theme.partials.faq', ['faq' => $faqDev, 'faqHeading' => $faqDevHeading, 'faqId' => 'faq-dev'])
        @include('theme.partials.faq', ['faq' => $faqPhoto, 'faqHeading' => $faqPhotoHeading, 'faqId' => 'faq-photo'])
        @include('theme.partials.faq', ['faq' => $faqExplore, 'faqHeading' => $faqExploreHeading, 'faqId' => 'faq-explore'])
    </div>
@endsection
