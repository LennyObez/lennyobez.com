@extends('theme.layouts.main')

@section('content')
    <h1 class="sr-only">Lenny Obez. @t('seo.h1_home')</h1>

    <section class="triptych" aria-label="@t('home.tri_aria_label')">
        <div class="triptych__overlay">
            <p class="home-wordmark" aria-hidden="true">Lenny Obez</p>
            <div class="home-positioning">
                <span>@t('home.role_developer')</span><span class="sep">/</span>
                <span>@t('home.role_photographer')</span><span class="sep">/</span>
                <span>@t('home.role_explorer')</span>
            </div>
        </div>
        <div class="triptych__stage">
            <a class="triptych__zone" href="@route('development')" data-section="development" data-world="development" aria-label="@t('home.zone_development_aria')">
                <picture class="triptych__photo">
                    <source type="image/avif" srcset="/assets/images/worlds/development-480.avif 480w, /assets/images/worlds/development-800.avif 800w, /assets/images/worlds/development-1080.avif 1080w, /assets/images/worlds/development-1300.avif 1300w, /assets/images/worlds/development-1600.avif 1600w, /assets/images/worlds/development-2000.avif 2000w, /assets/images/worlds/development-2600.avif 2600w, /assets/images/worlds/development-3000.avif 3000w" sizes="(max-width: 760px) max(100vw, 48vh), max(55vw, 120vh)">
                    <source type="image/webp" srcset="/assets/images/worlds/development-480.webp 480w, /assets/images/worlds/development-800.webp 800w, /assets/images/worlds/development-1080.webp 1080w, /assets/images/worlds/development-1300.webp 1300w, /assets/images/worlds/development-1600.webp 1600w, /assets/images/worlds/development-2000.webp 2000w, /assets/images/worlds/development-2600.webp 2600w, /assets/images/worlds/development-3000.webp 3000w" sizes="(max-width: 760px) max(100vw, 48vh), max(55vw, 120vh)">
                    <img src="/assets/images/worlds/development-1080.jpg" alt="@t('home.zone_development_img_alt')" width="1080" height="900" loading="eager" fetchpriority="high" decoding="async">
                </picture>
                <span class="triptych__no">01</span>
                <h2 class="triptych__world">@t('home.zone_development_world')</h2>
                <span class="triptych__role">@t('home.zone_development_role')</span>
                <div class="triptych__reveal">
                    <p class="triptych__featured">@tRaw('home.zone_development_featured')</p>
                    <span class="triptych__cta">@tRaw('home.zone_development_cta')</span>
                </div>
            </a>
            <a class="triptych__zone" href="@route('photography')" data-section="photography" data-world="photography" aria-label="@t('home.zone_photography_aria')">
                <picture class="triptych__photo">
                    <source type="image/avif" srcset="/assets/images/worlds/photography-480.avif 480w, /assets/images/worlds/photography-800.avif 800w, /assets/images/worlds/photography-1080.avif 1080w, /assets/images/worlds/photography-1300.avif 1300w, /assets/images/worlds/photography-1600.avif 1600w, /assets/images/worlds/photography-2000.avif 2000w, /assets/images/worlds/photography-2600.avif 2600w, /assets/images/worlds/photography-3000.avif 3000w" sizes="(max-width: 760px) max(100vw, 48vh), max(55vw, 120vh)">
                    <source type="image/webp" srcset="/assets/images/worlds/photography-480.webp 480w, /assets/images/worlds/photography-800.webp 800w, /assets/images/worlds/photography-1080.webp 1080w, /assets/images/worlds/photography-1300.webp 1300w, /assets/images/worlds/photography-1600.webp 1600w, /assets/images/worlds/photography-2000.webp 2000w, /assets/images/worlds/photography-2600.webp 2600w, /assets/images/worlds/photography-3000.webp 3000w" sizes="(max-width: 760px) max(100vw, 48vh), max(55vw, 120vh)">
                    <img src="/assets/images/worlds/photography-1080.jpg" alt="@t('home.zone_photography_img_alt')" width="1080" height="900" loading="eager" decoding="async">
                </picture>
                <span class="triptych__no">02</span>
                <h2 class="triptych__world">@t('home.zone_photography_world')</h2>
                <span class="triptych__role">@t('home.zone_photography_role')</span>
                <div class="triptych__reveal">
                    <p class="triptych__featured">@tRaw('home.zone_photography_featured')</p>
                    <span class="triptych__cta">@tRaw('home.zone_photography_cta')</span>
                </div>
            </a>
            <a class="triptych__zone" href="@route('explore')" data-section="explore" data-world="explore" aria-label="@t('home.zone_explore_aria')">
                <picture class="triptych__photo">
                    <source type="image/avif" srcset="/assets/images/worlds/explore-480.avif 480w, /assets/images/worlds/explore-800.avif 800w, /assets/images/worlds/explore-1080.avif 1080w, /assets/images/worlds/explore-1300.avif 1300w, /assets/images/worlds/explore-1600.avif 1600w, /assets/images/worlds/explore-2000.avif 2000w, /assets/images/worlds/explore-2600.avif 2600w, /assets/images/worlds/explore-3000.avif 3000w" sizes="(max-width: 760px) max(100vw, 48vh), max(55vw, 120vh)">
                    <source type="image/webp" srcset="/assets/images/worlds/explore-480.webp 480w, /assets/images/worlds/explore-800.webp 800w, /assets/images/worlds/explore-1080.webp 1080w, /assets/images/worlds/explore-1300.webp 1300w, /assets/images/worlds/explore-1600.webp 1600w, /assets/images/worlds/explore-2000.webp 2000w, /assets/images/worlds/explore-2600.webp 2600w, /assets/images/worlds/explore-3000.webp 3000w" sizes="(max-width: 760px) max(100vw, 48vh), max(55vw, 120vh)">
                    <img src="/assets/images/worlds/explore-1080.jpg" alt="@t('home.zone_explore_img_alt')" width="1080" height="900" loading="eager" decoding="async">
                </picture>
                <span class="triptych__no">03</span>
                <h2 class="triptych__world">@t('home.zone_explore_world')</h2>
                <span class="triptych__role">@t('home.zone_explore_role')</span>
                <div class="triptych__reveal">
                    <p class="triptych__featured">@tRaw('home.zone_explore_featured')</p>
                    <span class="triptych__cta">@tRaw('home.zone_explore_cta')</span>
                </div>
            </a>
        </div>
    </section>

    <section class="home-band" aria-label="@t('home.band_aria')">
        <div class="wrap home-band__grid">
            <div class="home-band__intro">
                <p class="home-cred">@tRaw('home.band_cred')</p>
                @include('theme.partials.reviews-button', ['rbUrl' => 'https://g.page/LennyObez', 'rbCount' => '17', 'rbScoreKey' => 'testimonials.rating_google_score', 'rbWordKey' => 'testimonials.rating_google_word', 'rbAriaKey' => 'testimonials.rating_google_aria'])
            </div>
            <div class="logo-marquee">
                <ul class="logo-marquee__track">
                    <li class="cl" style="--ar:155/32"><a class="cl__link" href="@route('clients')/bnp-paribas-fortis"><span class="cl__mono" style="--logo:url(/assets/images/clients/bnp-paribas-fortis-mark.svg)"></span><span class="sr-only">BNP Paribas Fortis</span></a></li>
                    <li class="cl" style="--ar:447.0037/304"><a class="cl__link" href="@route('clients')/cloud-imperium-games"><span class="cl__mono" style="--logo:url(/assets/images/clients/cloud-imperium-games.svg)"></span><span class="sr-only">Cloud Imperium Games</span></a></li>
                    <li class="cl" style="--ar:192/50"><a class="cl__link" href="@route('clients')/ethias"><span class="cl__mono" style="--logo:url(/assets/images/clients/ethias.svg)"></span><span class="sr-only">Ethias</span></a></li>
                    <li class="cl" style="--ar:595.4/203.2"><a class="cl__link" href="@route('clients')/fn-herstal"><span class="cl__mono" style="--logo:url(/assets/images/clients/fn-herstal.svg)"></span><span class="sr-only">FN Herstal</span></a></li>
                    <li class="cl" style="--ar:158.8/56.7"><a class="cl__link" href="@route('clients')/ku-leuven"><span class="cl__mono" style="--logo:url(/assets/images/clients/ku-leuven-mark.svg)"></span><span class="sr-only">KU Leuven</span></a></li>
                    <li class="cl" style="--ar:278/40"><a class="cl__link" href="@route('clients')/mercedes-centretoile"><span class="cl__mono" style="--logo:url(/assets/images/clients/mercedes-benz.svg)"></span><span class="sr-only">Mercedes-Benz</span></a></li>
                    <li class="cl" style="--ar:220.16/57.186668"><a class="cl__link" href="@route('clients')/spf-interieur"><span class="cl__mono" style="--logo:url(/assets/images/clients/spf-interieur.svg)"></span><span class="sr-only">SPF Int&eacute;rieur</span></a></li>
                    <li class="cl" style="--ar:564.4444/445.9111"><a class="cl__link" href="@route('clients')/lampiris"><span class="cl__mono" style="--logo:url(/assets/images/clients/totalenergies.svg)"></span><span class="sr-only">TotalEnergies</span></a></li>
                    <li class="cl" style="--ar:608/94.6065"><a class="cl__link" href="@route('clients')/uclouvain"><span class="cl__mono" style="--logo:url(/assets/images/clients/uclouvain.svg)"></span><span class="sr-only">UCLouvain</span></a></li>
                    <li class="cl" style="--ar:1265.88/98.26667"><a class="cl__link" href="@route('clients')/nordicar"><span class="cl__mono" style="--logo:url(/assets/images/clients/volvo.svg)"></span><span class="sr-only">Volvo</span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:155/32"><a class="cl__link" tabindex="-1" href="@route('clients')/bnp-paribas-fortis"><span class="cl__mono" style="--logo:url(/assets/images/clients/bnp-paribas-fortis-mark.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:447.0037/304"><a class="cl__link" tabindex="-1" href="@route('clients')/cloud-imperium-games"><span class="cl__mono" style="--logo:url(/assets/images/clients/cloud-imperium-games.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:192/50"><a class="cl__link" tabindex="-1" href="@route('clients')/ethias"><span class="cl__mono" style="--logo:url(/assets/images/clients/ethias.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:595.4/203.2"><a class="cl__link" tabindex="-1" href="@route('clients')/fn-herstal"><span class="cl__mono" style="--logo:url(/assets/images/clients/fn-herstal.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:158.8/56.7"><a class="cl__link" tabindex="-1" href="@route('clients')/ku-leuven"><span class="cl__mono" style="--logo:url(/assets/images/clients/ku-leuven-mark.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:278/40"><a class="cl__link" tabindex="-1" href="@route('clients')/mercedes-centretoile"><span class="cl__mono" style="--logo:url(/assets/images/clients/mercedes-benz.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:220.16/57.186668"><a class="cl__link" tabindex="-1" href="@route('clients')/spf-interieur"><span class="cl__mono" style="--logo:url(/assets/images/clients/spf-interieur.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:564.4444/445.9111"><a class="cl__link" tabindex="-1" href="@route('clients')/lampiris"><span class="cl__mono" style="--logo:url(/assets/images/clients/totalenergies.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:608/94.6065"><a class="cl__link" tabindex="-1" href="@route('clients')/uclouvain"><span class="cl__mono" style="--logo:url(/assets/images/clients/uclouvain.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:1265.88/98.26667"><a class="cl__link" tabindex="-1" href="@route('clients')/nordicar"><span class="cl__mono" style="--logo:url(/assets/images/clients/volvo.svg)"></span></a></li>
                </ul>
            </div>
        </div>
        <script type="application/ld+json">
        {"@context":"https://schema.org","@type":"ItemList","name":"Selected clients","itemListElement":[{"@type":"ListItem","position":1,"item":{"@type":"Organization","name":"BNP Paribas Fortis"}},{"@type":"ListItem","position":2,"item":{"@type":"Organization","name":"Cloud Imperium Games"}},{"@type":"ListItem","position":3,"item":{"@type":"Organization","name":"Ethias"}},{"@type":"ListItem","position":4,"item":{"@type":"Organization","name":"FN Herstal"}},{"@type":"ListItem","position":5,"item":{"@type":"Organization","name":"KU Leuven"}},{"@type":"ListItem","position":6,"item":{"@type":"Organization","name":"Mercedes-Benz"}},{"@type":"ListItem","position":7,"item":{"@type":"Organization","name":"SPF Intérieur"}},{"@type":"ListItem","position":8,"item":{"@type":"Organization","name":"TotalEnergies"}},{"@type":"ListItem","position":9,"item":{"@type":"Organization","name":"UCLouvain"}},{"@type":"ListItem","position":10,"item":{"@type":"Organization","name":"Volvo"}}]}
        </script>
    </section>
@endsection
{{-- No @push('scripts'): no layout declares a @stack. home.min.js is loaded once, versioned, through
     HomeController's 'scripts' key like every other page script. --}}
