@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('navigation.explore')</span>
            <h1 class="hero__h1 r r--d1">@t('seo.h1_explore_portfolio')</h1>
            <p class="hero__lead r r--d2">@t('seo.explore_portfolio')</p>
        </div>
    </section>

    <section class="section u-pt-0" aria-label="@t('navigation.portfolio')">
        @if(empty($projects))
            <p class="r u-text-muted">@t('development.projects_empty')</p>
        @else
            <div class="proj-grid">
                @foreach($projects as $index => $project)
                    <a class="project-card r{{ $index % 3 ? ' r--d' . ($index % 3) : '' }}" href="@route('explore/portfolio')/{{ $project->slug ?? '' }}">
                        @if(!empty($project->image))
                            <div class="project-card__thumb"><img src="{{ $project->image }}" alt="{{ $project->imageAlt ?? '' }}" loading="lazy" width="600" height="375"></div>
                        @else
                            <div class="project-card__thumb"></div>
                        @endif
                        <div class="project-card__head">
                            <div>
                                @if(!empty($project->client))<div class="project-card__client">{{ $project->client }}</div>@endif
                                <h2 class="project-card__title">{{ $project->name ?? '' }}</h2>
                            </div>
                            @if(!empty($project->year))<span class="badge badge--year">{{ $project->year }}</span>@endif
                        </div>
                        @if(!empty($project->role))<p class="project-card__role">{{ $project->role }}</p>@endif
                        @if(!empty($project->excerpt))<p class="project-card__desc">{{ $project->excerpt }}</p>@endif
                        @if(!empty($project->technologies))
                            <div class="project-card__stack">@foreach($project->technologies ?? [] as $tech)<span class="chip">{{ $tech }}</span>@endforeach</div>
                        @endif
                        <div class="project-card__foot"><span class="project-card__metric"></span><span>@t('development.project_view') <span aria-hidden="true">&#8594;</span></span></div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
