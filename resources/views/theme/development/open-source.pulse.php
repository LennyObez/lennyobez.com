@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('navigation.development')</span>
            <h1 class="hero__h1 r r--d1">@t('seo.h1_open_source')</h1>
            <p class="hero__lead r r--d2">@tRaw('development.oss_intro_lead')</p>
        </div>
    </section>

    <section class="section u-pt-0" aria-labelledby="pub-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index">@t('development.oss_more_kicker_index')</span> GitHub</span>
            <h2 id="pub-h" class="r">@t('development.oss_gh_public_h')</h2>
        </div>
        <div class="repos">
            <article class="repo repo--gh r r--d0">
                <div class="repo__head">
                    <svg class="repo__icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M2 2.5A2.5 2.5 0 0 1 4.5 0h8.75a.75.75 0 0 1 .75.75v12.5a.75.75 0 0 1-.75.75h-2.5a.75.75 0 0 1 0-1.5h1.75v-2h-8a1 1 0 0 0-.714 1.7.75.75 0 1 1-1.072 1.05A2.495 2.495 0 0 1 2 11.5Zm10.5-1h-8a1 1 0 0 0-1 1v6.708A2.486 2.486 0 0 1 4.5 9h8ZM5 12.25a.25.25 0 0 1 .25-.25h3.5a.25.25 0 0 1 .25.25v3.25a.25.25 0 0 1-.4.2l-1.45-1.087a.249.249 0 0 0-.3 0L5.4 15.7a.25.25 0 0 1-.4-.2Z"/></svg>
                    <a class="repo__name" href="https://github.com/LennyObez/pulsar-framework" target="_blank" rel="noopener noreferrer">pulsar-framework</a>
                    <span class="repo__vis">@t('development.oss_vis_public')</span>
                </div>
                <p class="repo__desc">@t('development.oss_repo_pulsar_framework_desc')</p>
                <div class="repo__meta"><span class="repo__lang"><i style="background:#4F5D95"></i> PHP</span><span class="repo__lang"><i style="background:#dea584"></i> Rust</span><span class="repo__license">Apache-2.0</span><a class="repo__site" href="https://pulsar-framework.com" target="_blank" rel="noopener noreferrer">&#8599; @t('development.oss_gh_site')</a></div>
            </article>
            <article class="repo repo--gh r r--d1">
                <div class="repo__head">
                    <svg class="repo__icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M2 2.5A2.5 2.5 0 0 1 4.5 0h8.75a.75.75 0 0 1 .75.75v12.5a.75.75 0 0 1-.75.75h-2.5a.75.75 0 0 1 0-1.5h1.75v-2h-8a1 1 0 0 0-.714 1.7.75.75 0 1 1-1.072 1.05A2.495 2.495 0 0 1 2 11.5Zm10.5-1h-8a1 1 0 0 0-1 1v6.708A2.486 2.486 0 0 1 4.5 9h8ZM5 12.25a.25.25 0 0 1 .25-.25h3.5a.25.25 0 0 1 .25.25v3.25a.25.25 0 0 1-.4.2l-1.45-1.087a.249.249 0 0 0-.3 0L5.4 15.7a.25.25 0 0 1-.4-.2Z"/></svg>
                    <a class="repo__name" href="https://github.com/LennyObez/site-pulsar-framework" target="_blank" rel="noopener noreferrer">site-pulsar-framework</a>
                    <span class="repo__vis">@t('development.oss_vis_public')</span>
                </div>
                <p class="repo__desc">@t('development.oss_repo_site_pulsar_framework_desc')</p>
                <div class="repo__meta"><span class="repo__lang"><i style="background:#4F5D95"></i> PHP</span><a class="repo__site" href="https://pulsar-framework.com" target="_blank" rel="noopener noreferrer">&#8599; @t('development.oss_gh_site')</a></div>
            </article>
            <article class="repo repo--gh r r--d2">
                <div class="repo__head">
                    <svg class="repo__icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M2 2.5A2.5 2.5 0 0 1 4.5 0h8.75a.75.75 0 0 1 .75.75v12.5a.75.75 0 0 1-.75.75h-2.5a.75.75 0 0 1 0-1.5h1.75v-2h-8a1 1 0 0 0-.714 1.7.75.75 0 1 1-1.072 1.05A2.495 2.495 0 0 1 2 11.5Zm10.5-1h-8a1 1 0 0 0-1 1v6.708A2.486 2.486 0 0 1 4.5 9h8ZM5 12.25a.25.25 0 0 1 .25-.25h3.5a.25.25 0 0 1 .25.25v3.25a.25.25 0 0 1-.4.2l-1.45-1.087a.249.249 0 0 0-.3 0L5.4 15.7a.25.25 0 0 1-.4-.2Z"/></svg>
                    <a class="repo__name" href="https://github.com/LennyObez/studio-camera" target="_blank" rel="noopener noreferrer">studio-camera</a>
                    <span class="repo__vis">@t('development.oss_vis_public')</span>
                </div>
                <p class="repo__desc">@t('development.oss_repo_studio_camera_desc')</p>
                <div class="repo__meta"><span class="repo__lang"><i style="background:#A97BFF"></i> Kotlin</span><span class="repo__lang"><i style="background:#F05138"></i> Swift</span><a class="repo__site" href="https://studio-camera.com" target="_blank" rel="noopener noreferrer">&#8599; @t('development.oss_gh_site')</a></div>
            </article>
            <article class="repo repo--gh r r--d3">
                <div class="repo__head">
                    <svg class="repo__icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M2 2.5A2.5 2.5 0 0 1 4.5 0h8.75a.75.75 0 0 1 .75.75v12.5a.75.75 0 0 1-.75.75h-2.5a.75.75 0 0 1 0-1.5h1.75v-2h-8a1 1 0 0 0-.714 1.7.75.75 0 1 1-1.072 1.05A2.495 2.495 0 0 1 2 11.5Zm10.5-1h-8a1 1 0 0 0-1 1v6.708A2.486 2.486 0 0 1 4.5 9h8ZM5 12.25a.25.25 0 0 1 .25-.25h3.5a.25.25 0 0 1 .25.25v3.25a.25.25 0 0 1-.4.2l-1.45-1.087a.249.249 0 0 0-.3 0L5.4 15.7a.25.25 0 0 1-.4-.2Z"/></svg>
                    <a class="repo__name" href="https://github.com/LennyObez/site-studio-camera" target="_blank" rel="noopener noreferrer">site-studio-camera</a>
                    <span class="repo__vis">@t('development.oss_vis_public')</span>
                </div>
                <p class="repo__desc">@t('development.oss_repo_site_studio_camera_desc')</p>
                <div class="repo__meta"><span class="repo__lang"><i style="background:#4F5D95"></i> PHP</span><a class="repo__site" href="https://studiocamera.app" target="_blank" rel="noopener noreferrer">&#8599; @t('development.oss_gh_site')</a></div>
            </article>
            <article class="repo repo--gh r r--d0">
                <div class="repo__head">
                    <svg class="repo__icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M2 2.5A2.5 2.5 0 0 1 4.5 0h8.75a.75.75 0 0 1 .75.75v12.5a.75.75 0 0 1-.75.75h-2.5a.75.75 0 0 1 0-1.5h1.75v-2h-8a1 1 0 0 0-.714 1.7.75.75 0 1 1-1.072 1.05A2.495 2.495 0 0 1 2 11.5Zm10.5-1h-8a1 1 0 0 0-1 1v6.708A2.486 2.486 0 0 1 4.5 9h8ZM5 12.25a.25.25 0 0 1 .25-.25h3.5a.25.25 0 0 1 .25.25v3.25a.25.25 0 0 1-.4.2l-1.45-1.087a.249.249 0 0 0-.3 0L5.4 15.7a.25.25 0 0 1-.4-.2Z"/></svg>
                    <a class="repo__name" href="https://github.com/LennyObez/studio-pair" target="_blank" rel="noopener noreferrer">studio-pair</a>
                    <span class="repo__vis">@t('development.oss_vis_public')</span>
                </div>
                <p class="repo__desc">@t('development.oss_repo_studio_pair_desc')</p>
                <div class="repo__meta"><span class="repo__lang"><i style="background:#00B4AB"></i> Dart</span><a class="repo__site" href="https://studio-pair.com" target="_blank" rel="noopener noreferrer">&#8599; @t('development.oss_gh_site')</a></div>
            </article>
            <article class="repo repo--gh r r--d1">
                <div class="repo__head">
                    <svg class="repo__icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M2 2.5A2.5 2.5 0 0 1 4.5 0h8.75a.75.75 0 0 1 .75.75v12.5a.75.75 0 0 1-.75.75h-2.5a.75.75 0 0 1 0-1.5h1.75v-2h-8a1 1 0 0 0-.714 1.7.75.75 0 1 1-1.072 1.05A2.495 2.495 0 0 1 2 11.5Zm10.5-1h-8a1 1 0 0 0-1 1v6.708A2.486 2.486 0 0 1 4.5 9h8ZM5 12.25a.25.25 0 0 1 .25-.25h3.5a.25.25 0 0 1 .25.25v3.25a.25.25 0 0 1-.4.2l-1.45-1.087a.249.249 0 0 0-.3 0L5.4 15.7a.25.25 0 0 1-.4-.2Z"/></svg>
                    <a class="repo__name" href="https://github.com/LennyObez/site-studio-pair" target="_blank" rel="noopener noreferrer">site-studio-pair</a>
                    <span class="repo__vis">@t('development.oss_vis_public')</span>
                </div>
                <p class="repo__desc">@t('development.oss_repo_site_studio_pair_desc')</p>
                <div class="repo__meta"><span class="repo__lang"><i style="background:#4F5D95"></i> PHP</span><a class="repo__site" href="https://studio-pair.com" target="_blank" rel="noopener noreferrer">&#8599; @t('development.oss_gh_site')</a></div>
            </article>
        </div>
        <div class="hero__actions r u-mt-12">
            <a class="btn btn--primary" href="https://github.com/LennyObez" target="_blank" rel="noopener noreferrer">@t('development.project_github') <span class="btn__arrow">→</span></a>
        </div>
    </section>

    <section class="section" aria-labelledby="soon-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index">soon /</span> @t('development.oss_gh_soon_h')</span>
            <h2 id="soon-h" class="r">@t('development.oss_gh_soon_h')</h2>
            <p class="muted r">@t('development.oss_gh_soon_note')</p>
        </div>
        <div class="repos">
            <article class="repo repo--gh repo--soon r r--d0">
                <div class="repo__head">
                    <svg class="repo__icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M4 4a4 4 0 0 1 8 0v2h.25c.966 0 1.75.784 1.75 1.75v5.5A1.75 1.75 0 0 1 12.25 15h-8.5A1.75 1.75 0 0 1 2 13.25v-5.5C2 6.784 2.784 6 3.75 6H4Zm8.25 3.5h-8.5a.25.25 0 0 0-.25.25v5.5c0 .138.112.25.25.25h8.5a.25.25 0 0 0 .25-.25v-5.5a.25.25 0 0 0-.25-.25ZM10.5 6V4a2.5 2.5 0 1 0-5 0v2Z"/></svg>
                    <span class="repo__name">void-drift</span>
                    <span class="repo__vis repo__vis--private">@t('development.oss_vis_private')</span>
                </div>
                <p class="repo__desc">@t('development.oss_repo_void_drift_desc')</p>
                <div class="repo__meta"><span class="repo__lang"><i style="background:#dea584"></i> Rust</span><span class="repo__license">PolyForm NC</span><span class="repo__soon-tag">@t('development.oss_gh_indesign')</span></div>
            </article>
            <article class="repo repo--gh repo--soon r r--d1">
                <div class="repo__head">
                    <svg class="repo__icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M4 4a4 4 0 0 1 8 0v2h.25c.966 0 1.75.784 1.75 1.75v5.5A1.75 1.75 0 0 1 12.25 15h-8.5A1.75 1.75 0 0 1 2 13.25v-5.5C2 6.784 2.784 6 3.75 6H4Zm8.25 3.5h-8.5a.25.25 0 0 0-.25.25v5.5c0 .138.112.25.25.25h8.5a.25.25 0 0 0 .25-.25v-5.5a.25.25 0 0 0-.25-.25ZM10.5 6V4a2.5 2.5 0 1 0-5 0v2Z"/></svg>
                    <span class="repo__name">site-void-drift</span>
                    <span class="repo__vis repo__vis--private">@t('development.oss_vis_private')</span>
                </div>
                <p class="repo__desc">@t('development.oss_repo_site_void_drift_desc')</p>
                <div class="repo__meta"><span class="repo__lang"><i style="background:#4F5D95"></i> PHP</span><span class="repo__soon-tag">@t('development.oss_gh_indesign')</span></div>
            </article>
            <article class="repo repo--gh repo--soon r r--d2">
                <div class="repo__head">
                    <svg class="repo__icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M4 4a4 4 0 0 1 8 0v2h.25c.966 0 1.75.784 1.75 1.75v5.5A1.75 1.75 0 0 1 12.25 15h-8.5A1.75 1.75 0 0 1 2 13.25v-5.5C2 6.784 2.784 6 3.75 6H4Zm8.25 3.5h-8.5a.25.25 0 0 0-.25.25v5.5c0 .138.112.25.25.25h8.5a.25.25 0 0 0 .25-.25v-5.5a.25.25 0 0 0-.25-.25ZM10.5 6V4a2.5 2.5 0 1 0-5 0v2Z"/></svg>
                    <span class="repo__name">wafrust</span>
                    <span class="repo__vis repo__vis--private">@t('development.oss_vis_private')</span>
                </div>
                <p class="repo__desc">@t('development.oss_repo_wafrust_desc')</p>
                <div class="repo__meta"><span class="repo__lang"><i style="background:#dea584"></i> Rust</span><span class="repo__license">Apache-2.0</span><span class="repo__soon-tag">@t('development.oss_gh_indesign')</span></div>
            </article>
            <article class="repo repo--gh repo--soon r r--d3">
                <div class="repo__head">
                    <svg class="repo__icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><path fill="currentColor" d="M4 4a4 4 0 0 1 8 0v2h.25c.966 0 1.75.784 1.75 1.75v5.5A1.75 1.75 0 0 1 12.25 15h-8.5A1.75 1.75 0 0 1 2 13.25v-5.5C2 6.784 2.784 6 3.75 6H4Zm8.25 3.5h-8.5a.25.25 0 0 0-.25.25v5.5c0 .138.112.25.25.25h8.5a.25.25 0 0 0 .25-.25v-5.5a.25.25 0 0 0-.25-.25ZM10.5 6V4a2.5 2.5 0 1 0-5 0v2Z"/></svg>
                    <span class="repo__name">ferropanel</span>
                    <span class="repo__vis repo__vis--private">@t('development.oss_vis_private')</span>
                </div>
                <p class="repo__desc">@t('development.oss_repo_ferropanel_desc')</p>
                <div class="repo__meta"><span class="repo__lang"><i style="background:#dea584"></i> Rust</span><span class="repo__license">Apache-2.0</span><span class="repo__soon-tag">@t('development.oss_gh_indesign')</span></div>
            </article>
        </div>
    </section>

    @if(!empty($contributions))
        <section class="section" aria-labelledby="contrib-h">

                <div class="sec-head">
                    <span class="kicker r"><span class="kicker__index">@t('development.oss_contrib_kicker_index')</span> @t('development.oss_contributions')</span>
                    <h2 id="contrib-h" class="r">@t('development.oss_contrib_heading')</h2>
                </div>
                <div class="repos">
                    @foreach($contributions ?? [] as $index => $contribution)
                        <article class="repo r r--d{{ $index % 4 }}">
                            <div class="repo__head">
                                @if(!empty($contribution->url))
                                    <a class="repo__name" href="{{ $contribution->url }}" target="_blank" rel="noopener noreferrer">{{ $contribution->project ?? '' }}</a>
                                @else
                                    <span class="repo__name">{{ $contribution->project ?? '' }}</span>
                                @endif
                            </div>
                            <div class="repo__meta">
                                @if(!empty($contribution->type))
                                    <span>{{ $contribution->type }}</span>
                                @endif
                            </div>
                            <p class="repo__desc">{{ $contribution->description ?? '' }}</p>
                        </article>
                    @endforeach
                </div>

        </section>
    @endif

    <section class="section" aria-labelledby="oss-phil-h">

            <div class="sec-head">
                <span class="kicker r"><span class="kicker__index">@t('development.oss_phil_kicker_index')</span> @t('development.oss_philosophy_heading')</span>
                <h2 id="oss-phil-h" class="r">@t('development.oss_phil_heading')</h2>
            </div>
            <blockquote class="r quote">
                <p>@t('development.open_source_philosophy')</p>
            </blockquote>
            @if(!empty($philosophyContent))
                <div class="prose r u-mt-12">
                    {!! $philosophyContent !!}
                </div>
            @endif

    </section>

    <section class="section" aria-labelledby="oss-cta-h">
        <div class="sec-head">
            <h2 id="oss-cta-h" class="r">@t('development.oss_cta_heading')</h2>
            <p class="r">@t('development.oss_cta_lead')</p>
        </div>
        <div class="hero__actions r u-mt-6">
            <a class="btn btn--primary" href="@route('quote')">@t('development.cta_estimate') <span class="btn__arrow">&#8594;</span></a>
            <a class="btn btn--secondary" href="@route('contact')">@t('development.oss_cta_contact')</a>
        </div>
    </section>

    @include('theme.partials.dev-further-reading')
@endsection
