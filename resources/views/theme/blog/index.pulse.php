@extends('theme.layouts.main')

@section('content')
    <div class="wrap">
        <div class="index-head">
            <span class="kicker r"><span class="kicker__index">/</span> @t('blog.kicker')</span>
            <h1 class="r r--d1">@t('seo.h1_blog')</h1>
            <p class="r r--d2">@t('blog.lead')</p>
            <div class="filters r r--d3" data-filters="#posts" role="group" aria-label="@t('blog.filter_group_label')">
                <span class="filters__label">@t('blog.filter_label')</span>
                <button class="filter-pill filter-pill--active" type="button" data-filter="all">@t('blog.filter_all')</button>
                <button class="filter-pill" type="button" data-filter="development">@t('blog.filter_world_development')</button>
                <button class="filter-pill" type="button" data-filter="photography">@t('blog.filter_world_photography')</button>
                <button class="filter-pill" type="button" data-filter="explore">@t('blog.filter_world_explore')</button>
                <button class="filter-pill" type="button" data-filter="general">@t('blog.filter_world_general')</button>
                <span class="filters__count" data-filter-count aria-live="polite"></span>
            </div>
        </div>
    </div>

    <section class="section u-pt-0" aria-label="@t('blog.posts_label')">

            @if(empty($articles))
                <p class="muted r">@t('blog.empty')</p>
            @else
                <div class="ac-grid" id="posts">
                    @foreach($articles ?? [] as $index => $article)
                        <a class="ac-e r{{ $index === 0 ? ' ac-e--lead' : '' }}" href="{{ $articleBases[$article->world] ?? $articleBases['general'] }}/{{ $article->slug }}" data-tags="{{ $article->world }}">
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
                                <span class="ac-k">@if($article->world === 'development')@t('blog.world_development')@elseif($article->world === 'photography')@t('blog.world_photography')@elseif($article->world === 'explore')@t('blog.world_explore')@else@t('blog.world_general')@endif</span>
                            </span>
                            <span class="ac-e__b">
                                <h2 class="ac-t">{{ $article->title }}</h2>
                                @if(!empty($article->excerpt))<span class="ac-e__excerpt">{{ $article->excerpt }}</span>@endif
                                <span class="ac-m"><span><time datetime="{{ $article->date }}">{{ $article->dateLabel ?? $article->date }}</time></span><span>@t('blog.read_minutes', ['minutes' => $article->readMinutes])</span>@if(!empty($article->category))<span>{{ $article->category }}</span>@endif</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
            {{-- No archive link while the archive is empty; the route stays live and noindex. --}}

    </section>

    @include('theme.partials.newsletter', ['nlTitleKey' => 'blog.subscribe_title', 'nlSubKey' => 'blog.subscribe_sub'])
@endsection
