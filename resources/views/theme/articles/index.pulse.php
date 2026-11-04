@extends('theme.layouts.main')

@section('content')
<div class="wrap">
    <div class="index-head">
        <span class="kicker r"><span class="kicker__index">/</span> @t($kickerKey ?? 'articles.kicker')</span>
        <h1 class="r r--d1">@t($headingKey ?? 'articles.heading')</h1>
        <p class="r r--d2">@tRaw($introKey ?? 'articles.intro')</p>
        <div class="filters r r--d3" data-filters="#posts" role="group" aria-label="@t('articles.filter_group_label')">
            <span class="filters__label">@t('articles.filter_label')</span>
            <button class="filter-pill filter-pill--active" type="button" data-filter="all">@t('articles.filter_all')</button>
            <button class="filter-pill" type="button" data-filter="route">@t('articles.filter_routes')</button>
            <button class="filter-pill" type="button" data-filter="scout">@t('articles.filter_scouting')</button>
            <button class="filter-pill" type="button" data-filter="essay">@t('articles.filter_essays')</button>
        </div>
    </div>
</div>

<section class="section u-pt-0" aria-label="@t('articles.section_label')">

        @if(empty($articles))
            <p class="muted">@t('articles.empty')</p>
        @else
            <div class="ac-grid" id="posts">
                @foreach($articles ?? [] as $index => $article)
                    {{-- First entry = full-width landscape lead card, like the blog index. --}}
                    <a class="ac-e r{{ $index === 0 ? ' ac-e--lead' : '' }}" href="{{ $detailBase ?? '/blog' }}/{{ $article->slug }}" data-tags="{{ $article->category }}">
                        <span class="ac-e__img">
                            <picture class="cover-img">
                                @if(!empty($article->thumbImage))
                                    <img src="{{ $article->thumbImage }}" alt="{{ $article->thumbAlt ?? '' }}" width="1600" height="900" loading="lazy" decoding="async">
                                @else
                                    <source type="image/avif" srcset="/assets/images/placeholders/cover-16x9.avif">
                                    <source type="image/webp" srcset="/assets/images/placeholders/cover-16x9.webp">
                                    <img src="/assets/images/placeholders/cover-16x9.jpg" alt="" width="1600" height="900" loading="lazy" decoding="async">
                                @endif
                            </picture>
                            <span class="ac-k">{{ $article->category }}</span>
                        </span>
                        <span class="ac-e__b">
                            <h2 class="ac-t">{{ $article->title }}</h2>
                            @if(!empty($article->excerpt))<span class="ac-e__excerpt">{{ $article->excerpt }}</span>@endif
                            <span class="ac-m"><span><time datetime="{{ $article->date }}">{{ $article->dateLabel ?? $article->date }}</time></span><span>@t('articles.read_minutes', ['minutes' => $article->readMinutes])</span></span>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif

</section>

@include('theme.partials.newsletter', ['nlTitleKey' => 'articles.subscribe_title', 'nlSubKey' => 'articles.subscribe_sub'])
@endsection
