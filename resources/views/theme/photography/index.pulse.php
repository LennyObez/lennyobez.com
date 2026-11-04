@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap hero__grid">
            <div>
                <span class="kicker r r--eager"><span class="kicker__index kicker__index--auto"></span> @t('navigation.photography')</span>
                <h1 class="hero__h1 r r--eager r--d1">@t('seo.h1_photography')</h1>
                <p class="hero__lead r r--eager r--d2">@t('photography.index_hero_lead')</p>
                <div class="hero__actions r r--d3">
                    <a class="btn btn--primary" href="@route('photography/galleries')">@t('photography.index_cta_galleries') <span class="btn__arrow">&#8594;</span></a>
                    <a class="btn btn--secondary" href="@route('photography/quote')">@t('photography.index_cta_book')</a>
                </div>
            </div>
            <aside class="hero__media" aria-label="@t('photography.index_hero_aria')">
                <picture>
                    <source type="image/avif" srcset="/assets/images/photography/overview-500.avif 500w, /assets/images/photography/overview-1000.avif 1000w" sizes="(max-width: 920px) 100vw, 40vw">
                    <source type="image/webp" srcset="/assets/images/photography/overview-500.webp 500w, /assets/images/photography/overview-1000.webp 1000w" sizes="(max-width: 920px) 100vw, 40vw">
                    <img class="hero__media-img hero__media-img--zoom-in" src="/assets/images/photography/overview-1000.jpg" alt="@t('photography.overview_alt')" width="1000" height="1250" loading="eager" fetchpriority="high" decoding="async">
                </picture>
            </aside>
        </div>
    </section>

    <div class="exif-ticker" aria-hidden="true">
        <div class="exif-ticker__track">
            <span class="exif-ticker__item"><b>Sony α7 III</b> &middot; 85mm &middot; &fnof;1.8 &middot; 1/200 &middot; ISO 200</span>
            <span class="exif-ticker__item"><b>50mm</b> &middot; &fnof;1.4 &middot; 1/160 &middot; ISO 100 &middot; natural light</span>
            <span class="exif-ticker__item"><b>Canon EOS 550D</b> &middot; 35mm &middot; &fnof;2.8 &middot; 1/250</span>
            <span class="exif-ticker__item"><b>135mm</b> &middot; &fnof;2 &middot; 1/320 &middot; ISO 200 &middot; studio</span>
            <span class="exif-ticker__item"><b>DJI Air 3</b> &middot; 24mm &middot; &fnof;2.8 &middot; aerial</span>
            <span class="exif-ticker__item"><b>90mm</b> &middot; &fnof;11 &middot; 1/160 &middot; ISO 100 &middot; product</span>
            <span class="exif-ticker__item"><b>Sony α7 III</b> &middot; 85mm &middot; &fnof;1.8 &middot; 1/200 &middot; ISO 200</span>
            <span class="exif-ticker__item"><b>50mm</b> &middot; &fnof;1.4 &middot; 1/160 &middot; ISO 100 &middot; natural light</span>
            <span class="exif-ticker__item"><b>Canon EOS 550D</b> &middot; 35mm &middot; &fnof;2.8 &middot; 1/250</span>
            <span class="exif-ticker__item"><b>135mm</b> &middot; &fnof;2 &middot; 1/320 &middot; ISO 200 &middot; studio</span>
            <span class="exif-ticker__item"><b>DJI Air 3</b> &middot; 24mm &middot; &fnof;2.8 &middot; aerial</span>
            <span class="exif-ticker__item"><b>90mm</b> &middot; &fnof;11 &middot; 1/160 &middot; ISO 100 &middot; product</span>
        </div>
    </div>

    <section class="section" id="galleries" aria-labelledby="g-h">

            <div class="sec-head">
                <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('photography.index_genres_kicker')</span>
                <h2 id="g-h" class="r">@t('photography.index_genres_title')</h2>
                <p class="r">@t('photography.index_genres_lead')</p>
            </div>
            <div class="genres">
                <a class="genre r" href="@route('photography/galleries')"><span class="genre__img"><picture><source type="image/avif" srcset="/assets/images/photography/genres/aerial.avif"><source type="image/webp" srcset="/assets/images/photography/genres/aerial.webp"><img src="/assets/images/photography/genres/aerial.jpg" alt="@t('photography.index_genre_aerial_img_alt')" width="640" height="800" loading="lazy" decoding="async"></picture></span><span class="genre__label"><span class="genre__name">@t('photography.index_genre_aerial')</span><span class="genre__count">@t('photography.index_frames', ['count' => '18'])</span></span></a>
                <a class="genre r r--d1" href="@route('photography/galleries')"><span class="genre__img"><picture><source type="image/avif" srcset="/assets/images/photography/genres/animals.avif"><source type="image/webp" srcset="/assets/images/photography/genres/animals.webp"><img src="/assets/images/photography/genres/animals.jpg" alt="@t('photography.index_genre_animals_img_alt')" width="640" height="800" loading="lazy" decoding="async"></picture></span><span class="genre__label"><span class="genre__name">@t('photography.index_genre_animals')</span><span class="genre__count">@t('photography.index_frames', ['count' => '21'])</span></span></a>
                <a class="genre r r--d2" href="@route('photography/galleries')"><span class="genre__img"><picture><source type="image/avif" srcset="/assets/images/photography/genres/automobile.avif"><source type="image/webp" srcset="/assets/images/photography/genres/automobile.webp"><img src="/assets/images/photography/genres/automobile.jpg" alt="@t('photography.index_genre_automobile_img_alt')" width="640" height="800" loading="lazy" decoding="async"></picture></span><span class="genre__label"><span class="genre__name">@t('photography.index_genre_automobile')</span><span class="genre__count">@t('photography.index_frames', ['count' => '29'])</span></span></a>
                <a class="genre r" href="@route('photography/galleries')"><span class="genre__img"><picture><source type="image/avif" srcset="/assets/images/photography/genres/corporate.avif"><source type="image/webp" srcset="/assets/images/photography/genres/corporate.webp"><img src="/assets/images/photography/genres/corporate.jpg" alt="@t('photography.index_genre_corporate_img_alt')" width="640" height="800" loading="lazy" decoding="async"></picture></span><span class="genre__label"><span class="genre__name">@t('photography.index_genre_corporate')</span><span class="genre__count">@t('photography.index_frames', ['count' => '36'])</span></span></a>
                <a class="genre r r--d1" href="@route('photography/galleries')"><span class="genre__img"></span><span class="genre__label"><span class="genre__name">@t('photography.index_genre_events')</span><span class="genre__count">@t('photography.index_frames', ['count' => '52'])</span></span></a>
                <a class="genre r r--d2" href="@route('photography/galleries')"><span class="genre__img"></span><span class="genre__label"><span class="genre__name">@t('photography.index_genre_realestate')</span><span class="genre__count">@t('photography.index_frames', ['count' => '24'])</span></span></a>
                <a class="genre r" href="@route('photography/galleries')"><span class="genre__img"><picture><source type="image/avif" srcset="/assets/images/photography/genres/portrait.avif"><source type="image/webp" srcset="/assets/images/photography/genres/portrait.webp"><img src="/assets/images/photography/genres/portrait.jpg" alt="@t('photography.index_genre_portrait_img_alt')" width="640" height="800" loading="lazy" decoding="async"></picture></span><span class="genre__label"><span class="genre__name">@t('photography.index_genre_portrait')</span><span class="genre__count">@t('photography.index_frames', ['count' => '48'])</span></span></a>
                <a class="genre r r--d1" href="@route('photography/galleries')"><span class="genre__img"></span><span class="genre__label"><span class="genre__name">@t('photography.index_genre_product')</span><span class="genre__count">@t('photography.index_frames', ['count' => '41'])</span></span></a>
                <a class="genre r r--d2" href="@route('photography/galleries')"><span class="genre__img"></span><span class="genre__label"><span class="genre__name">@t('photography.index_genre_reportage')</span><span class="genre__count">@t('photography.index_frames', ['count' => '63'])</span></span></a>
            </div>

    </section>

    <section class="section" id="process" aria-labelledby="p-h">

            <div class="sec-head">
                <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('photography.index_process_kicker')</span>
                <h2 id="p-h" class="r">@t('photography.index_process_title')</h2>
                <p class="r">@t('photography.index_process_lead')</p>
            </div>
            <ol class="proc proc--6 r">
                <li class="proc__step"><span class="proc__no">01</span><span class="proc__name">@t('photography.index_step_briefing_name')</span><span class="proc__desc">@t('photography.index_step_briefing_desc')</span></li>
                <li class="proc__step"><span class="proc__no">02</span><span class="proc__name">@t('photography.index_step_scouting_name')</span><span class="proc__desc">@t('photography.index_step_scouting_desc')</span></li>
                <li class="proc__step"><span class="proc__no">03</span><span class="proc__name">@t('photography.index_step_shooting_name')</span><span class="proc__desc">@t('photography.index_step_shooting_desc')</span></li>
                <li class="proc__step"><span class="proc__no">04</span><span class="proc__name">@t('photography.index_step_selection_name')</span><span class="proc__desc">@t('photography.index_step_selection_desc')</span></li>
                <li class="proc__step"><span class="proc__no">05</span><span class="proc__name">@t('photography.index_step_retouching_name')</span><span class="proc__desc">@t('photography.index_step_retouching_desc')</span></li>
                <li class="proc__step"><span class="proc__no">06</span><span class="proc__name">@t('photography.index_step_delivery_name')</span><span class="proc__desc">@t('photography.index_step_delivery_desc')</span></li>
            </ol>

    </section>

    <section class="section" id="deeper" aria-labelledby="photography-deeper-h">

            <div class="sec-head">
                <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('photography.index_deeper_kicker')</span>
                <h2 id="photography-deeper-h" class="r">@t('photography.index_deeper_title')</h2>
            </div>
            <div class="hub-path" data-section="photography">
                <div class="hub-path__line" aria-hidden="true"></div>
                <div class="hub-path__steps">
                    <div class="hub-path__step"><span class="hub-path__node">1</span><p>@t('photography.hub_step1')</p><a class="hub-path__skip" href="@route('photography/quote')"><span class="hub-path__skip-label">@t('photography.hub_skip')</span><span class="hub__arrow">&rarr;</span></a></div>
                    <div class="hub-path__step"><span class="hub-path__node">2</span><p>@t('photography.hub_step2')</p>
                        <div class="hub-path__ramps">
                            <a class="hub-path__ramp" href="@route('photography/galleries')"><span class="hub-path__thumb" aria-hidden="true"><svg class="hub-path__svg" viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" role="img" aria-hidden="true"><rect class="pv-chrome" x="0" y="0" width="160" height="17"/><rect class="pv-tab" x="5" y="3" width="72" height="14" rx="3"/><svg class="pv-favicon" x="10" y="6.5" width="7" height="7" viewBox="0 0 32 32"><rect class="pv-fav-tile" width="32" height="32" rx="7"/><circle class="pv-fav-ring" cx="19" cy="15.5" r="4.9"/><circle class="pv-fav-spin" cx="19" cy="15.5" r="4.9"/><path class="pv-fav-l" d="M7 9H10.5V18.5H15V22H7Z"/></svg><text class="pv-tabtitle" x="20" y="10.2" dominant-baseline="central">@t('navigation.gallery')</text><line class="pv-ctrl" x1="130" y1="10" x2="135" y2="10"/><rect class="pv-ctrl" x="139" y="7.2" width="5.4" height="5.4" rx="1" fill="none"/><path class="pv-ctrl" d="M148 7.3 L153 12.3 M153 7.3 L148 12.3"/><line class="pv-sep" x1="0" y1="17" x2="160" y2="17"/><g class="pv-body"><rect class="pv-h" x="12" y="24" width="34" height="4.5" rx="2"/><rect class="pv-ghost" x="118" y="23" width="30" height="6.5" rx="3.25"/><rect class="pv-card" x="12" y="35" width="65" height="47" rx="3"/><rect class="pv-thumb" x="16" y="39" width="57" height="18" rx="2"/><circle class="pv-live" cx="67" cy="45.1" r="2.1"/><rect class="pv-strong" x="16" y="61" width="44" height="3.2" rx="1.6"/><rect class="pv-chip2" x="16" y="69" width="17" height="6" rx="3"/><rect class="pv-chip2" x="36" y="69" width="22" height="6" rx="3"/><rect class="pv-card" x="83" y="35" width="65" height="47" rx="3"/><rect class="pv-thumb" x="87" y="39" width="57" height="18" rx="2"/><circle class="pv-live" cx="138" cy="45.1" r="2.1"/><rect class="pv-strong" x="87" y="61" width="38" height="3.2" rx="1.6"/><rect class="pv-chip2" x="87" y="69" width="19" height="6" rx="3"/><rect class="pv-chip2" x="109" y="69" width="15" height="6" rx="3"/></g></svg></span><span class="hub-path__rbody"><span class="hub-path__rname">@t('navigation.gallery')</span><small>@t('navigation.sub_galleries')</small></span></a>
                            <a class="hub-path__ramp" href="@route('photography/behind-the-scenes')"><span class="hub-path__thumb" aria-hidden="true"><svg class="hub-path__svg" viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" role="img" aria-hidden="true"><rect class="pv-chrome" x="0" y="0" width="160" height="17"/><rect class="pv-tab" x="5" y="3" width="72" height="14" rx="3"/><svg class="pv-favicon" x="10" y="6.5" width="7" height="7" viewBox="0 0 32 32"><rect class="pv-fav-tile" width="32" height="32" rx="7"/><circle class="pv-fav-ring" cx="19" cy="15.5" r="4.9"/><circle class="pv-fav-spin" cx="19" cy="15.5" r="4.9"/><path class="pv-fav-l" d="M7 9H10.5V18.5H15V22H7Z"/></svg><text class="pv-tabtitle" x="20" y="10.2" dominant-baseline="central">@t('navigation.behind_the_scenes')</text><line class="pv-ctrl" x1="130" y1="10" x2="135" y2="10"/><rect class="pv-ctrl" x="139" y="7.2" width="5.4" height="5.4" rx="1" fill="none"/><path class="pv-ctrl" d="M148 7.3 L153 12.3 M153 7.3 L148 12.3"/><line class="pv-sep" x1="0" y1="17" x2="160" y2="17"/><g class="pv-body"><rect class="pv-ico" x="14" y="24" width="13" height="13" rx="2.5"/><rect class="pv-mut" x="33" y="26" width="30" height="3" rx="1.5"/><rect class="pv-val" x="33" y="32" width="54" height="3.4" rx="1.7"/><rect class="pv-ghost" x="120" y="27" width="26" height="6" rx="3"/><rect class="pv-ico" x="14" y="44" width="13" height="13" rx="2.5"/><rect class="pv-mut" x="33" y="46" width="30" height="3" rx="1.5"/><rect class="pv-val" x="33" y="52" width="54" height="3.4" rx="1.7"/><rect class="pv-ghost" x="120" y="47" width="26" height="6" rx="3"/><rect class="pv-ico" x="14" y="64" width="13" height="13" rx="2.5"/><rect class="pv-mut" x="33" y="66" width="30" height="3" rx="1.5"/><rect class="pv-val" x="33" y="72" width="54" height="3.4" rx="1.7"/><rect class="pv-ghost" x="120" y="67" width="26" height="6" rx="3"/></g></svg></span><span class="hub-path__rbody"><span class="hub-path__rname">@t('navigation.behind_the_scenes')</span><small>@t('navigation.sub_bts')</small></span></a>
                            <a class="hub-path__ramp" href="@route('photography/services')"><span class="hub-path__thumb" aria-hidden="true"><svg class="hub-path__svg" viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" role="img" aria-hidden="true"><rect class="pv-chrome" x="0" y="0" width="160" height="17"/><rect class="pv-tab" x="5" y="3" width="72" height="14" rx="3"/><svg class="pv-favicon" x="10" y="6.5" width="7" height="7" viewBox="0 0 32 32"><rect class="pv-fav-tile" width="32" height="32" rx="7"/><circle class="pv-fav-ring" cx="19" cy="15.5" r="4.9"/><circle class="pv-fav-spin" cx="19" cy="15.5" r="4.9"/><path class="pv-fav-l" d="M7 9H10.5V18.5H15V22H7Z"/></svg><text class="pv-tabtitle" x="20" y="10.2" dominant-baseline="central">@t('navigation.services')</text><line class="pv-ctrl" x1="130" y1="10" x2="135" y2="10"/><rect class="pv-ctrl" x="139" y="7.2" width="5.4" height="5.4" rx="1" fill="none"/><path class="pv-ctrl" d="M148 7.3 L153 12.3 M153 7.3 L148 12.3"/><line class="pv-sep" x1="0" y1="17" x2="160" y2="17"/><g class="pv-body"><rect class="pv-pill pv-pill--on" x="12" y="24" width="22" height="7" rx="3.5"/><rect class="pv-pill" x="38" y="24" width="28" height="7" rx="3.5"/><rect class="pv-pill" x="70" y="24" width="22" height="7" rx="3.5"/><rect class="pv-card pv-scard s1" x="12" y="37" width="66" height="20" rx="3"/><rect class="pv-acc" x="17" y="42" width="6" height="3.2" rx="1.6"/><rect class="pv-mut" x="17" y="49" width="42" height="2.6" rx="1.3"/><rect class="pv-card pv-scard s2" x="82" y="37" width="66" height="20" rx="3"/><rect class="pv-acc" x="87" y="42" width="6" height="3.2" rx="1.6"/><rect class="pv-mut" x="87" y="49" width="38" height="2.6" rx="1.3"/><rect class="pv-card pv-scard s3" x="12" y="61" width="66" height="20" rx="3"/><rect class="pv-acc" x="17" y="66" width="6" height="3.2" rx="1.6"/><rect class="pv-mut" x="17" y="73" width="46" height="2.6" rx="1.3"/><rect class="pv-card pv-scard s4" x="82" y="61" width="66" height="20" rx="3"/><rect class="pv-acc" x="87" y="66" width="6" height="3.2" rx="1.6"/><rect class="pv-mut" x="87" y="73" width="34" height="2.6" rx="1.3"/></g></svg></span><span class="hub-path__rbody"><span class="hub-path__rname">@t('navigation.services')</span><small>@t('navigation.sub_photo_services')</small></span></a>
                            <a class="hub-path__ramp" href="@route('photography/articles')"><span class="hub-path__thumb" aria-hidden="true"><svg class="hub-path__svg" viewBox="0 0 160 90" preserveAspectRatio="xMidYMid slice" role="img" aria-hidden="true"><rect class="pv-chrome" x="0" y="0" width="160" height="17"/><rect class="pv-tab" x="5" y="3" width="72" height="14" rx="3"/><svg class="pv-favicon" x="10" y="6.5" width="7" height="7" viewBox="0 0 32 32"><rect class="pv-fav-tile" width="32" height="32" rx="7"/><circle class="pv-fav-ring" cx="19" cy="15.5" r="4.9"/><circle class="pv-fav-spin" cx="19" cy="15.5" r="4.9"/><path class="pv-fav-l" d="M7 9H10.5V18.5H15V22H7Z"/></svg><text class="pv-tabtitle" x="20" y="10.2" dominant-baseline="central">@t('navigation.articles')</text><line class="pv-ctrl" x1="130" y1="10" x2="135" y2="10"/><rect class="pv-ctrl" x="139" y="7.2" width="5.4" height="5.4" rx="1" fill="none"/><path class="pv-ctrl" d="M148 7.3 L153 12.3 M153 7.3 L148 12.3"/><line class="pv-sep" x1="0" y1="17" x2="160" y2="17"/><g class="pv-body"><rect class="pv-ico" x="14" y="24" width="13" height="13" rx="2.5"/><rect class="pv-mut" x="33" y="26" width="30" height="3" rx="1.5"/><rect class="pv-val" x="33" y="32" width="54" height="3.4" rx="1.7"/><rect class="pv-ghost" x="120" y="27" width="26" height="6" rx="3"/><rect class="pv-ico" x="14" y="44" width="13" height="13" rx="2.5"/><rect class="pv-mut" x="33" y="46" width="30" height="3" rx="1.5"/><rect class="pv-val" x="33" y="52" width="54" height="3.4" rx="1.7"/><rect class="pv-ghost" x="120" y="47" width="26" height="6" rx="3"/><rect class="pv-ico" x="14" y="64" width="13" height="13" rx="2.5"/><rect class="pv-mut" x="33" y="66" width="30" height="3" rx="1.5"/><rect class="pv-val" x="33" y="72" width="54" height="3.4" rx="1.7"/><rect class="pv-ghost" x="120" y="67" width="26" height="6" rx="3"/></g></svg></span><span class="hub-path__rbody"><span class="hub-path__rname">@t('navigation.articles')</span><small>@t('navigation.sub_articles')</small></span></a>
                        </div>
                    </div>
                    <div class="hub-path__step hub-path__step--end">
                        <span class="hub-path__node hub-path__node--end">&rarr;</span>
                        <a class="hub-path__cta" href="@route('photography/quote')"><span class="hub-path__cta-grid" aria-hidden="true"></span><span class="hub-path__cta-glow" aria-hidden="true"></span><b>@t('photography.index_cta_book')</b><span>@t('photography.hub_cta_sub')</span><span class="hub__arrow">&rarr;</span></a>
                    </div>
                </div>
            </div>

    </section>
@endsection