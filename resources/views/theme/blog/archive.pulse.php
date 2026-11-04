@extends('theme.layouts.main')

@section('content')
    <div class="wrap">
        <div class="index-head">
            <span class="kicker r"><span class="kicker__index">/</span> @t('blog.kicker')</span>
            <h1 class="r r--d1">@t('blog.archive_heading')</h1>
            <p class="r r--d2">@t('blog.archive_lead')</p>
        </div>
    </div>

    <section class="section u-pt-0" aria-label="@t('blog.archive_section_label')">

            @if(empty($years))
                <p class="archive__empty r">@t('blog.archive_empty')</p>
            @else
                <div class="archive">
                    @foreach($years ?? [] as $year)
                    <div class="archive__year r">
                        <div class="archive__y">{{ $year->label }}<span>@t('blog.archive_post_count', ['count' => $year->count ?? 0])</span></div>
                        <div class="archive__list">
                            @foreach($year->articles ?? [] as $article)
                            <a class="archive__row" href="{{ $article->url ?? '#' }}"><span class="archive__date"><time datetime="{{ $article->date }}">{{ $article->dateLabel ?? $article->date }}</time></span><span class="archive__link">{{ $article->title }}</span><span class="archive__tag">{{ $article->category }}</span></a>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif

    </section>
@endsection
