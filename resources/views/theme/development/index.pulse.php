@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap hero__grid">
            <div>
                <span class="kicker r r--eager"><span class="kicker__index kicker__index--auto"></span> @t('navigation.development')</span>
                <h1 class="hero__h1 r r--eager r--d1">@t('seo.h1_development')</h1>
                <p class="hero__lead r r--eager r--d2">@t('development.index_hero_lead')</p>
                <div class="hero__actions r r--d3">
                    <a class="btn btn--primary" href="@route('development/case-studies')">@t('development.index_cta_see_work') <span class="btn__arrow">&#8594;</span></a>
                    <a class="btn btn--secondary" href="@route('quote')">@t('development.index_cta_estimate')</a>
                </div>
                @include('theme.partials.reviews-button', ['rbUrl' => 'https://g.page/LennyObez', 'rbCount' => '17', 'rbScoreKey' => 'testimonials.rating_google_score', 'rbWordKey' => 'testimonials.rating_google_word', 'rbAriaKey' => 'testimonials.rating_google_aria', 'rbClass' => 'r r--d3'])
            </div>
            <aside class="spec-panel perf" aria-label="@t('development.index_perf_aria')">
                <div class="spec-panel__bar"><span class="perf__led" aria-hidden="true"></span> core web vitals</div>
                <div class="perf__body">
                    <div class="perf__rings">
                        <div class="perf__ring">
                            <div class="perf__dial">
                                <svg viewBox="0 0 72 72" aria-hidden="true"><circle class="perf__track" cx="36" cy="36" r="30"/><path class="perf__arc" d="M66 36a30 30 0 1 1-60 0 30 30 0 1 1 60 0" pathLength="100"/></svg>
                                <b class="perf__score">100</b>
                            </div>
                            <span class="perf__label">Performance</span>
                        </div>
                        <div class="perf__ring">
                            <div class="perf__dial">
                                <svg viewBox="0 0 72 72" aria-hidden="true"><circle class="perf__track" cx="36" cy="36" r="30"/><path class="perf__arc perf__arc--d1" d="M66 36a30 30 0 1 1-60 0 30 30 0 1 1 60 0" pathLength="100"/></svg>
                                <b class="perf__score">100</b>
                            </div>
                            <span class="perf__label">Accessibility</span>
                        </div>
                        <div class="perf__ring">
                            <div class="perf__dial">
                                <svg viewBox="0 0 72 72" aria-hidden="true"><circle class="perf__track" cx="36" cy="36" r="30"/><path class="perf__arc perf__arc--d2" d="M66 36a30 30 0 1 1-60 0 30 30 0 1 1 60 0" pathLength="100"/></svg>
                                <b class="perf__score">100</b>
                            </div>
                            <span class="perf__label">SEO</span>
                        </div>
                    </div>
                    <div class="perf__cwv">
                        <div class="perf__m"><span class="perf__mv">0.9<small>s</small></span><span class="perf__mk">LCP</span></div>
                        <div class="perf__m"><span class="perf__mv">110<small>ms</small></span><span class="perf__mk">INP</span></div>
                        <div class="perf__m"><span class="perf__mv">0.01</span><span class="perf__mk">CLS</span></div>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    <section class="section u-pt-0" aria-labelledby="trust-h">

            <div class="sec-head sec-head--center"><h2 id="trust-h" class="r">@t('development.index_clients_title')</h2></div>
            <div class="logo-marquee r">
                <ul class="logo-marquee__track">
                    <li class="cl" style="--ar:155/32"><a class="cl__link" href="@route('clients')/bnp-paribas-fortis"><span class="cl__mono" style="--logo:url(/assets/images/clients/bnp-paribas-fortis-mark.svg)"></span><span class="sr-only">BNP Paribas Fortis</span></a></li>
                    <li class="cl" style="--ar:608/68.3"><a class="cl__link" href="@route('clients')/century-21"><span class="cl__mono" style="--logo:url(/assets/images/clients/century-21.svg)"></span><span class="sr-only">Century 21</span></a></li>
                    <li class="cl" style="--ar:573.8/304"><a class="cl__link" href="@route('clients')/exki"><span class="cl__mono" style="--logo:url(/assets/images/clients/exki.svg)"></span><span class="sr-only">EXKi</span></a></li>
                    <li class="cl" style="--ar:302.9/208.17"><a class="cl__link" href="@route('clients')/fn-herstal"><span class="cl__mono" style="--logo:url(/assets/images/clients/fn-herstal.svg)"></span><span class="sr-only">FN Herstal</span></a></li>
                    <li class="cl" style="--ar:158.8/56.7"><a class="cl__link" href="@route('clients')/ku-leuven"><span class="cl__mono" style="--logo:url(/assets/images/clients/ku-leuven-mark.svg)"></span><span class="sr-only">KU Leuven</span></a></li>
                    <li class="cl" style="--ar:608/118.23"><a class="cl__link" href="@route('clients')/luxinnovation"><span class="cl__mono" style="--logo:url(/assets/images/clients/luxinnovation.svg)"></span><span class="sr-only">Luxinnovation</span></a></li>
                    <li class="cl" style="--ar:274.85/31.63"><a class="cl__link" href="@route('clients')/mercedes-centretoile"><span class="cl__mono" style="--logo:url(/assets/images/clients/mercedes-benz.svg)"></span><span class="sr-only">Mercedes-Benz</span></a></li>
                    <li class="cl" style="--ar:417.69/304"><a class="cl__link" href="@route('clients')/lampiris"><span class="cl__mono" style="--logo:url(/assets/images/clients/totalenergies.svg)"></span><span class="sr-only">TotalEnergies</span></a></li>
                    <li class="cl" style="--ar:304/304"><a class="cl__link" href="@route('clients')/nordicar"><span class="cl__mono" style="--logo:url(/assets/images/clients/volvo.svg)"></span><span class="sr-only">Volvo</span></a></li>
                    <li class="cl" style="--ar:760/380"><a class="cl__link" href="@route('clients')/codipro"><span class="cl__mono" style="--logo:url(/assets/images/clients/codipro.svg)"></span><span class="sr-only">Codipro</span></a></li>
                    <li class="cl" style="--ar:760/380"><a class="cl__link" href="@route('clients')/aderis"><span class="cl__mono" style="--logo:url(/assets/images/clients/aderis.svg)"></span><span class="sr-only">Aderis</span></a></li>
                    <li class="cl" style="--ar:760/380"><a class="cl__link" href="@route('clients')/chu-liege"><span class="cl__mono" style="--logo:url(/assets/images/clients/chu-liege.svg)"></span><span class="sr-only">CHU de Liège</span></a></li>
                    <li class="cl" style="--ar:760/380"><a class="cl__link" href="@route('clients')/sport-vlaanderen"><span class="cl__mono" style="--logo:url(/assets/images/clients/sport-vlaanderen.svg)"></span><span class="sr-only">Sport Vlaanderen</span></a></li>
                    <li class="cl" style="--ar:760/380"><a class="cl__link" href="@route('clients')/physiol"><span class="cl__mono" style="--logo:url(/assets/images/clients/physiol.svg)"></span><span class="sr-only">PhysIOL</span></a></li>
                    <li class="cl" style="--ar:760/380"><a class="cl__link" href="@route('clients')/uplf"><span class="cl__mono" style="--logo:url(/assets/images/clients/uplf.svg)"></span><span class="sr-only">UPLF</span></a></li>
                    <li class="cl" style="--ar:760/380"><a class="cl__link" href="@route('clients')/centracar"><span class="cl__mono" style="--logo:url(/assets/images/clients/centracar.svg)"></span><span class="sr-only">Centracar</span></a></li>
                    <li class="cl" style="--ar:760/380"><a class="cl__link" href="@route('clients')/dwelling"><span class="cl__mono" style="--logo:url(/assets/images/clients/dwelling.svg)"></span><span class="sr-only">Dwelling</span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:155/32"><a class="cl__link" tabindex="-1" href="@route('clients')/bnp-paribas-fortis"><span class="cl__mono" style="--logo:url(/assets/images/clients/bnp-paribas-fortis-mark.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:608/68.3"><a class="cl__link" tabindex="-1" href="@route('clients')/century-21"><span class="cl__mono" style="--logo:url(/assets/images/clients/century-21.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:573.8/304"><a class="cl__link" tabindex="-1" href="@route('clients')/exki"><span class="cl__mono" style="--logo:url(/assets/images/clients/exki.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:302.9/208.17"><a class="cl__link" tabindex="-1" href="@route('clients')/fn-herstal"><span class="cl__mono" style="--logo:url(/assets/images/clients/fn-herstal.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:158.8/56.7"><a class="cl__link" tabindex="-1" href="@route('clients')/ku-leuven"><span class="cl__mono" style="--logo:url(/assets/images/clients/ku-leuven-mark.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:608/118.23"><a class="cl__link" tabindex="-1" href="@route('clients')/luxinnovation"><span class="cl__mono" style="--logo:url(/assets/images/clients/luxinnovation.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:274.85/31.63"><a class="cl__link" tabindex="-1" href="@route('clients')/mercedes-centretoile"><span class="cl__mono" style="--logo:url(/assets/images/clients/mercedes-benz.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:417.69/304"><a class="cl__link" tabindex="-1" href="@route('clients')/lampiris"><span class="cl__mono" style="--logo:url(/assets/images/clients/totalenergies.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:304/304"><a class="cl__link" tabindex="-1" href="@route('clients')/nordicar"><span class="cl__mono" style="--logo:url(/assets/images/clients/volvo.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:760/380"><a class="cl__link" tabindex="-1" href="@route('clients')/codipro"><span class="cl__mono" style="--logo:url(/assets/images/clients/codipro.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:760/380"><a class="cl__link" tabindex="-1" href="@route('clients')/aderis"><span class="cl__mono" style="--logo:url(/assets/images/clients/aderis.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:760/380"><a class="cl__link" tabindex="-1" href="@route('clients')/chu-liege"><span class="cl__mono" style="--logo:url(/assets/images/clients/chu-liege.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:760/380"><a class="cl__link" tabindex="-1" href="@route('clients')/sport-vlaanderen"><span class="cl__mono" style="--logo:url(/assets/images/clients/sport-vlaanderen.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:760/380"><a class="cl__link" tabindex="-1" href="@route('clients')/physiol"><span class="cl__mono" style="--logo:url(/assets/images/clients/physiol.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:760/380"><a class="cl__link" tabindex="-1" href="@route('clients')/uplf"><span class="cl__mono" style="--logo:url(/assets/images/clients/uplf.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:760/380"><a class="cl__link" tabindex="-1" href="@route('clients')/centracar"><span class="cl__mono" style="--logo:url(/assets/images/clients/centracar.svg)"></span></a></li>
                    <li class="cl cl--dup" aria-hidden="true" style="--ar:760/380"><a class="cl__link" tabindex="-1" href="@route('clients')/dwelling"><span class="cl__mono" style="--logo:url(/assets/images/clients/dwelling.svg)"></span></a></li>
                </ul>
            </div>

    </section>

    {{-- Logos show who hired, not what was delivered; these figures do, and each one can be checked against the
         client pages or the case studies. --}}
    <section class="section u-pt-0" aria-labelledby="proof-h">
        <div class="sec-head"><span class="kicker r"><span class="kicker__index">/</span> @t('development.index_proof_kicker')</span><h2 id="proof-h" class="r">@t('development.index_proof_title')</h2><p>@t('development.index_proof_lead')</p></div>
        <div class="stats r u-mt-6">
            <div class="stat"><span class="stat__value">@t('development.index_proof_s1_v')</span><span class="stat__label">@t('development.index_proof_s1_l')</span></div>
            <div class="stat"><span class="stat__value">@t('development.index_proof_s2_v')</span><span class="stat__label">@t('development.index_proof_s2_l')</span></div>
            <div class="stat"><span class="stat__value">@t('development.index_proof_s3_v')</span><span class="stat__label">@t('development.index_proof_s3_l')</span></div>
            <div class="stat"><span class="stat__value">@t('development.index_proof_s4_v', ['years' => \App\Support\Experience::years()])</span><span class="stat__label">@t('development.index_proof_s4_l')</span></div>
        </div>
        <div class="hero__actions r u-mt-8">
            <a class="btn btn--secondary" href="@route('clients')">@t('development.index_proof_cta_clients')</a>
            <a class="btn btn--secondary btn--mono" href="@route('development/case-studies')">@t('development.index_proof_cta_cases')</a>
        </div>
    </section>

    <section class="section" id="services" aria-labelledby="cap-h">

            <div class="sec-head">
                <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('development.index_cap_kicker')</span>
                <h2 id="cap-h" class="r">@t('development.index_cap_title')</h2>
                <p class="r">@t('development.index_cap_lead')</p>
            </div>
            <div class="caps">
                <article class="cap r">
                    <div class="cap__art"><svg class="cap__icon" viewBox="0 0 48 48" fill="none" aria-hidden="true"><ellipse cx="24" cy="11" rx="14" ry="5"/><path d="M10 11v13c0 2.8 6.3 5 14 5s14-2.2 14-5V11"/><path d="M10 24v6c0 2.8 6.3 5 14 5s14-2.2 14-5v-6"/></svg></div>
                    <h3 class="cap__title">@t('development.index_cap_backend_title')</h3>
                    <p class="cap__desc">@t('development.index_cap_backend_desc')</p>
                    <div class="cap__tags"><span class="chip">Laravel</span><span class="chip">Rust</span><span class="chip">PostgreSQL</span></div>
                </article>
                <article class="cap r r--d1">
                    <div class="cap__art"><svg class="cap__icon" viewBox="0 0 48 48" fill="none" aria-hidden="true"><rect x="6" y="9" width="36" height="30" rx="3"/><path d="M6 17h36"/><circle cx="10.5" cy="13" r="1.1"/><circle cx="14.5" cy="13" r="1.1"/><rect x="10" y="22" width="11" height="12" rx="1.5"/><path d="M25 23h12M25 28h12M25 33h8"/></svg></div>
                    <h3 class="cap__title">@t('development.index_cap_frontend_title')</h3>
                    <p class="cap__desc">@t('development.index_cap_frontend_desc')</p>
                    <div class="cap__tags"><span class="chip">TypeScript</span><span class="chip">Vue.js</span><span class="chip">Core Web Vitals</span></div>
                </article>
                <article class="cap r r--d2">
                    <div class="cap__art"><svg class="cap__icon" viewBox="0 0 48 48" fill="none" aria-hidden="true"><circle cx="24" cy="9" r="3.5"/><path d="M24 12.5v7M24 19.5H10v4M24 19.5h14v4M24 19.5v4"/><rect x="5" y="23" width="10" height="9" rx="1.5"/><rect x="19" y="23" width="10" height="9" rx="1.5"/><rect x="33" y="23" width="10" height="9" rx="1.5"/></svg></div>
                    <h3 class="cap__title">@t('development.index_cap_infra_title')</h3>
                    <p class="cap__desc">@t('development.index_cap_infra_desc')</p>
                    <div class="cap__tags"><span class="chip">AWS</span><span class="chip">Docker</span><span class="chip">HTTP/3</span></div>
                </article>
                <article class="cap r r--d3">
                    <div class="cap__art"><svg class="cap__icon" viewBox="0 0 48 48" fill="none" aria-hidden="true"><path d="M24 5l15 5v9c0 9.4-6.4 15.8-15 18.6C15.4 34.8 9 28.4 9 19v-9z"/><path d="M18 23.5l4.2 4.2L31 19"/></svg></div>
                    <h3 class="cap__title">@t('development.index_cap_security_title')</h3>
                    <p class="cap__desc">@t('development.index_cap_security_desc')</p>
                    <div class="cap__tags"><span class="chip">OWASP</span><span class="chip">GDPR</span><span class="chip">ML-KEM-768</span></div>
                </article>
            </div>

    </section>

    <section class="section section--alt" id="projects" aria-labelledby="fl-h">

            <div class="sec-head sec-head--between">
                <div class="sec-head u-m0">
                    <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('development.index_flagship_kicker')</span>
                    <h2 id="fl-h" class="r">@t('development.index_flagship_title')</h2>
                </div>
                <a class="btn btn--secondary btn--mono r" href="@route('development/case-studies')">@t('development.index_all_projects') &#8594;</a>
            </div>
            <div class="features">
                @foreach(($featured ?? []) as $i => $cs)
                <a class="project-card r{{ $i ? ' r--d' . $i : '' }}" href="@route('development/case-studies')/{{ $cs['slug'] }}">
                    @if(!empty($cs['thumb']))
                        <div class="project-card__thumb{{ str_contains($cs['thumb'], '/clients/') ? ' project-card__thumb--logo' : '' }}" aria-hidden="true"><img src="{{ $cs['thumb'] }}" alt="" loading="lazy" width="600" height="375"></div>
                    @else
                        <div class="project-card__thumb" aria-hidden="true"></div>
                    @endif
                    <div class="project-card__head">
                        <div>
                            @if($cs['domain'])<span class="project-card__client">{{ $cs['domain'] }}</span>@endif
                            <h3 class="project-card__title">{{ $cs['name'] }}</h3>
                        </div>
                        @if($cs['online'])
                        <span class="badge badge--live"><i class="badge__pulse"></i> @t('development.index_badge_live')</span>
                        @else
                        <span class="badge badge--offline">@t('development.index_badge_offline')</span>
                        @endif
                    </div>
                    @if($cs['excerpt'])<p class="project-card__desc">{{ $cs['excerpt'] }}</p>@endif
                    @if($cs['technologies'])
                    <div class="project-card__stack">@foreach($cs['technologies'] as $tech)<span class="chip">{{ $tech }}</span>@endforeach</div>
                    @endif
                    <div class="project-card__foot"><span class="badge badge--year">{{ $cs['country'] }}</span><span>@t('development.index_case_study') &#8594;</span></div>
                </a>
                @endforeach
            </div>

    </section>

    <section class="section" id="stack" aria-labelledby="ep-h">

            <div class="sec-head">
                <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('development.index_deeper_kicker')</span>
                <h2 id="ep-h" class="r">@t('development.index_deeper_title')</h2>
            </div>
            <div class="hub-path" data-section="development">
                <div class="hub-path__line" aria-hidden="true"></div>
                <div class="hub-path__steps">
                    <div class="hub-path__step"><span class="hub-path__node">1</span><p>@t('development.hub_step1')</p><a class="hub-path__skip" href="@route('quote')"><span class="hub-path__skip-label">@t('development.hub_skip')</span><span class="hub__arrow">&rarr;</span></a></div>
                    <div class="hub-path__step"><span class="hub-path__node">2</span><p>@t('development.hub_step2')</p>
                        <div class="hub-path__ramps">
                            <a class="hub-path__ramp" href="@route('development/case-studies')"><span class="hub-path__thumb" aria-hidden="true"><svg class="hub-path__svg" viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" role="img" aria-hidden="true"><rect class="pv-chrome" x="0" y="0" width="160" height="17"/><rect class="pv-tab" x="5" y="3" width="72" height="14" rx="3"/><svg class="pv-favicon" x="10" y="6.5" width="7" height="7" viewBox="0 0 32 32"><rect class="pv-fav-tile" width="32" height="32" rx="7"/><circle class="pv-fav-ring" cx="19" cy="15.5" r="4.9"/><circle class="pv-fav-spin" cx="19" cy="15.5" r="4.9"/><path class="pv-fav-l" d="M7 9H10.5V18.5H15V22H7Z"/></svg><text class="pv-tabtitle" x="20" y="10.2" dominant-baseline="central">@t('navigation.case_studies')</text><line class="pv-ctrl" x1="130" y1="10" x2="135" y2="10"/><rect class="pv-ctrl" x="139" y="7.2" width="5.4" height="5.4" rx="1" fill="none"/><path class="pv-ctrl" d="M148 7.3 L153 12.3 M153 7.3 L148 12.3"/><line class="pv-sep" x1="0" y1="17" x2="160" y2="17"/><g class="pv-body"><rect class="pv-h" x="12" y="24" width="34" height="4.5" rx="2"/><rect class="pv-ghost" x="118" y="23" width="30" height="6.5" rx="3.25"/><rect class="pv-card" x="12" y="35" width="65" height="47" rx="3"/><rect class="pv-thumb" x="16" y="39" width="57" height="18" rx="2"/><circle class="pv-live" cx="67" cy="45.1" r="2.1"/><rect class="pv-strong" x="16" y="61" width="44" height="3.2" rx="1.6"/><rect class="pv-chip2" x="16" y="69" width="17" height="6" rx="3"/><rect class="pv-chip2" x="36" y="69" width="22" height="6" rx="3"/><rect class="pv-card" x="83" y="35" width="65" height="47" rx="3"/><rect class="pv-thumb" x="87" y="39" width="57" height="18" rx="2"/><circle class="pv-live" cx="138" cy="45.1" r="2.1"/><rect class="pv-strong" x="87" y="61" width="38" height="3.2" rx="1.6"/><rect class="pv-chip2" x="87" y="69" width="19" height="6" rx="3"/><rect class="pv-chip2" x="109" y="69" width="15" height="6" rx="3"/></g></svg></span><span class="hub-path__rbody"><span class="hub-path__rname">@t('navigation.case_studies')</span><small>@t('development.hub_sub_cs')</small></span></a>
                            <a class="hub-path__ramp" href="@route('development/services')"><span class="hub-path__thumb" aria-hidden="true"><svg class="hub-path__svg" viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" role="img" aria-hidden="true"><rect class="pv-chrome" x="0" y="0" width="160" height="17"/><rect class="pv-tab" x="5" y="3" width="72" height="14" rx="3"/><svg class="pv-favicon" x="10" y="6.5" width="7" height="7" viewBox="0 0 32 32"><rect class="pv-fav-tile" width="32" height="32" rx="7"/><circle class="pv-fav-ring" cx="19" cy="15.5" r="4.9"/><circle class="pv-fav-spin" cx="19" cy="15.5" r="4.9"/><path class="pv-fav-l" d="M7 9H10.5V18.5H15V22H7Z"/></svg><text class="pv-tabtitle" x="20" y="10.2" dominant-baseline="central">@t('navigation.services')</text><line class="pv-ctrl" x1="130" y1="10" x2="135" y2="10"/><rect class="pv-ctrl" x="139" y="7.2" width="5.4" height="5.4" rx="1" fill="none"/><path class="pv-ctrl" d="M148 7.3 L153 12.3 M153 7.3 L148 12.3"/><line class="pv-sep" x1="0" y1="17" x2="160" y2="17"/><g class="pv-body"><rect class="pv-pill pv-pill--on" x="12" y="24" width="22" height="7" rx="3.5"/><rect class="pv-pill" x="38" y="24" width="28" height="7" rx="3.5"/><rect class="pv-pill" x="70" y="24" width="22" height="7" rx="3.5"/><rect class="pv-card pv-scard s1" x="12" y="37" width="66" height="20" rx="3"/><rect class="pv-acc" x="17" y="42" width="6" height="3.2" rx="1.6"/><rect class="pv-mut" x="17" y="49" width="42" height="2.6" rx="1.3"/><rect class="pv-card pv-scard s2" x="82" y="37" width="66" height="20" rx="3"/><rect class="pv-acc" x="87" y="42" width="6" height="3.2" rx="1.6"/><rect class="pv-mut" x="87" y="49" width="38" height="2.6" rx="1.3"/><rect class="pv-card pv-scard s3" x="12" y="61" width="66" height="20" rx="3"/><rect class="pv-acc" x="17" y="66" width="6" height="3.2" rx="1.6"/><rect class="pv-mut" x="17" y="73" width="46" height="2.6" rx="1.3"/><rect class="pv-card pv-scard s4" x="82" y="61" width="66" height="20" rx="3"/><rect class="pv-acc" x="87" y="66" width="6" height="3.2" rx="1.6"/><rect class="pv-mut" x="87" y="73" width="34" height="2.6" rx="1.3"/></g></svg></span><span class="hub-path__rbody"><span class="hub-path__rname">@t('navigation.services')</span><small>@t('development.hub_sub_sv')</small></span></a>
                            <a class="hub-path__ramp" href="@route('development/stack')"><span class="hub-path__thumb" aria-hidden="true"><svg class="hub-path__svg" viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" role="img" aria-hidden="true"><rect class="pv-chrome" x="0" y="0" width="160" height="17"/><rect class="pv-tab" x="5" y="3" width="72" height="14" rx="3"/><svg class="pv-favicon" x="10" y="6.5" width="7" height="7" viewBox="0 0 32 32"><rect class="pv-fav-tile" width="32" height="32" rx="7"/><circle class="pv-fav-ring" cx="19" cy="15.5" r="4.9"/><circle class="pv-fav-spin" cx="19" cy="15.5" r="4.9"/><path class="pv-fav-l" d="M7 9H10.5V18.5H15V22H7Z"/></svg><text class="pv-tabtitle" x="20" y="10.2" dominant-baseline="central">@t('navigation.stack')</text><line class="pv-ctrl" x1="130" y1="10" x2="135" y2="10"/><rect class="pv-ctrl" x="139" y="7.2" width="5.4" height="5.4" rx="1" fill="none"/><path class="pv-ctrl" d="M148 7.3 L153 12.3 M153 7.3 L148 12.3"/><line class="pv-sep" x1="0" y1="17" x2="160" y2="17"/><g class="pv-body"><rect class="pv-acc" x="12" y="24" width="26" height="4.5" rx="2"/><rect class="pv-chip ch1" x="12" y="33" width="24" height="7" rx="3.5"/><rect class="pv-chip ch2" x="40" y="33" width="28" height="7" rx="3.5"/><rect class="pv-chip ch3" x="72" y="33" width="20" height="7" rx="3.5"/><rect class="pv-chip ch4" x="96" y="33" width="30" height="7" rx="3.5"/><rect class="pv-acc" x="12" y="50" width="20" height="4.5" rx="2"/><rect class="pv-chip ch1" x="12" y="59" width="22" height="7" rx="3.5"/><rect class="pv-chip ch2" x="38" y="59" width="26" height="7" rx="3.5"/><rect class="pv-chip ch3" x="68" y="59" width="30" height="7" rx="3.5"/><rect class="pv-chip ch4" x="102" y="59" width="24" height="7" rx="3.5"/></g></svg></span><span class="hub-path__rbody"><span class="hub-path__rname">@t('navigation.stack')</span><small>@t('navigation.sub_stack')</small></span></a>
                            <a class="hub-path__ramp" href="@route('development/open-source')"><span class="hub-path__thumb" aria-hidden="true"><svg class="hub-path__svg" viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" role="img" aria-hidden="true"><rect class="pv-chrome" x="0" y="0" width="160" height="17"/><rect class="pv-tab" x="5" y="3" width="72" height="14" rx="3"/><svg class="pv-favicon" x="10" y="6.5" width="7" height="7" viewBox="0 0 32 32"><rect class="pv-fav-tile" width="32" height="32" rx="7"/><circle class="pv-fav-ring" cx="19" cy="15.5" r="4.9"/><circle class="pv-fav-spin" cx="19" cy="15.5" r="4.9"/><path class="pv-fav-l" d="M7 9H10.5V18.5H15V22H7Z"/></svg><text class="pv-tabtitle" x="20" y="10.2" dominant-baseline="central">@t('navigation.open_source')</text><line class="pv-ctrl" x1="130" y1="10" x2="135" y2="10"/><rect class="pv-ctrl" x="139" y="7.2" width="5.4" height="5.4" rx="1" fill="none"/><path class="pv-ctrl" d="M148 7.3 L153 12.3 M153 7.3 L148 12.3"/><line class="pv-sep" x1="0" y1="17" x2="160" y2="17"/><g class="pv-body"><rect class="pv-card" x="13" y="23" width="134" height="54" rx="3"/><text class="pv-txt-name" x="20" y="34">Pulsar</text><rect class="pv-badge" x="120" y="28" width="22" height="8" rx="4"/><text class="pv-txt-badge" x="131" y="33.4" text-anchor="middle" dominant-baseline="central">@t('development.hub_os_badge')</text><text class="pv-txt" x="20" y="45">@t('development.hub_os_desc1')</text><text class="pv-txt" x="20" y="52">@t('development.hub_os_desc2')</text><circle class="pv-dot-php" cx="22" cy="64" r="2.1"/><text class="pv-txt2" x="27" y="65.8">PHP</text><circle class="pv-dot-rust" cx="48" cy="64" r="2.1"/><text class="pv-txt2" x="53" y="65.8">Rust</text><path class="pv-star" d="M96 60.5 l1.1 2.3 2.5 .3 -1.85 1.75 .45 2.5 -2.2 -1.2 -2.2 1.2 .45 -2.5 -1.85 -1.75 2.5 -.3 Z"/><text class="pv-txt2" x="101" y="65.8">128</text><text class="pv-txt2 pv-txt-ver" x="120" y="65.8">v0.4.2</text></g></svg></span><span class="hub-path__rbody"><span class="hub-path__rname">@t('navigation.open_source')</span><small>@t('development.hub_sub_os')</small></span></a>
                        </div>
                    </div>
                    <div class="hub-path__step hub-path__step--end">
                        <span class="hub-path__node hub-path__node--end">&rarr;</span>
                        <a class="hub-path__cta" href="@route('quote')"><span class="hub-path__cta-grid" aria-hidden="true"></span><span class="hub-path__cta-glow" aria-hidden="true"></span><b>@t('development.index_cta_estimate')</b><span>@t('development.hub_cta_sub')</span><span class="hub__arrow">&rarr;</span></a>
                    </div>
                </div>
            </div>

    </section>
@endsection
