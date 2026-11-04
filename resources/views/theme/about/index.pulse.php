@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap hero__grid">
            <div>
                <span class="kicker r"><span class="kicker__index">/</span> @t('about.heading')</span>
                <h1 class="hero__h1 r r--d1">@t('seo.h1_about')</h1>
                <p class="hero__lead r r--d2">@t('about.hero_lead', ['age' => \App\Support\Experience::age()])</p>
                <div class="hero__actions r r--d3">
                    <a class="btn btn--primary" href="/assets/cv-lenny-obez-{{ $locale }}.pdf" download="@t('about.cv_filename')">@t('about.cta_cv') <span class="btn__arrow">&#8595;</span></a>
                    <a class="btn btn--secondary" href="#now">@t('about.cta_now')</a>
                </div>
                <p class="avail r r--d3"><span class="avail__dot" aria-hidden="true"></span>@t('navigation.availability_pill')</p>
            </div>
            <figure class="cs-figure cs-figure--photo r r--d2 u-ar-4x5">
                <picture>
                    <source type="image/avif" srcset="/assets/images/about/portrait.avif">
                    <source type="image/webp" srcset="/assets/images/about/portrait.webp">
                    <img src="/assets/images/about/portrait.jpg" alt="@t('about.portrait_alt')" width="1000" height="1250" loading="lazy" decoding="async">
                </picture>
            </figure>
        </div>
    </section>

        <section class="section section--prose" aria-labelledby="tl-h">

            <div class="prose r">
                <h2 id="tl-h">@t('about.throughline_heading')</h2>
                <p>@t('about.throughline_p1')</p>
                <p>@t('about.throughline_p2')</p>
                <blockquote>@t('about.throughline_quote')</blockquote>
            </div>
            <figure class="venn r u-mt-12" role="img" aria-label="@t('about.venn_label')">
                <svg viewBox="0 0 380 340" xmlns="http://www.w3.org/2000/svg">
                    <g class="venn__set">
                        <circle class="venn__circle venn__circle--dev" cx="155" cy="135" r="105"></circle>
                        <circle class="venn__circle venn__circle--photo" cx="225" cy="135" r="105"></circle>
                        <circle class="venn__circle venn__circle--explore" cx="190" cy="205" r="105"></circle>
                    </g>
                    <text class="venn__svg-label" x="92" y="64" text-anchor="middle">@t('about.venn_dev')</text>
                    <text class="venn__svg-label" x="288" y="64" text-anchor="middle">@t('about.venn_photo')</text>
                    <text class="venn__svg-label" x="190" y="322" text-anchor="middle">@t('about.venn_climbing')</text>
                    <text class="venn__svg-core" x="190" y="158" text-anchor="middle">@t('about.venn_core_1')</text>
                    <text class="venn__svg-core" x="190" y="176" text-anchor="middle">@tRaw('about.venn_core_2')</text>
                </svg>
            </figure>

    </section>

        <section class="section section--alt" aria-labelledby="sn-h">

            <div class="sec-head"><span class="kicker r"><span class="kicker__index">/</span> @t('about.snapshot_kicker')</span><h2 id="sn-h" class="r">@t('about.snapshot_heading')</h2></div>
            <div class="stats r">
                <div class="stat"><span class="stat__value">{{ \App\Support\Experience::age() }}</span><span class="stat__label">@t('about.stat_age_label')</span></div>
                <div class="stat"><span class="stat__value">@tRaw('about.stat_years_value')</span><span class="stat__label">@t('about.stat_years_label')</span></div>
                <div class="stat"><span class="stat__value">4500</span><span class="stat__label">@t('about.stat_location_label')</span></div>
                <div class="stat"><span class="stat__value">3</span><span class="stat__label">@t('about.stat_disciplines_label')</span></div>
            </div>
            <div class="caps u-mt-8">
                <article class="cap r"><span class="cap__no">dev</span><h3 class="cap__title">@t('about.cap_dev_title')</h3><p class="cap__desc">@t('about.cap_dev_desc')</p></article>
                <article class="cap r r--d1"><span class="cap__no">photo</span><h3 class="cap__title">@t('about.cap_photo_title')</h3><p class="cap__desc">@t('about.cap_photo_desc')</p></article>
                <article class="cap r r--d2"><span class="cap__no">explore</span><h3 class="cap__title">@t('about.cap_explore_title')</h3><p class="cap__desc">@t('about.cap_explore_desc')</p></article>
            </div>

    </section>

        <section class="section" aria-labelledby="cv-h">
        <div class="wrap">
            <article class="resume">
                <div class="sec-head"><span class="kicker r"><span class="kicker__index">/</span> @t('about.timeline_kicker')</span><h2 id="cv-h" class="r">@t('resume.experience_heading')</h2></div>

                <section class="resume__section" aria-label="@t('resume.experience_heading')">
                    <div class="xp">
                        <div class="xp__item">
                            <div class="xp__when">@t('resume.xp1_when')</div>
                            <div>
                                <div class="xp__role">@t('resume.xp1_role')</div>
                                <div class="xp__org">@t('resume.xp1_org')</div>
                                <ul class="xp__points"><li>@t('resume.xp1_point1')</li><li>@t('resume.xp1_point2')</li></ul>
                            </div>
                        </div>
                        <div class="xp__item">
                            <div class="xp__when">@t('resume.xp2_when')</div>
                            <div>
                                <div class="xp__role">@t('resume.xp2_role')</div>
                                <div class="xp__org">@t('resume.xp2_org')</div>
                                <ul class="xp__points"><li>@t('resume.xp2_point1')</li></ul>
                            </div>
                        </div>
                        <div class="xp__item">
                            <div class="xp__when">@t('resume.xp3_when')</div>
                            <div>
                                <div class="xp__role">@t('resume.xp3_role')</div>
                                <div class="xp__org">@t('resume.xp3_org')</div>
                                <ul class="xp__points"><li>@t('resume.xp3_point1')</li></ul>
                            </div>
                        </div>
                        <div class="xp__item">
                            <div class="xp__when">@t('resume.xp4_when')</div>
                            <div>
                                <div class="xp__role">@t('resume.xp4_role')</div>
                                <div class="xp__org">@t('resume.xp4_org')</div>
                                <ul class="xp__points"><li>@t('resume.xp4_point1')</li></ul>
                            </div>
                        </div>
                        <div class="xp__item">
                            <div class="xp__when">@t('resume.xpof_when')</div>
                            <div>
                                <div class="xp__role">@t('resume.xpof_role')</div>
                                <div class="xp__org">@t('resume.xpof_org')</div>
                                <ul class="xp__points"><li>@t('resume.xpof_point1')</li></ul>
                            </div>
                        </div>
                        <div class="xp__item">
                            <div class="xp__when">@t('resume.xp5_when')</div>
                            <div>
                                <div class="xp__role">@t('resume.xp5_role')</div>
                                <div class="xp__org">@t('resume.xp5_org')</div>
                                <ul class="xp__points"><li>@t('resume.xp5_point1')</li><li>@t('resume.xp5_point2')</li></ul>
                            </div>
                        </div>
                        <div class="xp__item">
                            <div class="xp__when">@t('resume.xp6_when')</div>
                            <div>
                                <div class="xp__role">@t('resume.xp6_role')</div>
                                <div class="xp__org">@t('resume.xp6_org')</div>
                                <ul class="xp__points"><li>@t('resume.xp6_point1')</li></ul>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="resume__section" aria-labelledby="sk-h">
                    <h2 id="sk-h">@t('resume.skills_heading')</h2>
                    <figure class="radar" role="img" aria-label="@t('resume.radar_label')">
                        <svg viewBox="0 0 320 300">
                            <polygon class="radar__grid" points="160,30 283.6,119.8 236.4,265.2 83.6,265.2 36.4,119.8"></polygon>
                            <polygon class="radar__grid" points="160,95 221.85,139.9 198.2,212.6 121.8,212.6 98.15,139.9" opacity="0.6"></polygon>
                            <line class="radar__axis" x1="160" y1="160" x2="160" y2="30"></line>
                            <line class="radar__axis" x1="160" y1="160" x2="283.6" y2="119.8"></line>
                            <line class="radar__axis" x1="160" y1="160" x2="236.4" y2="265.2"></line>
                            <line class="radar__axis" x1="160" y1="160" x2="83.6" y2="265.2"></line>
                            <line class="radar__axis" x1="160" y1="160" x2="36.4" y2="119.8"></line>
                            <polygon class="radar__shape" points="160,36.5 261.4,127.1 219.6,242 95,249.4 48.7,123.8"></polygon>
                            <text class="radar__label" x="160" y="20" text-anchor="middle">@t('resume.radar_backend')</text>
                            <text class="radar__label" x="292" y="118" text-anchor="start">@t('resume.radar_frontend')</text>
                            <text class="radar__label" x="250" y="284" text-anchor="middle">@t('resume.radar_infra')</text>
                            <text class="radar__label" x="70" y="284" text-anchor="middle">@t('resume.radar_security')</text>
                            <text class="radar__label" x="28" y="118" text-anchor="end">@t('resume.radar_quality')</text>
                        </svg>
                    </figure>
                    <div class="resume__skills">
                        <div class="skill-group"><h3>@t('resume.skill_backend_heading')</h3><p>@t('resume.skill_backend_text')</p></div>
                        <div class="skill-group"><h3>@t('resume.skill_frontend_heading')</h3><p>@t('resume.skill_frontend_text')</p></div>
                        <div class="skill-group"><h3>@t('resume.skill_infra_heading')</h3><p>@t('resume.skill_infra_text')</p></div>
                        <div class="skill-group"><h3>@t('resume.skill_security_heading')</h3><p>@t('resume.skill_security_text')</p></div>
                        <div class="skill-group"><h3>@t('resume.skill_cms_heading')</h3><p>@t('resume.skill_cms_text')</p></div>
                        <div class="skill-group"><h3>@t('resume.skill_quality_heading')</h3><p>@t('resume.skill_quality_text')</p></div>
                    </div>
                </section>

                <section class="resume__section" aria-labelledby="le-h">
                    <h2 id="le-h">@t('resume.langedu_heading')</h2>
                    <div class="resume__cols">
                        <div>
                            <div class="resume__row"><b>@t('resume.lang_french')</b><span>@t('resume.lang_french_level')</span></div>
                            <div class="resume__row"><b>@t('resume.lang_english')</b><span>@t('resume.lang_english_level')</span></div>
                            <div class="resume__row"><b>@t('resume.lang_dutch_german')</b><span>@t('resume.lang_dutch_german_level')</span></div>
                        </div>
                        <div>
                            <div class="resume__row"><b>@t('resume.edu1_title')</b><span>@t('resume.edu1_detail')</span></div>
                            <div class="resume__row"><b>@t('resume.edu2_title')</b><span>@t('resume.edu2_detail')</span></div>
                        </div>
                    </div>
                </section>
            </article>
        </div>
    </section>

        <section class="section section--alt" aria-labelledby="pf-h">

            <div class="sec-head"><span class="kicker r"><span class="kicker__index">/</span> @t('about.proof_kicker')</span><h2 id="pf-h" class="r">@t('about.proof_heading')</h2></div>
            <div class="caps">
                <article class="cap r">
                    <h3 class="cap__title">@t('about.certs_heading')</h3>
                    <ul class="cap__list"><li>@t('about.cert_english')</li><li>@t('about.cert_digital')</li><li>@t('about.cert_openclassrooms')</li></ul>
                    <p class="fineprint">@t('about.certs_note')</p>
                </article>
                <article class="cap r r--d1">
                    <h3 class="cap__title">@t('about.pubs_heading')</h3>
                    <ul class="cap__list"><li>@t('about.pub_1')</li><li>@t('about.pub_2')</li><li>@t('about.pub_3')</li></ul>
                </article>
                <article class="cap r r--d2">
                    <h3 class="cap__title">@t('about.volunteer_heading')</h3>
                    <ul class="cap__list"><li>@t('about.vol_prestashop')</li><li>@t('about.vol_ambassador')</li><li>@t('about.vol_starcitizen')</li></ul>
                </article>
            </div>

    </section>

        <section class="section section--prose" id="now" aria-labelledby="now-h">

            <div class="prose r">
                <h2 id="now-h">@t('about.now_heading')</h2>
                <p class="text-tertiary u-mono-xs u-track-wide">@t('about.now_updated')</p>
                <ul>
                    <li>@t('about.now_item_1')</li>
                    <li>@t('about.now_item_2')</li>
                    <li>@t('about.now_item_3')</li>
                    <li>@t('about.now_item_4')</li>
                </ul>
                <p>@t('about.now_outro_before') <a class="link" href="@route('contact')">@t('about.now_outro_link')</a>@t('about.now_outro_after')</p>
            </div>

    </section>

    @include('theme.partials.testimonials')
@endsection
