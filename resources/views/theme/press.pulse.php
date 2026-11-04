@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index">/</span> @t('press.kicker')</span>
            <h1 class="hero__h1 r r--d1">@t('press.h1')</h1>
            <p class="hero__lead r r--d2">@t('press.intro')</p>
        </div>
    </section>

    <section class="section" aria-labelledby="press-guide-h">
        <div class="sec-head">
            <h2 id="press-guide-h" class="r">@t('press.guidelines_heading')</h2>
            <p class="r">@t('press.guidelines_intro')</p>
        </div>
        <div class="press-guide r">
            <div class="press-guide__head">
                <span class="press-guide__col-head">@t('press.g_use')</span>
                <span class="press-guide__col-head">@t('press.g_avoid')</span>
            </div>
            <div class="press-guide__row">
                <h3 class="press-guide__label">@t('press.g_name_label')</h3>
                <p class="press-guide__use">@t('press.g_name_use')</p>
                <p class="press-guide__avoid">@t('press.g_name_avoid')</p>
            </div>
            <div class="press-guide__row">
                <h3 class="press-guide__label">@t('press.g_desc_label')</h3>
                <p class="press-guide__use">@t('press.g_desc_use')</p>
                <p class="press-guide__avoid">@t('press.g_desc_avoid')</p>
            </div>
            <div class="press-guide__row">
                <h3 class="press-guide__label">@t('press.g_disc_label')</h3>
                <p class="press-guide__use">@t('press.g_disc_use')</p>
                <p class="press-guide__avoid">@t('press.g_disc_avoid')</p>
            </div>
            <div class="press-guide__row">
                <h3 class="press-guide__label">@t('press.g_tone_label')</h3>
                <p class="press-guide__use">@t('press.g_tone_use')</p>
                <p class="press-guide__avoid">@t('press.g_tone_avoid')</p>
            </div>
        </div>
    </section>

    <section class="section section--alt" aria-labelledby="press-bio-h">
        <div class="sec-head">
            <h2 id="press-bio-h" class="r">@t('press.bio_heading')</h2>
            <p class="r">@t('press.bio_intro')</p>
        </div>
        <div class="bio-kit r">
            <div class="code-block bio-block">
                <div class="code-block__bar"><span class="code-block__name">@t('press.bio_short_label')</span><button class="code-block__copy" type="button" data-code-copy>@t('press.copy')</button></div>
                <pre><code>@t('press.bio_short')</code></pre>
            </div>
            <div class="code-block bio-block">
                <div class="code-block__bar"><span class="code-block__name">@t('press.bio_long_label')</span><button class="code-block__copy" type="button" data-code-copy>@t('press.copy')</button></div>
                <pre><code>@t('press.bio_long')</code></pre>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="press-facts-h">
        <div class="sec-head">
            <h2 id="press-facts-h" class="r">@t('press.facts_heading')</h2>
            <p class="r">@t('press.facts_intro')</p>
        </div>
        <dl class="fact-sheet r">
            <div class="fact-sheet__row">
                <dt>@t('press.f_entity_label')</dt>
                <dd>@t('press.f_entity_value')</dd>
            </div>
            <div class="fact-sheet__row">
                <dt>@t('press.f_bce_label')</dt>
                <dd>0713.634.146</dd>
            </div>
            <div class="fact-sheet__row">
                <dt>@t('press.f_address_label')</dt>
                <dd>@t('press.f_address_value')</dd>
            </div>
            <div class="fact-sheet__row">
                <dt>@t('press.f_contact_label')</dt>
                <dd><a class="cloak-mail" data-u="contact" data-d="lennyobez.com" href="{!! $contact['mailHref'] !!}">{!! $contact['mailText'] !!}</a></dd>
            </div>
            <div class="fact-sheet__row">
                <dt>@t('press.f_langs_label')</dt>
                <dd>@t('press.f_langs_value')</dd>
            </div>
            <div class="fact-sheet__row">
                <dt>@t('press.g_disc_label')</dt>
                <dd>@t('press.g_disc_use')</dd>
            </div>
        </dl>
    </section>

    <section class="section section--alt" aria-labelledby="press-mentions-h">
        <div class="sec-head"><h2 id="press-mentions-h" class="r">@t('press.mentions_heading')</h2><p class="r">@t('press.mentions_intro')</p></div>
        <ul class="media-list r">
            <li class="media-card">
                <a class="media-card__link" href="https://www.funradio.fr/evenements/bruno-dans-la-radio-du-09-octobre-2020-7800894599" target="_blank" rel="noopener">
                    <span class="media-card__thumb media-card__thumb--img">
                        <picture>
                            <source srcset="/assets/images/press/funradio.avif" type="image/avif">
                            <source srcset="/assets/images/press/funradio.webp" type="image/webp">
                            <img src="/assets/images/press/funradio.jpg" alt="@t('press.m_funradio_alt')" width="640" height="336" loading="lazy" decoding="async">
                        </picture>
                    </span>
                    <span class="media-card__body">
                        <span class="media-card__title">@t('press.m_funradio_title')</span>
                        <span class="media-card__badges">
                            <span class="badge badge--source">@t('press.m_funradio_publisher')</span>
                            <span class="badge badge--type">@t('press.m_funradio_type')</span>
                            <span class="badge badge--date">@t('press.m_funradio_date')</span>
                        </span>
                        <span class="media-card__desc">@t('press.m_funradio_desc')</span>
                    </span>
                </a>
            </li>
            <li class="media-card">
                <a class="media-card__link" href="https://www.sudinfo.be/id257502/article/2020-09-29/lenny-le-spiderman-amaytois-veut-sauter-dune-tour-batta-lautre-et-se-fait" target="_blank" rel="noopener">
                    <span class="media-card__thumb media-card__thumb--img">
                        <picture>
                            <source srcset="/assets/images/press/sudinfo-batta.avif" type="image/avif">
                            <source srcset="/assets/images/press/sudinfo-batta.webp" type="image/webp">
                            <img src="/assets/images/press/sudinfo-batta.jpg" alt="@t('press.m_batta_alt')" width="640" height="336" loading="lazy" decoding="async">
                        </picture>
                    </span>
                    <span class="media-card__body">
                        <span class="media-card__title">@t('press.m_batta_title')</span>
                        <span class="media-card__badges">
                            <span class="badge badge--source">@t('press.m_batta_publisher')</span>
                            <span class="badge badge--type">@t('press.m_batta_type')</span>
                            <span class="badge badge--date">@t('press.m_batta_date')</span>
                        </span>
                        <span class="media-card__desc">@t('press.m_batta_desc')</span>
                    </span>
                </a>
            </li>
            <li class="media-card">
                <a class="media-card__link" href="https://www.lavenir.net/regions/huy-waremme/huy/2020/07/21/en-images-lenny-a-escalade-la-collegiale-de-huy-4AE4R52L45F3VD6MSTF6KI5MHQ/" target="_blank" rel="noopener">
                    <span class="media-card__thumb media-card__thumb--img">
                        <picture>
                            <source srcset="/assets/images/press/lavenir.avif" type="image/avif">
                            <source srcset="/assets/images/press/lavenir.webp" type="image/webp">
                            <img src="/assets/images/press/lavenir.jpg" alt="@t('press.m_lavenir_alt')" width="640" height="336" loading="lazy" decoding="async">
                        </picture>
                    </span>
                    <span class="media-card__body">
                        <span class="media-card__title">@t('press.m_lavenir_title')</span>
                        <span class="media-card__badges">
                            <span class="badge badge--source">@t('press.m_lavenir_publisher')</span>
                            <span class="badge badge--type">@t('press.m_lavenir_type')</span>
                            <span class="badge badge--date">@t('press.m_lavenir_date')</span>
                        </span>
                        <span class="media-card__desc">@t('press.m_lavenir_desc')</span>
                    </span>
                </a>
            </li>
            <li class="media-card">
                <a class="media-card__link" href="https://www.sudinfo.be/id224358/article/2020-07-20/une-ascension-un-peu-folle-huy-lenny-le-spiderman-amaytois-gravit-la-collegiale" target="_blank" rel="noopener">
                    <span class="media-card__thumb media-card__thumb--img">
                        <picture>
                            <source srcset="/assets/images/press/sudinfo-collegiale.avif" type="image/avif">
                            <source srcset="/assets/images/press/sudinfo-collegiale.webp" type="image/webp">
                            <img src="/assets/images/press/sudinfo-collegiale.jpg" alt="@t('press.m_sudinfo_alt')" width="640" height="336" loading="lazy" decoding="async">
                        </picture>
                    </span>
                    <span class="media-card__body">
                        <span class="media-card__title">@t('press.m_sudinfo_title')</span>
                        <span class="media-card__badges">
                            <span class="badge badge--source">@t('press.m_sudinfo_publisher')</span>
                            <span class="badge badge--type">@t('press.m_sudinfo_type')</span>
                            <span class="badge badge--date">@t('press.m_sudinfo_date')</span>
                        </span>
                        <span class="media-card__desc">@t('press.m_sudinfo_desc')</span>
                    </span>
                </a>
            </li>
        </ul>
    </section>

    <section class="section" aria-labelledby="press-logos-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index">/</span> @t('press.logos_heading')</span>
            <h2 id="press-logos-h" class="r">@t('press.mark_heading')</h2>
            <p class="r">@t('press.mark_explain')</p>
        </div>
        <p class="r">@t('press.logos_intro')</p>
        <div class="logo-kit r">
            <figure class="logo-kit__item logo-kit__item--primary">
                <picture><source type="image/avif" srcset="/assets/images/brand/press/lo-combined.avif"><source type="image/webp" srcset="/assets/images/brand/press/lo-combined.webp"><img class="logo-kit__img" src="/assets/images/brand/press/lo-combined.jpg" alt="@t('press.logo_combined')" width="180" height="180" loading="lazy" decoding="async"></picture>
                <figcaption class="logo-kit__cap">@t('press.logo_combined') <span class="logo-kit__note">@t('press.logo_combined_note')</span></figcaption>
                <div class="logo-kit__dl">
                    <a href="/assets/images/brand/press/lo-combined.svg" download>@t('press.dl_svg')</a>
                    <a href="/assets/images/brand/press/lo-combined.png" download>@t('press.dl_png')</a>
                    <a href="/assets/images/brand/press/lo-combined.jpg" download>@t('press.dl_jpg')</a>
                    <a href="/assets/images/brand/press/lo-combined-transparent.svg" download>@t('press.dl_svg_transparent')</a>
                </div>
            </figure>
            <figure class="logo-kit__item">
                <picture><source type="image/avif" srcset="/assets/images/brand/press/lo-development.avif"><source type="image/webp" srcset="/assets/images/brand/press/lo-development.webp"><img class="logo-kit__img" src="/assets/images/brand/press/lo-development.jpg" alt="@t('press.logo_dev')" width="180" height="180" loading="lazy" decoding="async"></picture>
                <figcaption class="logo-kit__cap">@t('press.logo_dev')</figcaption>
                <div class="logo-kit__dl">
                    <a href="/assets/images/brand/press/lo-development.svg" download>@t('press.dl_svg')</a>
                    <a href="/assets/images/brand/press/lo-development.png" download>@t('press.dl_png')</a>
                    <a href="/assets/images/brand/press/lo-development.jpg" download>@t('press.dl_jpg')</a>
                    <a href="/assets/images/brand/press/lo-development-transparent.svg" download>@t('press.dl_svg_transparent')</a>
                </div>
            </figure>
            <figure class="logo-kit__item">
                <picture><source type="image/avif" srcset="/assets/images/brand/press/lo-photography.avif"><source type="image/webp" srcset="/assets/images/brand/press/lo-photography.webp"><img class="logo-kit__img" src="/assets/images/brand/press/lo-photography.jpg" alt="@t('press.logo_photo')" width="180" height="180" loading="lazy" decoding="async"></picture>
                <figcaption class="logo-kit__cap">@t('press.logo_photo')</figcaption>
                <div class="logo-kit__dl">
                    <a href="/assets/images/brand/press/lo-photography.svg" download>@t('press.dl_svg')</a>
                    <a href="/assets/images/brand/press/lo-photography.png" download>@t('press.dl_png')</a>
                    <a href="/assets/images/brand/press/lo-photography.jpg" download>@t('press.dl_jpg')</a>
                    <a href="/assets/images/brand/press/lo-photography-transparent.svg" download>@t('press.dl_svg_transparent')</a>
                </div>
            </figure>
            <figure class="logo-kit__item">
                <picture><source type="image/avif" srcset="/assets/images/brand/press/lo-explore.avif"><source type="image/webp" srcset="/assets/images/brand/press/lo-explore.webp"><img class="logo-kit__img" src="/assets/images/brand/press/lo-explore.jpg" alt="@t('press.logo_explore')" width="180" height="180" loading="lazy" decoding="async"></picture>
                <figcaption class="logo-kit__cap">@t('press.logo_explore')</figcaption>
                <div class="logo-kit__dl">
                    <a href="/assets/images/brand/press/lo-explore.svg" download>@t('press.dl_svg')</a>
                    <a href="/assets/images/brand/press/lo-explore.png" download>@t('press.dl_png')</a>
                    <a href="/assets/images/brand/press/lo-explore.jpg" download>@t('press.dl_jpg')</a>
                    <a href="/assets/images/brand/press/lo-explore-transparent.svg" download>@t('press.dl_svg_transparent')</a>
                </div>
            </figure>
        </div>
        <section class="brand-usage r" aria-labelledby="brand-usage-h">
            <h3 id="brand-usage-h" class="brand-usage__title">@t('press.clearspace_label')</h3>
            <p class="brand-usage__lead">@t('press.clearspace')</p>
            <div class="brand-usage__cols">
                <div class="brand-usage__col">
                    <h4 class="brand-usage__col-head brand-usage__col-head--do">@t('press.usage_do_head')</h4>
                    <ul class="brand-usage__list brand-usage__list--do">
                        <li>@t('press.usage_do1')</li>
                        <li>@t('press.usage_do2')</li>
                    </ul>
                </div>
                <div class="brand-usage__col">
                    <h4 class="brand-usage__col-head brand-usage__col-head--dont">@t('press.usage_dont_head')</h4>
                    <ul class="brand-usage__list brand-usage__list--dont">
                        <li>@t('press.usage_dont1')</li>
                        <li>@t('press.usage_dont2')</li>
                        <li>@t('press.usage_dont3')</li>
                    </ul>
                </div>
            </div>
        </section>
        <div class="u-mt-8 r"><a class="btn btn--primary" href="@route('contact')">@t('press.contact_cta') <span class="btn__arrow">&#8594;</span></a></div>
    </section>
@endsection
