@extends('theme.layouts.main')

@section('content')
<section class="hero">
    <div class="wrap">
        <span class="kicker r"><span class="kicker__index">/</span> @t('sitemap.kicker')</span>
        <h1 class="hero__h1 r r--d1">@t('seo.h1_sitemap')</h1>
        <p class="hero__lead r r--d2">@tRaw('sitemap.intro')</p>
    </div>
</section>

<section class="section u-pt-0" aria-label="@t('sitemap.all_pages_label')">

        <div class="sitemap">
            <div class="sitemap__group r">
                <h2><i class="dot dot--dev"></i>@t('sitemap.group_development')</h2>
                <ul>
                    <li><a href="@route('development')">@t('sitemap.dev_overview')</a></li>
                    <li><a href="@route('development/case-studies')">@t('sitemap.dev_projects')<small>@t('sitemap.dev_projects_note')</small></a></li>
                    <li><a href="@route('development/case-studies')/site-gebel">@t('sitemap.dev_case_study_gebel')</a></li>
                    <li><a href="@route('development/services')">@t('sitemap.dev_services')</a></li>
                    @foreach($serviceAreaPages['development'] ?? [] as $areaPage)
                    <li><a href="{{ $areaPage['href'] }}">{{ $areaPage['name'] }}</a></li>
                    @endforeach
                    {{-- development/stack is canonical (tech-stack and uses 301 to it): the human sitemap lists
                         terminal URLs, never redirects. --}}
                    <li><a href="@route('development/stack')">@t('sitemap.dev_tech_stack')</a></li>
                    <li><a href="@route('development/open-source')">@t('sitemap.dev_open_source')</a></li>
                    {{-- Every indexable page in the XML sitemap belongs here too, or the human sitemap
                         understates the structure it exists to declare. --}}
                    <li><a href="@route('development/belgium')">@t('seo.h1_dev_belgium')</a></li>
                    <li><a href="@route('development/articles')">@t('navigation.articles')</a></li>
                    <li><a href="@route('development/migration')">@t('navigation.migration')</a></li>
                    <li><a href="@route('development/support')">@t('navigation.support')</a></li>
                    @foreach($comparisonPages ?? [] as $comparisonPage)
                    <li><a href="{{ $comparisonPage['href'] }}">{{ $comparisonPage['name'] }}</a></li>
                    @endforeach
                    <li><a href="@route('quote')">@t('sitemap.dev_quote_calculator')</a></li>
                </ul>
            </div>
            <div class="sitemap__group r r--d1">
                <h2><i class="dot dot--photo"></i>@t('sitemap.group_photography')</h2>
                <ul>
                    <li><a href="@route('photography')">@t('sitemap.photo_overview')</a></li>
                    <li><a href="@route('photography/galleries')">@t('sitemap.photo_galleries')<small>@t('sitemap.photo_galleries_note')</small></a></li>
                    <li><a href="@route('photography/behind-the-scenes')">@t('sitemap.photo_behind_the_scenes')</a></li>
                    <li><a href="@route('photography/services')">@t('sitemap.photo_services')</a></li>
                    @foreach($serviceAreaPages['photography'] ?? [] as $areaPage)
                    <li><a href="{{ $areaPage['href'] }}">{{ $areaPage['name'] }}</a></li>
                    @endforeach
                    <li><a href="@route('photography/quote')">@t('sitemap.photo_quote_calculator')</a></li>
                </ul>
            </div>
            <div class="sitemap__group r r--d2">
                <h2><i class="dot dot--explore"></i>@t('sitemap.group_explore')</h2>
                <ul>
                    <li><a href="@route('explore')">@t('sitemap.explore_overview')</a></li>
                    <li><a href="@route('explore/locations')">@t('sitemap.explore_locations')</a></li>
                    <li><a href="@route('explore/gear')">@t('sitemap.explore_gear')</a></li>
                    <li><a href="@route('explore/services')">@t('sitemap.explore_services')</a></li>
                    <li><a href="@route('explore/articles')">@t('sitemap.explore_articles')</a></li>
                </ul>
            </div>
            <div class="sitemap__group r r--d3">
                <h2><i class="dot dot--muted"></i>@t('sitemap.group_around_the_site')</h2>
                <ul>
                    <li><a href="@route('home')">@t('sitemap.around_home')</a></li>
                    <li><a href="@route('about')">@t('sitemap.around_about_now')</a></li>
                    <li><a href="@route('testimonials')">@t('navigation.testimonials')</a></li>
                    <li><a href="@route('service-areas')">@t('navigation.service_areas')</a></li>
                    <li><a href="@route('blog')">@t('sitemap.around_blog')</a></li>
                    {{-- Archive link hidden while the archive is empty (same rule as /blog). --}}
                    <li><a href="@route('contact')">@t('sitemap.around_contact')</a></li>
                    <li><a href="@route('colophon')">@t('sitemap.around_colophon')</a></li>
                    <li><a href="@route('clients')">@t('navigation.clients')</a></li>
                    <li><a href="@route('press')">@t('navigation.press')</a></li>
                    <li><a href="@route('frequently-asked-questions')">@t('navigation.faq')</a></li>
                    <li><a href="@route('legal')">@t('sitemap.around_legal')</a></li>
                    <li><a href="@route('terms-of-sale')">@t('navigation.terms_of_sale')</a></li>
                    <li><a href="@route('privacy')">@t('navigation.privacy')</a></li>
                    <li><a href="@route('accessibility')">@t('navigation.accessibility')</a></li>
                </ul>
            </div>
        </div>

</section>
@endsection
