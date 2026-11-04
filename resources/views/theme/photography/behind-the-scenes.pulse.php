@extends('theme.layouts.main')

@section('content')
<section class="hero">
    <div class="wrap">
        <span class="kicker r"><span class="kicker__index">/</span> @t('photography.bts_kicker')</span>
        <h1 class="hero__h1 r r--d1">@t('seo.h1_behind_the_scenes')</h1>
        <p class="hero__lead r r--d2">@t('photography.bts_lead')</p>
    </div>
</section>

<section class="section u-pt-0" aria-labelledby="pairs-h">

        <div class="sec-head"><span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('photography.bts_pairs_kicker')</span><h2 id="pairs-h" class="r">@t('photography.bts_pairs_h2')</h2></div>
        <div class="hero__grid">
            <figure class="cs-figure r u-ar-4x3"><span>@t('photography.bts_pairs_fig_setup')</span></figure>
            <figure class="cs-figure r r--d1 u-ar-4x3"><span>@t('photography.bts_pairs_fig_final')</span></figure>
        </div>
        <p class="r fig-caption">@t('photography.bts_pairs_caption')</p>

</section>

<section class="section" aria-labelledby="ret-h">

        <div class="sec-head"><span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('photography.bts_retouch_kicker')</span><h2 id="ret-h" class="r">@t('photography.bts_retouch_h2')</h2></div>
        <div class="hero__grid">
            <figure class="cs-figure r u-ar-4x5"><span>@t('photography.bts_retouch_fig_before')</span></figure>
            <figure class="cs-figure r r--d1 u-ar-4x5"><span>@t('photography.bts_retouch_fig_after')</span></figure>
        </div>
        <p class="r fig-caption">@t('photography.bts_retouch_caption')</p>

</section>

<section class="section" aria-labelledby="gear-h">

        <div class="sec-head"><span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('photography.bts_gear_kicker')</span><h2 id="gear-h" class="r">@t('photography.bts_gear_h2')</h2></div>
        <div class="gear-grid"><article class="gear-card r"><div class="gear-card__viz"><span class="gear-card__role">@t('photography.bts_gear_a7iii_role')</span><span class="gear-card__ph">@t('photography.bts_gear_a7iii_ph')</span></div><div class="gear-card__body"><h3 class="gear-card__name">Sony α7 III</h3><p class="gear-card__desc">@t('photography.bts_gear_a7iii_desc')</p><div class="gear-card__specs"><div><span>@t('photography.bts_spec_sensor')</span><b>24.2MP BSI FF</b></div><div><span>@t('photography.bts_spec_mount')</span><b>Sony E</b></div><div><span>@t('photography.bts_spec_iso')</span><b>100&ndash;51200</b></div><div><span>@t('photography.bts_spec_af')</span><b>@t('photography.bts_gear_a7iii_af')</b></div><div><span>@t('photography.bts_spec_stabilisation')</span><b>@t('photography.bts_gear_a7iii_stab')</b></div><div><span>@t('photography.bts_spec_video')</span><b>4K30</b></div><div><span>@t('photography.bts_spec_weight')</span><b>650 g</b></div></div></div></article><article class="gear-card r r--d1"><div class="gear-card__viz"><span class="gear-card__role">@t('photography.bts_gear_550d_role')</span><span class="gear-card__ph">@t('photography.bts_gear_550d_ph')</span></div><div class="gear-card__body"><h3 class="gear-card__name">Canon EOS 550D</h3><p class="gear-card__desc">@t('photography.bts_gear_550d_desc')</p><div class="gear-card__specs"><div><span>@t('photography.bts_spec_sensor')</span><b>18MP APS-C</b></div><div><span>@t('photography.bts_spec_mount')</span><b>Canon EF/EF-S</b></div><div><span>@t('photography.bts_spec_iso')</span><b>100&ndash;6400</b></div><div><span>@t('photography.bts_spec_af')</span><b>@t('photography.bts_gear_550d_af')</b></div><div><span>@t('photography.bts_spec_video')</span><b>1080p30</b></div><div><span>@t('photography.bts_spec_released')</span><b>2010</b></div><div><span>@t('photography.bts_spec_weight')</span><b>530 g</b></div></div></div></article><article class="gear-card r r--d2"><div class="gear-card__viz"><span class="gear-card__role">@t('photography.bts_gear_air3_role')</span><span class="gear-card__ph">@t('photography.bts_gear_air3_ph')</span></div><div class="gear-card__body"><h3 class="gear-card__name">DJI Air 3</h3><p class="gear-card__desc">@t('photography.bts_gear_air3_desc')</p><div class="gear-card__specs"><div><span>@t('photography.bts_spec_camera')</span><b>24mm + 70mm</b></div><div><span>@t('photography.bts_spec_sensor')</span><b>1/1.3" CMOS</b></div><div><span>@t('photography.bts_spec_video')</span><b>4K60 HDR</b></div><div><span>@t('photography.bts_spec_transmission')</span><b>@t('photography.bts_gear_air3_transmission')</b></div><div><span>@t('photography.bts_spec_flight')</span><b>@t('photography.bts_gear_air3_flight')</b></div><div><span>@t('photography.bts_spec_weight')</span><b>720 g</b></div></div></div></article><article class="gear-card r"><div class="gear-card__viz"><span class="gear-card__role">@t('photography.bts_gear_action4_role')</span><span class="gear-card__ph">@t('photography.bts_gear_action4_ph')</span></div><div class="gear-card__body"><h3 class="gear-card__name">DJI Action 4</h3><p class="gear-card__desc">@t('photography.bts_gear_action4_desc')</p><div class="gear-card__specs"><div><span>@t('photography.bts_spec_type')</span><b>@t('photography.bts_type_action_cam')</b></div><div><span>@t('photography.bts_spec_sensor')</span><b>1/1.3" CMOS</b></div><div><span>@t('photography.bts_spec_video')</span><b>4K120</b></div><div><span>@t('photography.bts_spec_stabilisation')</span><b>RockSteady 3.0</b></div><div><span>@t('photography.bts_spec_waterproof')</span><b>18 m</b></div><div><span>@t('photography.bts_spec_weight')</span><b>145 g</b></div></div></div></article><article class="gear-card gear-card--retired r r--d1"><div class="gear-card__viz"><span class="gear-card__role">@t('photography.bts_gear_retired_role')</span><span class="gear-card__ph">@t('photography.bts_gear_osmo_ph')</span></div><div class="gear-card__body"><h3 class="gear-card__name">DJI Osmo Action</h3><p class="gear-card__desc">@t('photography.bts_gear_osmo_desc')</p><div class="gear-card__specs"><div><span>@t('photography.bts_spec_type')</span><b>@t('photography.bts_type_action_cam')</b></div><div><span>@t('photography.bts_spec_video')</span><b>4K60</b></div><div><span>@t('photography.bts_spec_status')</span><b>@t('photography.bts_status_decommissioned')</b></div></div></div></article><article class="gear-card gear-card--retired r r--d2"><div class="gear-card__viz"><span class="gear-card__role">@t('photography.bts_gear_retired_role')</span><span class="gear-card__ph">@t('photography.bts_gear_pocket_ph')</span></div><div class="gear-card__body"><h3 class="gear-card__name">DJI Pocket</h3><p class="gear-card__desc">@t('photography.bts_gear_pocket_desc')</p><div class="gear-card__specs"><div><span>@t('photography.bts_spec_type')</span><b>@t('photography.bts_type_gimbal_cam')</b></div><div><span>@t('photography.bts_spec_video')</span><b>4K60</b></div><div><span>@t('photography.bts_spec_status')</span><b>@t('photography.bts_status_decommissioned')</b></div></div></div></article><article class="gear-card gear-card--retired r"><div class="gear-card__viz"><span class="gear-card__role">@t('photography.bts_gear_retired_role')</span><span class="gear-card__ph">@t('photography.bts_gear_air2_ph')</span></div><div class="gear-card__body"><h3 class="gear-card__name">DJI Air 2</h3><p class="gear-card__desc">@t('photography.bts_gear_air2_desc')</p><div class="gear-card__specs"><div><span>@t('photography.bts_spec_camera')</span><b>48MP</b></div><div><span>@t('photography.bts_spec_video')</span><b>4K60</b></div><div><span>@t('photography.bts_spec_status')</span><b>@t('photography.bts_status_decommissioned')</b></div></div></div></article></div>
        <div class="hero__actions r u-mt-12">
            <a class="btn btn--primary" href="@route('photography/galleries')">@t('photography.bts_cta_galleries') <span class="btn__arrow">&rarr;</span></a>
            <a class="btn btn--secondary" href="@route('photography/quote')">@t('photography.bts_cta_book')</a>
        </div>

</section>
@endsection
