@extends('theme.layouts.main')

@section('content')
    <nav class="breadcrumbs wrap" aria-label="@t('development.breadcrumbs_label')">
        <ol>
            <li><a href="@route('home')">@t('navigation.home')</a></li>
            <li><a href="@route('development')">@t('navigation.development')</a></li>
            <li aria-current="page">@t('navigation.quote')</li>
        </ol>
    </nav>

    <div class="wrap">
        <div class="index-head index-head--wide">
          <span class="kicker r r--eager"><span class="kicker__index kicker__index--auto"></span> @t('navigation.development')</span>
          <h1 class="r r--eager r--d1">@t('seo.h1_dev_plans')</h1>
          <p class="r r--eager r--d2 quote__intro">@t('plans.lead')</p>
        </div>
    </div>

    <section class="section u-pt-0" aria-label="@t('plans.families_label')">
        <div class="feature-cards">
            <article class="feature-card r">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h2 class="feature-card__title">@t('plans.build_name')</h2>
                <p class="feature-card__price"><span class="feature-card__price-from">@t('plans.from')</span> <strong>@t('plans.build_price')</strong></p>
                <p class="feature-card__desc">@t('plans.build_desc')</p>
                <ul class="feature-card__list">
                    <li>@t('plans.build_1')</li>
                    <li>@t('plans.build_2')</li>
                    <li>@t('plans.build_3')</li>
                    <li>@t('plans.build_4')</li>
                </ul>
                <a class="btn btn--primary feature-card__cta" href="#build-estimator">@t('plans.cta_estimate') <span class="btn__arrow">&#8594;</span></a>
            </article>
            <article class="feature-card r r--d1">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h2 class="feature-card__title">@t('plans.hosting_name')</h2>
                <p class="feature-card__price"><span class="feature-card__price-from">@t('plans.from')</span> <strong>@t('plans.hosting_price')</strong></p>
                <p class="feature-card__desc">@t('plans.hosting_desc')</p>
                <ul class="feature-card__list">
                    <li>@t('plans.hosting_1')</li>
                    <li>@t('plans.hosting_2')</li>
                    <li>@t('plans.hosting_3')</li>
                    <li>@t('plans.hosting_4')</li>
                </ul>
                <a class="btn btn--secondary feature-card__cta" href="@route('contact')">@t('plans.cta_quote')</a>
            </article>
            <article class="feature-card r r--d2">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h2 class="feature-card__title">@t('plans.maintenance_name')</h2>
                <p class="feature-card__price"><span class="feature-card__price-from">@t('plans.from')</span> <strong>@t('plans.maintenance_price')</strong></p>
                <p class="feature-card__desc">@t('plans.maintenance_desc')</p>
                <ul class="feature-card__list">
                    <li>@t('plans.maintenance_1')</li>
                    <li>@t('plans.maintenance_2')</li>
                    <li>@t('plans.maintenance_3')</li>
                    <li>@t('plans.maintenance_4')</li>
                </ul>
                <a class="btn btn--secondary feature-card__cta" href="@route('contact')">@t('plans.cta_quote')</a>
            </article>
            <article class="feature-card r r--d3">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h2 class="feature-card__title">@t('plans.design_name')</h2>
                <p class="feature-card__price"><span class="feature-card__price-from">@t('plans.from')</span> <strong>@t('plans.design_price')</strong></p>
                <p class="feature-card__desc">@t('plans.design_desc')</p>
                <ul class="feature-card__list">
                    <li>@t('plans.design_1')</li>
                    <li>@t('plans.design_2')</li>
                    <li>@t('plans.design_3')</li>
                    <li>@t('plans.design_4')</li>
                </ul>
                <a class="btn btn--secondary feature-card__cta" href="@route('contact')">@t('plans.cta_quote')</a>
            </article>
            <article class="feature-card r r--d4">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h2 class="feature-card__title">@t('plans.support_name')</h2>
                <p class="feature-card__price"><span class="feature-card__price-from">@t('plans.from')</span> <strong>@t('plans.support_price')</strong></p>
                <p class="feature-card__desc">@t('plans.support_desc')</p>
                <ul class="feature-card__list">
                    <li>@t('plans.support_1')</li>
                    <li>@t('plans.support_2')</li>
                    <li>@t('plans.support_3')</li>
                    <li>@t('plans.support_4')</li>
                </ul>
                <a class="btn btn--secondary feature-card__cta" href="@route('contact')">@t('plans.cta_quote')</a>
            </article>
        </div>
        <p class="plans-note r u-mt-8">@t('plans.excl_vat_note')</p>
    </section>

    <section class="section section--alt plans-anchor" id="build-estimator" aria-labelledby="build-h">

          <div class="sec-head">
            <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('navigation.development')</span>
            <h2 id="build-h" class="r">@t('quote.heading')</h2>
            <p class="r">@t('quote.intro')</p>
          </div>

          <div class="contact__success u-mt-6" id="quote-success" tabindex="-1" role="status" @if(!($sent ?? false)) hidden @endif>
            <div class="toast toast--success u-inline-flex">@t('quote.sent')</div>
            <p class="success-note">@t('quote.sent_note')</p>
          </div>

          <div class="quote" @if($sent ?? false) hidden @endif>

            <form class="quote__steps" id="quote-form" action="@route('quote.submit')" method="post"
                  data-bd-languages="@t('quote.i18n_label')" data-bd-pages="@t('quote.bd_pages')" data-bd-travel="@t('quote.bd_travel')">
              <input type="hidden" name="_csrf_token" value="{{ $csrfToken ?? '' }}">
              <input type="hidden" name="form_ts" value="{{ $timeTrapToken ?? '' }}">
              <p class="form-notice"><span class="form-notice__dot" aria-hidden="true"></span><span>@tRaw('quote.notice')</span></p>
              <div class="hp" aria-hidden="true"><label>@t('quote.hp_label')<input type="text" name="ref_code" tabindex="-1" autocomplete="new-password"></label></div>
              @if(!empty($formError))
                <p class="form-error" role="alert">{{ $formError }}</p>
              @endif

              <div class="qpresets" role="group" aria-label="@t('quote.presets_label')">
                <span class="qpresets__label">@t('quote.presets_label')</span>
                <button type="button" class="qpreset" data-preset="audit">@t('quote.audit_group')</button>
                <button type="button" class="qpreset" data-preset="vitrine">@t('quote.type_vitrine_name')</button>
                <button type="button" class="qpreset" data-preset="corporate">@t('quote.type_corporate_name')</button>
                <button type="button" class="qpreset" data-preset="ecommerce">@t('quote.type_ecommerce_name')</button>
                <button type="button" class="qpreset" data-preset="app">@t('quote.type_app_name')</button>
              </div>

              <fieldset class="qstep r">
                <legend class="qstep__legend"><span class="qstep__no">01</span><span class="qstep__title">@t('quote.step1_title')</span></legend>
                <p class="qsub">@t('quote.audit_group')</p>
                <div class="qopts qopts--3">
                  <label class="qopt"><input type="radio" name="type" value="audit_light" data-price="490" data-label="@t('quote.type_audit_light_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.type_audit_light_name')</span><span class="qopt__note">@t('quote.type_audit_light_note')</span></span><span class="qopt__price">@t('quote.type_audit_light_price')</span></label>
                  <label class="qopt"><input type="radio" name="type" value="audit_standard" data-price="1500" data-label="@t('quote.type_audit_standard_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.type_audit_standard_name')</span><span class="qopt__note">@t('quote.type_audit_standard_note')</span></span><span class="qopt__price">@t('quote.type_audit_standard_price')</span></label>
                  <label class="qopt"><input type="radio" name="type" value="audit_full" data-price="2000" data-label="@t('quote.type_audit_full_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.type_audit_full_name')</span><span class="qopt__note">@t('quote.type_audit_full_note')</span></span><span class="qopt__price">@t('quote.type_audit_full_price')</span></label>
                </div>
                <div class="qopts u-mt-5">
                  <label class="qopt"><input type="radio" name="type" value="vitrine" data-price="1500" data-label="@t('quote.type_vitrine_name')" checked><span class="qopt__body"><span class="qopt__name">@t('quote.type_vitrine_name')</span><span class="qopt__note">@t('quote.type_vitrine_note')</span></span><span class="qopt__price">@t('quote.type_vitrine_price')</span></label>
                  <label class="qopt"><input type="radio" name="type" value="corporate" data-price="5000" data-label="@t('quote.type_corporate_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.type_corporate_name')</span><span class="qopt__note">@t('quote.type_corporate_note')</span></span><span class="qopt__price">@t('quote.type_corporate_price')</span></label>
                  <label class="qopt"><input type="radio" name="type" value="ecommerce" data-price="6500" data-label="@t('quote.type_ecommerce_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.type_ecommerce_name')</span><span class="qopt__note">@t('quote.type_ecommerce_note')</span></span><span class="qopt__price">@t('quote.type_ecommerce_price')</span></label>
                  <label class="qopt"><input type="radio" name="type" value="app" data-price="15000" data-label="@t('quote.type_app_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.type_app_name')</span><span class="qopt__note">@t('quote.type_app_note')</span></span><span class="qopt__price">@t('quote.type_app_price')</span></label>
                </div>
              </fieldset>

              <fieldset class="qstep r">
                <legend class="qstep__legend"><span class="qstep__no">02</span><span class="qstep__title">@t('quote.step2_title')</span></legend>
                <p class="qsub">@t('quote.scope_included')</p>
                <div class="qopts qopts--2">
                  <label class="qopt" data-cms><input type="checkbox" name="scope[]" value="cms" data-price="2500" data-label="@t('quote.scope_cms_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.scope_cms_name')</span><span class="qopt__note" data-cms-note hidden>@t('quote.scope_cms_note')</span></span><span class="qopt__price">@t('quote.scope_cms_price')</span></label>
                  <label class="qopt" data-pay><input type="checkbox" name="scope[]" value="pay" data-price="1800" data-label="@t('quote.scope_pay_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.scope_pay_name')</span><span class="qopt__note" data-pay-note hidden>@t('quote.scope_pay_note')</span></span><span class="qopt__price">@t('quote.scope_pay_price')</span></label>
                  <label class="qopt"><input type="checkbox" name="scope[]" value="api" data-price="1800" data-label="@t('quote.scope_api_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.scope_api_name')</span></span><span class="qopt__price">@t('quote.scope_api_price')</span></label>
                  <label class="qopt"><input type="checkbox" name="scope[]" value="ai" data-price="2200" data-label="@t('quote.scope_ai_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.scope_ai_name')</span><span class="qopt__note">@t('quote.scope_ai_note')</span></span><span class="qopt__price">@t('quote.scope_ai_price')</span></label>
                </div>
                <div class="field u-mt-5">
                  <span class="field__label" id="q-loc-label">@t('quote.i18n_label')</span>
                  <div class="qopts qopts--4 u-mt-2" role="radiogroup" aria-labelledby="q-loc-label">
                    <label class="qopt qopt--center"><input type="radio" name="locales" value="0" checked><span class="qopt__name">0</span></label>
                    <label class="qopt qopt--center"><input type="radio" name="locales" value="1"><span class="qopt__name">1</span><span class="qopt__price">@t('quote.i18n_price_1')</span></label>
                    <label class="qopt qopt--center"><input type="radio" name="locales" value="2"><span class="qopt__name">2</span><span class="qopt__price">@t('quote.i18n_price_2')</span></label>
                    <label class="qopt qopt--center"><input type="radio" name="locales" value="3"><span class="qopt__name">3</span><span class="qopt__price">@t('quote.i18n_price_3')</span></label>
                  </div>
                  <p class="field__help u-mt-2">@t('quote.i18n_help')</p>
                </div>
              </fieldset>

              <fieldset class="qstep r">
                <legend class="qstep__legend"><span class="qstep__no">03</span><span class="qstep__title">@t('quote.step3_title')</span></legend>
                <div class="qopts">
                  <label class="qopt"><input type="radio" name="design" value="system" data-price="0" data-label="@t('quote.design_system_name')" checked><span class="qopt__body"><span class="qopt__name">@t('quote.design_system_name')</span><span class="qopt__note">@t('quote.design_system_note')</span></span><span class="qopt__price">@t('quote.design_system_price')</span></label>
                  <label class="qopt"><input type="radio" name="design" value="supplied" data-price="800" data-label="@t('quote.design_supplied_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.design_supplied_name')</span><span class="qopt__note">@t('quote.design_supplied_note')</span></span><span class="qopt__price">@t('quote.design_supplied_price')</span></label>
                  <label class="qopt"><input type="radio" name="design" value="custom" data-price="2500" data-label="@t('quote.design_custom_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.design_custom_name')</span><span class="qopt__note">@t('quote.design_custom_note')</span></span><span class="qopt__price">@t('quote.design_custom_price')</span></label>
                </div>
                <div class="field u-mt-5">
                  <label class="field__label" for="q-travel">@t('quote.travel_label')</label>
                  <input class="field__input" id="q-travel" name="travel_km" type="number" min="0" max="2000" step="1" value="0" inputmode="numeric" data-per-km="0.4761">
                  <p class="field__help u-mt-2">@t('quote.travel_help')</p>
                </div>
              </fieldset>

              <fieldset class="qstep r">
                <legend class="qstep__legend"><span class="qstep__no">04</span><span class="qstep__title">@t('quote.step4_title')</span></legend>
                <div class="qrange">
                  <div class="qrange__head"><label class="field__label" for="q-pages">@t('quote.pages_label')</label><span class="qrange__val" data-pages-out>@t('quote.pages_default')</span></div>
                  <input class="range" type="range" id="q-pages" name="pages" min="1" max="50" value="8">
                  <p class="field__help u-mt-2">@t('quote.pages_help')</p>
                </div>
                <div class="qopts qopts--3 u-mt-5">
                  <label class="qopt"><input type="radio" name="timeline" value="standard" data-mult="1" data-label="@t('quote.timeline_standard_name')" checked><span class="qopt__body"><span class="qopt__name">@t('quote.timeline_standard_name')</span></span><span class="qopt__price">@t('quote.timeline_standard_price')</span></label>
                  <label class="qopt"><input type="radio" name="timeline" value="rush" data-mult="1.25" data-label="@t('quote.timeline_rush_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.timeline_rush_name')</span><span class="qopt__note">@t('quote.timeline_rush_note')</span></span><span class="qopt__price">@t('quote.timeline_rush_price')</span></label>
                  <label class="qopt"><input type="radio" name="timeline" value="express" data-mult="1.5" data-label="@t('quote.timeline_express_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.timeline_express_name')</span><span class="qopt__note">@t('quote.timeline_express_note')</span></span><span class="qopt__price">@t('quote.timeline_express_price')</span></label>
                </div>
              </fieldset>

              <fieldset class="qstep r">
                <legend class="qstep__legend"><span class="qstep__no">05</span><span class="qstep__title">@t('quote.step5_title')</span></legend>
                <p class="field__help u-mb-4">@t('quote.maint_help')</p>
                <div class="qopts qopts--3">
                  <label class="qopt"><input type="radio" name="maintenance" value="none" data-monthly="0" data-label="@t('quote.maint_none_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.maint_none_name')</span></span><span class="qopt__price">@t('quote.maint_none_price')</span></label>
                  <label class="qopt"><input type="radio" name="maintenance" value="essential" data-monthly="49" data-label="@t('quote.maint_essential_name')" checked><span class="qopt__body"><span class="qopt__name">@t('quote.maint_essential_name')</span><span class="qopt__note">@t('quote.maint_essential_note')</span></span><span class="qopt__price">@t('quote.maint_essential_price')</span></label>
                  <label class="qopt"><input type="radio" name="maintenance" value="serenity" data-monthly="99" data-label="@t('quote.maint_serenity_name')"><span class="qopt__body"><span class="qopt__name">@t('quote.maint_serenity_name')</span><span class="qopt__note">@t('quote.maint_serenity_note')</span></span><span class="qopt__price">@t('quote.maint_serenity_price')</span></label>
                </div>
              </fieldset>

              <fieldset class="qstep r">
                <legend class="qstep__legend"><span class="qstep__no">06</span><span class="qstep__title">@t('quote.step6_title')</span></legend>
                <div class="qopts qopts--2">
                  <label class="qopt"><input type="radio" name="audience" value="b2b" checked><span class="qopt__body"><span class="qopt__name">@t('quote.audience_b2b_name')</span><span class="qopt__note">@t('quote.audience_b2b_note')</span></span></label>
                  <label class="qopt"><input type="radio" name="audience" value="b2c"><span class="qopt__body"><span class="qopt__name">@t('quote.audience_b2c_name')</span><span class="qopt__note">@t('quote.audience_b2c_note')</span></span></label>
                </div>
                <div class="field u-mt-4" data-regime>
                  <span class="field__label">@t('quote.regime_label')</span>
                  <div class="qopts qopts--2 u-mt-2">
                    <label class="qopt"><input type="radio" name="regime" value="assujetti" checked><span class="qopt__body"><span class="qopt__name">@t('quote.regime_assujetti_name')</span></span></label>
                    <label class="qopt"><input type="radio" name="regime" value="franchise"><span class="qopt__body"><span class="qopt__name">@t('quote.regime_franchise_name')</span></span></label>
                  </div>
                </div>
              </fieldset>

              <fieldset class="qstep r">
                <legend class="qstep__legend"><span class="qstep__no">07</span><span class="qstep__title">@t('quote.step8_title')</span></legend>
                <p class="field__help u-mb-4">@t('quote.deadline_help')</p>
                {{-- calendar.js reads its localized strings from data-label-* (resources/lang stays the single source);
                     :days comes from data-min-lead. This instance has no double rate, so those strings are not emitted. --}}
                <div class="cal" data-calendar data-no-rate data-min-lead="7" data-target="#q-deadline" data-label-selected="@t('messages.cal_selected')" data-label-prev="@t('messages.cal_prev_month')" data-label-next="@t('messages.cal_next_month')" data-label-too-soon="@t('messages.cal_too_soon')"><div class="cal__selected" data-cal-out>@t('quote.deadline_none')</div></div>
                <input type="hidden" id="q-deadline" name="deadline">
              </fieldset>

              <fieldset class="qstep r">
                <legend class="qstep__legend"><span class="qstep__no">08</span><span class="qstep__title">@t('quote.step9_title')</span></legend>
                <div class="u-grid-gap-4">
                  <div class="field"><label class="field__label" for="q-email">@t('quote.email_label')</label><input class="field__input" id="q-email" name="email" type="email" autocomplete="email" value="{{ $old['email'] ?? '' }}" placeholder="@t('quote.email_ph')" required></div>
                  <div class="field"><label class="field__label" for="q-note">@t('quote.note_label')</label><textarea class="field__input" id="q-note" name="note" placeholder="@t('quote.note_ph')"></textarea></div>
                </div>
                {{-- Invisible self-hosted proof-of-work (managed challenge). Renders nothing when disabled. --}}
                @shield
                <button class="btn btn--primary u-mt-5" type="submit">@t('quote.submit') <span class="btn__arrow">&#8594;</span></button>
                <div>@include('theme.partials.reviews-button', ['rbUrl' => 'https://g.page/LennyObez', 'rbCount' => '17', 'rbScoreKey' => 'testimonials.rating_google_score', 'rbWordKey' => 'testimonials.rating_google_word', 'rbAriaKey' => 'testimonials.rating_google_aria'])</div>
              </fieldset>
            </form>

            <aside class="quote__summary" aria-label="@t('quote.summary_aria')">
              <div class="quote__summary-bar">@t('quote.summary_bar')</div>
              <div id="quote-live" hidden>
                <dl class="quote__totals" aria-live="polite">
                  <div class="quote__totals-row quote__totals-row--grand" data-line="net"><dt>@t('quote.total_net')</dt><dd id="q-net"><em>&mdash;</em></dd></div>
                  <div class="quote__totals-row" data-line="vat"><dt>@t('quote.total_vat')</dt><dd id="q-vat"><em>&mdash;</em></dd></div>
                  <div class="quote__totals-row" data-line="gross"><dt>@t('quote.total_gross')</dt><dd id="q-gross"><em>&mdash;</em></dd></div>
                  <div class="quote__totals-row quote__totals-row--maint" id="q-maint-row" hidden><dt>@t('quote.maint_line')</dt><dd><span id="q-maint">&mdash;</span><span class="quote__per">@t('quote.maint_per_month')</span></dd></div>
                </dl>
                <p class="quote__vat-note">@t('quote.vat_note')</p>
                <div class="breakdown" id="quote-breakdown" aria-live="polite"></div>
                <div class="quote__deposit">
                  <p class="quote__deposit-title">@t('quote.deposit_title')</p>
                  <div class="quote__deposit-row"><span>@t('quote.deposit_on_signing')</span><span id="q-deposit-signing">&mdash;</span></div>
                  <div class="quote__deposit-row"><span>@t('quote.deposit_on_design')</span><span id="q-deposit-design">&mdash;</span></div>
                  <div class="quote__deposit-row"><span>@t('quote.balance_on_launch')</span><span id="q-deposit-launch">&mdash;</span></div>
                </div>
                <p class="quote__tjm">@t('quote.tjm_note')</p>
                <div class="quote__cta">
                  <p class="quote__disclaimer">@t('quote.disclaimer')</p>
                  <a class="btn btn--secondary btn--mono quote__talk" href="@route('contact')">@t('quote.rather_talk')</a>
                </div>
              </div>
              <div id="quote-noscript" class="quote__noscript">
                @t('quote.noscript')
              </div>
            </aside>
          </div>

    </section>

    <section class="section" aria-labelledby="net-h">

          <div class="sec-head"><span class="kicker r"><span class="kicker__index">@t('quote.transparency_kicker')</span> @t('quote.transparency_label')</span><h2 id="net-h" class="r">@t('quote.transparency_heading')</h2><p class="r">@t('quote.transparency_intro')</p></div>
          <div class="breakdown-viz r">
            <svg class="donut" viewBox="0 0 200 200" role="img" aria-label="@t('quote.donut_aria')">
              <circle class="seg-tax" cx="100" cy="100" r="80" stroke-dasharray="125.7 376.9" transform="rotate(-90 100 100)"></circle>
              <circle class="seg-soc" cx="100" cy="100" r="80" stroke-dasharray="90.5 412.2" transform="rotate(0 100 100)"></circle>
              <circle class="seg-pension" cx="100" cy="100" r="80" stroke-dasharray="40.2 462.5" transform="rotate(64.8 100 100)"></circle>
              <circle class="seg-buffer" cx="100" cy="100" r="80" stroke-dasharray="30.2 472.5" transform="rotate(93.6 100 100)"></circle>
              <circle class="seg-lic" cx="100" cy="100" r="80" stroke-dasharray="25.1 477.5" transform="rotate(115.2 100 100)"></circle>
              <circle class="seg-travel" cx="100" cy="100" r="80" stroke-dasharray="20.1 482.5" transform="rotate(133.2 100 100)"></circle>
              <circle class="seg-oh" cx="100" cy="100" r="80" stroke-dasharray="30.2 472.5" transform="rotate(147.6 100 100)"></circle>
              <circle class="seg-net" cx="100" cy="100" r="80" stroke-dasharray="140.7 362.0" transform="rotate(169.2 100 100)"></circle>
              <text class="donut__net" x="100" y="97" text-anchor="middle" font-size="30">@t('quote.money_net')</text>
              <text class="donut__lbl" x="100" y="118" text-anchor="middle" font-size="8" letter-spacing="1.6">@t('quote.donut_center_label')</text>
            </svg>
            <ul class="pie-legend">
              <li><i class="l-tax"></i> @t('quote.legend_tax') <span class="amt">@t('quote.money_tax')</span><b>25%</b></li>
              <li><i class="l-soc"></i> @t('quote.legend_soc') <span class="amt">@t('quote.money_soc')</span><b>18%</b></li>
              <li><i class="l-pension"></i> @t('quote.legend_pension') <span class="amt">@t('quote.money_pension')</span><b>8%</b></li>
              <li><i class="l-buffer"></i> @tRaw('quote.legend_buffer') <span class="amt">@t('quote.money_buffer')</span><b>6%</b></li>
              <li><i class="l-lic"></i> @t('quote.legend_lic') <span class="amt">@t('quote.money_lic')</span><b>5%</b></li>
              <li><i class="l-travel"></i> @t('quote.legend_travel') <span class="amt">@t('quote.money_travel')</span><b>4%</b></li>
              <li><i class="l-oh"></i> @t('quote.legend_oh') <span class="amt">@t('quote.money_oh')</span><b>6%</b></li>
              <li><i class="l-net"></i> @t('quote.legend_net') <span class="amt">@t('quote.money_net')</span><b>28%</b></li>
            </ul>
          </div>
          <p class="r u-mt-8">@tRaw('quote.transparency_footnote')</p>

    </section>

    <section class="section section--alt" aria-labelledby="travel-h">

          <div class="sec-head"><span class="kicker r"><span class="kicker__index">@t('quote.travel_viz_kicker')</span> @t('quote.travel_viz_label')</span><h2 id="travel-h" class="r">@t('quote.travel_viz_heading')</h2><p class="r">@t('quote.travel_viz_intro')</p></div>
          <div class="breakdown-viz r">
            <svg class="donut" viewBox="0 0 200 200" role="img" aria-label="@t('quote.travel_donut_aria')">
              <circle class="seg-tax" cx="100" cy="100" r="80" stroke-dasharray="150.8 351.8" transform="rotate(-90 100 100)"></circle>
              <circle class="seg-net" cx="100" cy="100" r="80" stroke-dasharray="125.7 376.9" transform="rotate(18 100 100)"></circle>
              <circle class="seg-soc" cx="100" cy="100" r="80" stroke-dasharray="100.5 402.1" transform="rotate(108 100 100)"></circle>
              <circle class="seg-pension" cx="100" cy="100" r="80" stroke-dasharray="75.4 427.2" transform="rotate(180 100 100)"></circle>
              <circle class="seg-lic" cx="100" cy="100" r="80" stroke-dasharray="50.3 452.3" transform="rotate(234 100 100)"></circle>
              <text class="donut__net" x="100" y="100" text-anchor="middle" font-size="18">0,4761</text>
              <text class="donut__lbl" x="100" y="118" text-anchor="middle" font-size="8" letter-spacing="1.6">@t('quote.travel_donut_center')</text>
            </svg>
            <ul class="pie-legend">
              <li><i class="l-tax"></i> @t('quote.travel_leg_fuel') <b>30%</b></li>
              <li><i class="l-net"></i> @t('quote.travel_leg_depreciation') <b>25%</b></li>
              <li><i class="l-soc"></i> @t('quote.travel_leg_maintenance') <b>20%</b></li>
              <li><i class="l-pension"></i> @t('quote.travel_leg_insurance') <b>15%</b></li>
              <li><i class="l-lic"></i> @t('quote.travel_leg_taxes') <b>10%</b></li>
            </ul>
          </div>
          <p class="r u-mt-8">@tRaw('quote.travel_viz_footnote')</p>

    </section>

    @include('theme.partials.dev-further-reading')
@endsection
