@extends('theme.layouts.main')

@section('content')
<div class="pd-wrap">
    <nav class="breadcrumbs" aria-label="@t('blog.breadcrumbs_label')">
        <ol><li><a href="@route('home')">@t('navigation.home')</a></li>@foreach(($crumbs ?? [['href' => '/blog', 'label' => 'Blog']]) as $crumb)<li><a href="{{ $crumb['href'] }}">{{ $crumb['label'] }}</a></li>@endforeach<li aria-current="page">{{ $article->title ?? '' }}</li></ol>
    </nav>

    <article>
        <div class="pc__cover">
            <picture class="cover-img">
                @if(!empty($article->thumbImage))
                    <img src="{{ $article->thumbImage }}" alt="{{ $article->thumbAlt ?? '' }}" width="1600" height="1000" fetchpriority="high" decoding="async">
                @else
                    <source type="image/avif" srcset="/assets/images/placeholders/cover-cover.avif">
                    <source type="image/webp" srcset="/assets/images/placeholders/cover-cover.webp">
                    <img src="/assets/images/placeholders/cover-cover.jpg" alt="" width="1600" height="1000" fetchpriority="high" decoding="async">
                @endif
            </picture>
            <span class="pk">@if($article->category){{ $article->category }}@if($article->readMinutes) · @endif@endif@if($article->readMinutes)@t('blog.read_minutes', ['minutes' => $article->readMinutes])@endif</span>
            <h1 class="pt">{{ $article->title }}</h1>
            <div class="pmeta"><span><time datetime="{{ $article->date }}">{{ $article->dateLabel ?? $article->date }}</time></span></div>
        </div>

        @if($article->projectSlug || $article->clientName || $article->seriesName)
        <div class="links-to">
            @if($article->projectSlug)<span class="link-chip"><b></b><i>@t('blog.link_project')</i> {{ $article->projectTitle ?? $article->projectSlug }}</span>@endif
            @if($article->clientName)<span class="link-chip"><i>@t('blog.link_client')</i> {{ $article->clientName }}</span>@endif
            @if($article->seriesName)<span class="link-chip"><i>@t('blog.link_series')</i> {{ $article->seriesName }}</span>@endif
        </div>
        @endif

        @if(!empty($article->tldr) || !empty($article->excerpt))
        <aside class="tldr" aria-labelledby="tldr-h">
            <p class="tldr__label" id="tldr-h">@t('blog.tldr_label')</p>
            <p class="tldr__text">{{ $article->tldr ?? $article->excerpt }}</p>
        </aside>
        @endif

        {{-- blog.js reads its localized strings from these attributes, so resources/lang stays the single source
             of truth; :minutes in the read-time template is filled in client-side. --}}
        <div class="pbody" data-toc-label="@t('blog.toc_heading')" data-anchor-label="@t('blog.anchor_copy')" data-copied-label="@t('blog.anchor_copied')" data-readtime-tmpl="@t('blog.read_time')">
            {!! $article->body ?? '' !!}
        </div>
    </article>

    {{-- Sign-off and prev/next: prev is the older post, next the newer one, both scoped like the listing (same
         world, or the neutral blog) and linked with the locale's own slugs. --}}
    <section class="post-end" aria-label="@t('blog.post_end_label')">
        <div class="signoff r">
            <picture class="signoff__mono" aria-hidden="true"><source type="image/avif" srcset="/assets/images/about/avatar.avif"><source type="image/webp" srcset="/assets/images/about/avatar.webp"><img src="/assets/images/about/avatar.jpg" alt="" width="320" height="320" loading="lazy" decoding="async"></picture>
            <div class="signoff__body">
                <p class="signoff__name"><a href="@route('about')">Lenny Obez</a></p>
                <p class="signoff__bio">@if(($section ?? '') === 'photography')@t('blog.signoff_bio_photography')@elseif(($section ?? '') === 'explore')@t('blog.signoff_bio_explore')@elseif(($section ?? '') === 'development')@t('blog.signoff_bio_development')@else@t('blog.signoff_bio_general')@endif</p>
                <div class="signoff__worlds">
                    <a href="@route('development')"><i class="dot dot--dev"></i>@t('navigation.development')</a>
                    <a href="@route('photography')"><i class="dot dot--photo"></i>@t('navigation.photography')</a>
                    <a href="@route('explore')"><i class="dot dot--explore"></i>@t('navigation.explore')</a>
                </div>
            </div>
            <button class="copylink" type="button" data-copylink data-copied-label="@t('blog.copy_link_copied')" aria-label="@t('blog.copy_link_aria')"><i aria-hidden="true"></i><span data-copylink-label>@t('blog.copy_link')</span></button>
        </div>

        @if(!empty($prevArticle) || !empty($nextArticle))
        <nav class="pn r" aria-label="@t('blog.pn_label')">
            @if(!empty($prevArticle))
            <a class="pn__slot pn__slot--prev" href="{{ $relatedBase ?? '/blog' }}/{{ $prevArticle->slug }}">
                <span class="pn__label"><span class="arr">←</span> @t('blog.pn_prev') //</span>
                <span class="pn__title">{{ $prevArticle->title }}</span>
                <span class="pn__meta">{{ $prevArticle->dateLabel ?? $prevArticle->date }}@if($prevArticle->readMinutes) · @t('blog.read_time', ['minutes' => $prevArticle->readMinutes])@endif</span>
            </a>
            @else
            <div class="pn__slot pn__slot--prev pn__slot--none" aria-hidden="true">
                <span class="pn__label">@t('blog.pn_prev') //</span>
                <span class="pn__title">@t('blog.pn_first_title')</span>
                <span class="pn__meta">@t('blog.pn_first_meta')</span>
            </div>
            @endif
            @if(!empty($nextArticle))
            <a class="pn__slot pn__slot--next" href="{{ $relatedBase ?? '/blog' }}/{{ $nextArticle->slug }}">
                <span class="pn__label">@t('blog.pn_next') // <span class="arr">→</span></span>
                <span class="pn__title">{{ $nextArticle->title }}</span>
                <span class="pn__meta">{{ $nextArticle->dateLabel ?? $nextArticle->date }}@if($nextArticle->readMinutes) · @t('blog.read_time', ['minutes' => $nextArticle->readMinutes])@endif</span>
            </a>
            @else
            <div class="pn__slot pn__slot--next pn__slot--none" aria-hidden="true">
                <span class="pn__label">@t('blog.pn_next') //</span>
                <span class="pn__title">@t('blog.pn_latest_title')</span>
                <span class="pn__meta">@t('blog.pn_latest_meta')</span>
            </div>
            @endif
        </nav>
        @endif
    </section>

    @if(!empty($related))
    <section class="pd-related" aria-labelledby="rel-h">
        <h2 id="rel-h">@t('blog.related_heading')</h2>
        <div class="pd-rel-grid">
            @foreach($related ?? [] as $item)
                <a class="pd-rel" href="{{ $relatedBase ?? '/blog' }}/{{ $item->slug }}">
                    <span class="pd-rel__img">
                        <picture class="cover-img">
                            @if(!empty($item->thumbImage))
                                <img src="{{ $item->thumbImage }}" alt="{{ $item->thumbAlt ?? '' }}" width="1600" height="1000" loading="lazy" decoding="async">
                            @else
                                <source type="image/avif" srcset="/assets/images/placeholders/cover-16x10.avif">
                                <source type="image/webp" srcset="/assets/images/placeholders/cover-16x10.webp">
                                <img src="/assets/images/placeholders/cover-16x10.jpg" alt="" width="1600" height="1000" loading="lazy" decoding="async">
                            @endif
                        </picture>
                    </span>
                    <div class="pd-rel__b">
                        @if($item->category)<span class="pk">{{ $item->category }}</span>@endif
                        <h3 class="pd-rel__t">{{ $item->title }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif
</div>

{{-- Conversion path: every article leads to its world's quote page, so a reader who arrives through an
     article has a next step. Neutral posts get the contact link alone. --}}
<section class="section" aria-labelledby="post-cta-h">
    <div class="sec-head r"><h2 id="post-cta-h">@t('photography.cta_heading')</h2></div>
    <div class="hero__actions r u-mt-6">
        @if(($section ?? '') === 'photography')
            <a class="btn btn--primary" href="@route('photography/quote')">@t('belgium.cta_quote')</a>
        @endif
        @if(($section ?? '') === 'development')
            <a class="btn btn--primary" href="@route('quote')">@t('belgium.cta_quote')</a>
        @endif
        <a class="btn btn--secondary" href="@route('contact')">@t('belgium.cta_contact')</a>
    </div>
</section>

@include('theme.partials.newsletter', ['nlTitleKey' => 'blog.subscribe_title', 'nlSubKey' => 'blog.subscribe_sub'])
@endsection
