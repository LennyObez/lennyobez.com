@extends('theme.layouts.main')

@section('content')
<div class="cd-wrap">
    <nav class="breadcrumbs" aria-label="@t('development.breadcrumbs_label')">
        <ol><li><a href="@route('home')">@t('navigation.home')</a></li><li><a href="{{ $clientsUrl ?? '#' }}">@t('navigation.clients')</a></li><li aria-current="page">{{ $client->name }}</li></ol>
    </nav>

    <article>
        <div class="ca__cover{{ empty($clientCover) && !empty($client->logoImage) ? ' ca__cover--logo' : '' }}">
            <picture class="cover-img">
                @if(!empty($clientCover))
                <source type="image/avif" srcset="{{ $clientCover['src'] }}.avif">
                <source type="image/webp" srcset="{{ $clientCover['src'] }}.webp">
                <img src="{{ $clientCover['src'] }}.jpg" alt="{{ $client->name }}" width="{{ $clientCover['width'] }}" height="{{ $clientCover['height'] }}" fetchpriority="high" decoding="async">
                @else
                <source type="image/avif" srcset="/assets/images/placeholders/cover-cover.avif">
                <source type="image/webp" srcset="/assets/images/placeholders/cover-cover.webp">
                <img src="/assets/images/placeholders/cover-cover.jpg" alt="{{ $client->name }}" width="1600" height="1000" fetchpriority="high" decoding="async">
                @endif
            </picture>
            @if(empty($clientCover) && !empty($client->logoImage))
            {{-- No photo delivery: the brand logo becomes the cover subject (white
                 plate, same convention as .client-band__logo). Decorative: the
                 client name is already the H1 below. --}}
            <img class="ca__cover-logo-fb" src="{{ $client->logoImage }}" alt="" aria-hidden="true" loading="eager" decoding="async">
            @endif
            <span class="ck">@t('navigation.clients')@if($client->sector) · {{ $client->sector }}@endif</span>
            <h1 class="ct">{{ $client->name }}</h1>
        </div>

        @if($client->intermediaryName)
        <div class="client-band">
            <span class="client-band__logo">@if($client->intermediaryLogo)<img class="client-band__logo-img" src="{{ $client->intermediaryLogo }}" alt="Logo {{ $client->intermediaryName }}" loading="lazy">@else<span class="client-band__logo-txt" aria-hidden="true">{{ strtoupper(substr($client->intermediaryName, 0, 3)) }}</span>@endif</span>
            <span class="client-band__body">
                <span class="client-band__role">@t('development.client_via')</span>
                <span class="client-band__name">@if($client->intermediaryUrl)<a class="client-band__link" href="{{ $client->intermediaryUrl }}" target="_blank" rel="noopener noreferrer">{{ $client->intermediaryName }}<span class="client-band__ext" aria-hidden="true">&#8599;</span></a>@else<a class="client-band__link" href="{{ $clientsUrl ?? '#' }}">{{ $client->intermediaryName }}</a>@endif</span>
                <span class="engagement">
                    @if($client->intermediaryRole)
                    <span class="tag-emp"><i></i> @if($client->intermediaryRole === 'freelance')@t('development.client_role_freelance')@elseif($client->intermediaryRole === 'manager')@t('development.client_role_manager')@else@t('development.client_role_employee')@endif</span>
                    @endif
                    @if($client->intermediaryNumber)<span>{{ $client->intermediaryNumber }}</span>@endif
                </span>
            </span>
            <a class="client-band__cta" href="{{ $clientsUrl ?? '#' }}">@t('development.all_clients') <span aria-hidden="true">&#8594;</span></a>
        </div>
        @endif

        <div class="ca__grid">
            <div class="ca__body">
                @if($client->summary)
                <p>{{ $client->summary }}</p>
                @endif
            </div>
            <aside class="ca__rail">
                <div class="facts facts--rail">
                    @if($client->sector)<div class="fact"><b>{{ $client->sector }}</b><span>@t('development.client_sector')</span></div>@endif
                    @if($client->enterpriseNumber)<div class="fact"><b>{{ $client->enterpriseNumber }}</b><span>@t('development.client_enterprise_number')</span></div>@endif
                    @if($client->engagementRole)<div class="fact"><b>{{ $client->engagementRole }}</b><span>@t('development.client_what')</span></div>@endif
                </div>
            </aside>
        </div>

        {{-- The client's own testimonial(s), quoted on their page (same catalog
             ids as the wall; city-voice styles come from local-seo.css). --}}
        @if(!empty($clientReviews))
        <section class="cd-projects" aria-labelledby="cd-review-h">
            <h2 class="cd-projects__title r" id="cd-review-h">@t('navigation.testimonials')</h2>
            <div class="city-voices r">
                @foreach($clientReviews as $review)
                <figure class="city-voice">
                    <blockquote class="city-voice__text">{{ $review['text'] }}</blockquote>
                    <figcaption class="city-voice__by">{{ $review['author'] }}<small>{{ $review['role'] }}</small></figcaption>
                </figure>
                @endforeach
            </div>
        </section>
        @endif

        @if(!empty($clientProjects))
        <section class="cd-projects" aria-labelledby="cd-projects-h">
            <h2 class="cd-projects__title r" id="cd-projects-h">@t('development.client_projects_title')</h2>
            <div class="proj-grid">
                @foreach($clientProjects as $index => $project)
                    <a class="project-card r{{ $index % 3 ? ' r--d' . ($index % 3) : '' }}" href="{{ $caseStudiesUrl ?? '#' }}/{{ $project->slug ?? '' }}">
                        @if(!empty($project->image))
                            <div class="project-card__thumb"><img src="{{ $project->image }}" alt="{{ $project->imageAlt ?? $project->name }}" loading="lazy" width="600" height="375"></div>
                        @else
                            <div class="project-card__thumb"></div>
                        @endif
                        <div class="project-card__head">
                            <div><h3 class="project-card__title">{{ $project->name ?? '' }}</h3></div>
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
        </section>
        @endif

        @if(!empty($clientDeliveries))
        <section class="cd-projects" aria-labelledby="cd-deliveries-h">
            <h2 class="cd-projects__title r" id="cd-deliveries-h">@t('navigation.deliveries')</h2>
            <div class="proj-grid">
                @foreach($clientDeliveries as $index => $dlv)
                    <a class="project-card r{{ $index % 3 ? ' r--d' . ($index % 3) : '' }}" href="{{ $dlv['url'] }}">
                        @if(!empty($dlv['cover']))
                            <div class="project-card__thumb"><picture><source type="image/avif" srcset="{{ $dlv['cover'] }}.avif"><source type="image/webp" srcset="{{ $dlv['cover'] }}.webp"><img src="{{ $dlv['cover'] }}.jpg" alt="{{ $client->name }} · {{ $dlv['ref'] }}" loading="lazy" width="600" height="400"></picture></div>
                        @else
                            <div class="project-card__thumb"></div>
                        @endif
                        <div class="project-card__head">
                            <div><h3 class="project-card__title">{{ $dlv['ref'] }}</h3></div>
                            <span class="badge badge--year">{{ $dlv['year'] }}</span>
                        </div>
                        <p class="project-card__desc">{{ $dlv['lead'] }}</p>
                        <div class="project-card__foot"><span class="project-card__metric">{{ $dlv['count'] }} @t('photography.dlv_k_frames')</span><span>@t('photography.dlv_view') <span aria-hidden="true">&#8594;</span></span></div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif

        @if(!empty($clientGalleries))
        <section class="cd-projects" aria-labelledby="cd-galleries-h">
            <h2 class="cd-projects__title r" id="cd-galleries-h">@t('navigation.gallery')</h2>
            <div class="proj-grid">
                @foreach($clientGalleries as $index => $gallery)
                    <a class="project-card r{{ $index % 3 ? ' r--d' . ($index % 3) : '' }}" href="{{ $galleriesUrl ?? '#' }}">
                        @if(!empty($gallery->coverImage))
                            <div class="project-card__thumb"><img src="{{ $gallery->coverImage }}" alt="{{ $client->name }}" loading="lazy" width="600" height="375"></div>
                        @else
                            <div class="project-card__thumb"></div>
                        @endif
                        <div class="project-card__head">
                            <div><h3 class="project-card__title">{{ $gallery->title ?? '' }}</h3></div>
                        </div>
                        @if(!empty($gallery->subtitle))<p class="project-card__desc">{{ $gallery->subtitle }}</p>@endif
                        <div class="project-card__foot"><span class="project-card__metric"></span><span>@t('development.project_view') <span aria-hidden="true">&#8594;</span></span></div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif
    </article>
</div>
@endsection
