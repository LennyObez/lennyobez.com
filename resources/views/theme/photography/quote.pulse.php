@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index">/</span> @t('navigation.photography')</span>
            <h1 class="hero__h1 r r--d1">@t('seo.h1_photo_quote')</h1>
            <p class="hero__lead r r--d2 quote__intro">@t('photoquote.intro')</p>
        </div>
    </section>

    <section class="section u-pt-0" aria-label="@t('photoquote.estimator_label')">

            <div class="quote">

                <form class="quote__steps" id="pq-form" data-bd-travel="@t('quote.bd_travel')" data-bd-persons="@t('photoquote.persons_label')">
                    <div class="hp" aria-hidden="true"><label>@t('photoquote.hp_label')<input type="text" name="ref_code" tabindex="-1" autocomplete="new-password"></label></div>
                    <p class="form-notice"><span class="form-notice__dot" aria-hidden="true"></span><span>@tRaw('photoquote.notice')</span></p>

                    <fieldset class="qstep r">
                        <legend class="qstep__legend"><span class="qstep__no">01</span><span class="qstep__title">@t('photoquote.step_type')</span></legend>
                        <div class="qopts qopts--2">
                            <label class="qopt"><input type="radio" name="ptype" value="idphoto" data-price="{{ $shootPrices['idphoto'] }}" data-label="@t('photoquote.type_idphoto')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.type_idphoto')</span><span class="qopt__note">@t('photoquote.type_idphoto_note')</span></span><span class="qopt__price">@t('photoquote.price_idphoto')</span></label>
                            <label class="qopt"><input type="radio" name="ptype" value="portrait" data-price="{{ $shootPrices['portrait'] }}" data-label="@t('photoquote.type_portrait')" checked><span class="qopt__body"><span class="qopt__name">@t('photoquote.type_portrait')</span><span class="qopt__note">@t('photoquote.type_portrait_note')</span></span><span class="qopt__price">@t('photoquote.price_portrait')</span></label>
                            <label class="qopt"><input type="radio" name="ptype" value="corporate" data-price="{{ $shootPrices['corporate'] }}" data-label="@t('photoquote.type_corporate')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.type_corporate')</span><span class="qopt__note">@t('photoquote.type_corporate_note')</span></span><span class="qopt__price">@t('photoquote.price_corporate')</span></label>
                            <label class="qopt"><input type="radio" name="ptype" value="event" data-price="{{ $shootPrices['event'] }}" data-label="@t('photoquote.type_event')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.type_event')</span><span class="qopt__note">@t('photoquote.type_event_note')</span></span><span class="qopt__price">@t('photoquote.price_event')</span></label>
                            <label class="qopt"><input type="radio" name="ptype" value="auto" data-price="{{ $shootPrices['auto'] }}" data-label="@t('photoquote.type_auto')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.type_auto')</span><span class="qopt__note">@t('photoquote.type_auto_note')</span></span><span class="qopt__price">@t('photoquote.price_auto')</span></label>
                            <label class="qopt"><input type="radio" name="ptype" value="packshot" data-price="{{ $shootPrices['packshot'] }}" data-label="@t('photoquote.type_packshot')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.type_packshot')</span><span class="qopt__note">@t('photoquote.type_packshot_note')</span></span><span class="qopt__price">@t('photoquote.price_packshot')</span></label>
                            <label class="qopt"><input type="radio" name="ptype" value="realestate" data-price="{{ $shootPrices['realestate'] }}" data-label="@t('photoquote.type_realestate')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.type_realestate')</span><span class="qopt__note">@t('photoquote.type_realestate_note')</span></span><span class="qopt__price">@t('photoquote.price_realestate')</span></label>
                            <label class="qopt"><input type="radio" name="ptype" value="other" data-price="{{ $shootPrices['other'] }}" data-label="@t('photoquote.type_other')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.type_other')</span><span class="qopt__note">@t('photoquote.type_other_note')</span></span><span class="qopt__price">@t('photoquote.price_other')</span></label>
                        </div>
                    </fieldset>

                    <fieldset class="qstep r">
                        <legend class="qstep__legend"><span class="qstep__no">02</span><span class="qstep__title">@t('photoquote.step_options')</span></legend>
                        <div class="qopts qopts--2">
                            <label class="qopt"><input type="checkbox" name="popt" value="hour" data-price="120" data-label="@t('photoquote.opt_hour')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.opt_hour')</span></span><span class="qopt__price">@t('photoquote.price_hour')</span></label>
                            <label class="qopt"><input type="checkbox" name="popt" value="shooter" data-price="400" data-label="@t('photoquote.opt_shooter')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.opt_shooter')</span></span><span class="qopt__price">@t('photoquote.price_shooter')</span></label>
                            <label class="qopt"><input type="checkbox" name="popt" value="studio" data-price="150" data-label="@t('photoquote.opt_studio')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.opt_studio')</span></span><span class="qopt__price">@t('photoquote.price_studio')</span></label>
                            <label class="qopt"><input type="checkbox" name="popt" value="drone" data-price="250" data-label="@t('photoquote.opt_drone')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.opt_drone')</span><span class="qopt__note">@t('photoquote.opt_drone_note')</span></span><span class="qopt__price">@t('photoquote.price_drone')</span></label>
                            <label class="qopt"><input type="checkbox" name="popt" value="rush" data-price="90" data-label="@t('photoquote.opt_rush')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.opt_rush')</span></span><span class="qopt__price">@t('photoquote.price_rush')</span></label>
                        </div>
                        {{-- The official certificate exists in EN/FR/NL only, so the DE file is the Dutch one, the
                             closest of the document's own languages. Kept outside the option label so a click opens
                             the PDF instead of toggling the drone checkbox. --}}
                        <p class="field__help u-mt-3"><a href="/assets/certs/drone-a1a3-{{ $locale ?? 'en' }}.pdf" target="_blank" rel="noopener">@t('photoquote.drone_cert_link')</a> · <a href="/assets/certs/drone-uas-operator.pdf" target="_blank" rel="noopener">@t('photoquote.drone_uas_link')</a></p>
                    </fieldset>

                    <fieldset class="qstep r">
                        <legend class="qstep__legend"><span class="qstep__no">03</span><span class="qstep__title">@t('photoquote.step_usage')</span></legend>
                        <div class="qopts qopts--3">
                            <label class="qopt"><input type="radio" name="pusage" value="personal" data-uplift="0" data-label="@t('photoquote.usage_personal')" checked><span class="qopt__body"><span class="qopt__name">@t('photoquote.usage_personal')</span><span class="qopt__note">@t('photoquote.usage_personal_note')</span></span><span class="qopt__price">@t('photoquote.usage_personal_price')</span></label>
                            <label class="qopt"><input type="radio" name="pusage" value="commercial" data-uplift="0.3" data-label="@t('photoquote.usage_commercial')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.usage_commercial')</span><span class="qopt__note">@t('photoquote.usage_commercial_note')</span></span><span class="qopt__price">@t('photoquote.usage_commercial_price')</span></label>
                            <label class="qopt"><input type="radio" name="pusage" value="packaging" data-uplift="0.5" data-label="@t('photoquote.usage_packaging')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.usage_packaging')</span><span class="qopt__note">@t('photoquote.usage_packaging_note')</span></span><span class="qopt__price">@t('photoquote.usage_packaging_price')</span></label>
                        </div>
                        <p class="field__help u-mt-3">@t('photoquote.usage_buyout_note')</p>
                    </fieldset>

                    <fieldset class="qstep r">
                        <legend class="qstep__legend"><span class="qstep__no">04</span><span class="qstep__title">@t('photoquote.step_schedule')</span></legend>
                        <div class="qopts qopts--3">
                            <label class="qopt"><input type="radio" name="pschedule" value="standard" data-mult="1" data-label="@t('photoquote.sched_standard')" checked><span class="qopt__body"><span class="qopt__name">@t('photoquote.sched_standard')</span></span><span class="qopt__price">×1,0</span></label>
                            <label class="qopt"><input type="radio" name="pschedule" value="weekend" data-mult="1.25" data-label="@t('photoquote.sched_weekend')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.sched_weekend')</span><span class="qopt__note">@t('photoquote.sched_weekend_note')</span></span><span class="qopt__price">×1,25</span></label>
                            <label class="qopt"><input type="radio" name="pschedule" value="express" data-mult="1.5" data-label="@t('photoquote.sched_express')"><span class="qopt__body"><span class="qopt__name">@t('photoquote.sched_express')</span><span class="qopt__note">@t('photoquote.sched_express_note')</span></span><span class="qopt__price">×1,5</span></label>
                        </div>
                        {{-- A quantity, not a fixed-price option: the per-person supplement only applies to identity
                             photos, so calendar.js shows the field for that type only. --}}
                        <div class="field u-mt-5" id="pq-persons-field" hidden>
                            <label class="field__label" for="pq-persons">@t('photoquote.persons_label')</label>
                            <input class="field__input" id="pq-persons" name="extra_persons" type="number" min="0" max="20" step="1" value="0" inputmode="numeric" data-per-person="{{ \App\Controller\PhotoBookingController::ID_PHOTO_PER_PERSON }}">
                            <p class="field__help u-mt-2">@t('photoquote.persons_help')</p>
                        </div>
                        <div class="field u-mt-5">
                            <label class="field__label" for="pq-travel">@t('quote.travel_label')</label>
                            <input class="field__input" id="pq-travel" name="travel_km" type="number" min="0" max="2000" step="1" value="0" inputmode="numeric" data-per-km="0.4761">
                            <p class="field__help u-mt-2">@t('photoquote.travel_help')</p>
                        </div>
                    </fieldset>

                </form>

                <aside class="quote__summary" aria-label="@t('photoquote.summary_label')">
                    <div class="quote__summary-bar">@t('photoquote.summary_bar')</div>
                    <div id="pq-live" hidden>
                        <dl class="quote__totals" aria-live="polite">
                            <div class="quote__totals-row quote__totals-row--grand" data-line="net"><dt>@t('quote.total_net')</dt><dd id="pq-net"><em>&mdash;</em></dd></div>
                            <div class="quote__totals-row" data-line="vat"><dt>@t('quote.total_vat')</dt><dd id="pq-vat"><em>&mdash;</em></dd></div>
                            <div class="quote__totals-row" data-line="gross"><dt>@t('quote.total_gross')</dt><dd id="pq-gross"><em>&mdash;</em></dd></div>
                        </dl>
                        <p class="quote__vat-note">@t('quote.vat_note')</p>
                        <div class="breakdown" id="pq-breakdown" aria-live="polite"></div>
                        <div class="quote__deposit">
                            <p class="quote__deposit-title">@t('photoquote.deposit_title')</p>
                            <div class="quote__deposit-row"><span>@t('photoquote.deposit_hold_date')</span><span id="pq-deposit">&mdash;</span></div>
                        </div>
                        <div class="quote__cta">
                            <p class="quote__disclaimer">@t('photoquote.disclaimer')</p>
                            <a class="btn btn--primary" href="#pq-enquiry">@t('photoquote.cta_book') <span class="btn__arrow">&#8594;</span></a>
                        </div>
                    </div>
                    <div id="pq-noscript" class="quote__noscript">@tRaw('photoquote.noscript')</div>
                </aside>
            </div>

    </section>

    <section class="section" id="pq-enquiry" aria-labelledby="pq-enq-h">
        <div class="contact">
            <div>
                <div class="sec-head"><h2 id="pq-enq-h" class="r">@t('photoquote.enquiry_heading')</h2><p class="r">@t('booking.intro')</p></div>
                <div class="contact__success" id="contact-success" tabindex="-1" role="status" @if(!($sent ?? false)) hidden @endif>
                    <div class="toast toast--success u-inline-flex">@t('booking.success')</div>
                    <p class="success-note">@tRaw('booking.success_note', ['galleriesUrl' => route('photography/galleries'), 'btsUrl' => route('photography/behind-the-scenes')])</p>
                </div>
                <form class="contact__form" id="contact-form" action="@route('photography/quote')" method="post" novalidate data-errors-found="@t('booking.errors_found')" @if($sent ?? false) hidden @endif>
                    <input type="hidden" name="_csrf_token" value="{{ $csrfToken ?? '' }}">
                    <input type="hidden" name="form_ts" value="{{ $timeTrapToken ?? '' }}">
                    {{-- calendar.js writes a structured snapshot here (ASCII keys and integers, never free text), so the
                         enquiry keeps every selection without tripping a web application firewall. Empty without JS. --}}
                    <input type="hidden" name="estimate_net" id="pq-est-net" value="">
                    <input type="hidden" name="estimate_gross" id="pq-est-gross" value="">
                    <input type="hidden" name="estimate_type" id="pq-est-type" value="">
                    <input type="hidden" name="estimate_options" id="pq-est-options" value="">
                    <input type="hidden" name="estimate_usage" id="pq-est-usage" value="">
                    <input type="hidden" name="estimate_schedule" id="pq-est-schedule" value="">
                    <input type="hidden" name="estimate_travel" id="pq-est-travel" value="">
                    <input type="hidden" name="estimate_persons" id="pq-est-persons" value="">

                    <p class="form-notice"><span class="form-notice__dot" aria-hidden="true"></span><span>@tRaw('booking.notice')</span></p>

                    <div class="hp" aria-hidden="true"><label>@t('booking.hp_label')<input type="text" name="ref_code" tabindex="-1" autocomplete="new-password"></label></div>

                    @if(isset($errors['form']))
                        <p class="form-error" role="alert">{{ $errors['form'] }}</p>
                    @endif

                    <div class="contact__row">
                        <div class="field"><label class="field__label" for="b-name">@t('booking.label_name')</label><input id="b-name" name="name" type="text" autocomplete="name" required data-error-required="@t('booking.error_name')" value="{{ $old['name'] ?? '' }}" placeholder="@t('booking.ph_name')" @if(isset($errors['name'])) aria-invalid="true" aria-describedby="b-name-err" @endif>@if(isset($errors['name']))<span class="field__error" id="b-name-err">{{ $errors['name'] }}</span>@endif</div>
                        <div class="field"><label class="field__label" for="b-email">@t('booking.label_email')</label><input id="b-email" name="email" type="email" autocomplete="email" required data-error-required="@t('booking.error_email')" data-error-email="@t('booking.error_email')" value="{{ $old['email'] ?? '' }}" placeholder="@t('booking.ph_email')" @if(isset($errors['email'])) aria-invalid="true" aria-describedby="b-email-err" @endif>@if(isset($errors['email']))<span class="field__error" id="b-email-err">{{ $errors['email'] }}</span>@endif</div>
                    </div>
                    <div class="contact__row">
                        <div class="field">
                            <label class="field__label" for="b-type">@t('booking.label_type')</label>
                            <select id="b-type" name="type"><option>@t('booking.type_portrait')</option><option>@t('booking.type_corporate')</option><option>@t('booking.type_automobile')</option><option>@t('booking.type_event')</option><option>@t('booking.type_unsure')</option></select>
                        </div>
                        <div class="field"><label class="field__label" for="b-location">@t('booking.label_location')</label><input id="b-location" name="location" type="text" value="{{ $old['location'] ?? '' }}" placeholder="@t('booking.ph_location')"></div>
                    </div>
                    <div class="field">
                        <span class="field__label">@t('booking.label_date')</span>
                        {{-- calendar.js reads its localized micro-strings from data-label-*
                             (single source of truth in resources/lang). This instance has no
                             lead-time blocking, so the too-soon string is not emitted. --}}
                        <div class="cal" data-calendar data-target="#b-date" data-label-selected="@t('messages.cal_selected')" data-label-prev="@t('messages.cal_prev_month')" data-label-next="@t('messages.cal_next_month')" data-label-double="@t('messages.cal_double_rate')" data-label-standard="@t('messages.cal_standard_rate')" data-label-sunday="@t('messages.cal_sunday_note')"><div class="cal__selected" data-cal-out>@tRaw('booking.cal_note', ['quoteUrl' => route('photography/quote')])</div></div>
                        <input type="hidden" id="b-date" name="date" value="{{ $old['date'] ?? '' }}">
                    </div>
                    <div class="field"><label class="field__label" for="b-brief">@t('booking.label_brief')</label><textarea id="b-brief" name="brief" required data-error-required="@t('booking.error_brief')" placeholder="@t('booking.ph_brief')" @if(isset($errors['brief'])) aria-invalid="true" aria-describedby="b-brief-err" @endif>{{ $old['brief'] ?? '' }}</textarea>@if(isset($errors['brief']))<span class="field__error" id="b-brief-err">{{ $errors['brief'] }}</span>@endif</div>
                    {{-- Invisible self-hosted proof-of-work (managed challenge). Renders nothing when disabled. --}}
                    @shield

                    <div><button class="btn btn--primary" type="submit">@t('booking.submit') <span class="btn__arrow">&#8594;</span></button></div>
                    <div>@include('theme.partials.reviews-button', ['rbUrl' => 'https://g.page/LennyObez', 'rbCount' => '17', 'rbScoreKey' => 'testimonials.rating_google_score', 'rbWordKey' => 'testimonials.rating_google_word', 'rbAriaKey' => 'testimonials.rating_google_aria'])</div>
                </form>
            </div>
            <aside class="contact__aside">
                <div class="contact__card r">
                    <dl class="contact__detail"><dt>@t('booking.detail_phone')</dt><dd><a class="cloak-tel" data-n="32495733136" href="{!! $contact['telHref'] ?? '#' !!}">+32 495 73 31 36</a></dd></dl>
                    <dl class="contact__detail"><dt>@t('booking.detail_based')</dt><dd>@t('booking.detail_based_value')</dd></dl>
                    <dl class="contact__detail"><dt>@t('booking.detail_turnaround')</dt><dd>@t('booking.detail_turnaround_value')</dd></dl>
                    <p class="contact__note">@t('booking.aside_note')</p>
                </div>
            </aside>
        </div>
    </section>

    {{-- Image usage licences: the stable #licences anchor is the acquireLicensePage
         target ("Get this image") for every licensable photograph. --}}
    <section class="section section--alt plans-anchor" id="licences" aria-labelledby="lic-h">
        <div class="sec-head">
            <span class="kicker r"><span class="kicker__index">@t('photoquote.lic_kicker')</span> @t('photoquote.lic_kicker_label')</span>
            <h2 id="lic-h" class="r">@t('photoquote.lic_heading')</h2>
            <p class="r">@t('photoquote.lic_intro')</p>
        </div>
        <div class="feature-cards">
            <article class="feature-card r">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h3 class="feature-card__title">@t('photoquote.lic_1_name')</h3>
                <p class="feature-card__price"><strong>@t('photoquote.lic_1_price')</strong></p>
                <p class="feature-card__desc">@t('photoquote.lic_1_body')</p>
            </article>
            <article class="feature-card r r--d1">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h3 class="feature-card__title">@t('photoquote.lic_2_name')</h3>
                <p class="feature-card__price"><strong>@t('photoquote.lic_2_price')</strong></p>
                <p class="feature-card__desc">@t('photoquote.lic_2_body')</p>
            </article>
            <article class="feature-card r r--d2">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h3 class="feature-card__title">@t('photoquote.lic_3_name')</h3>
                <p class="feature-card__price"><strong>@t('photoquote.lic_3_price')</strong></p>
                <p class="feature-card__desc">@t('photoquote.lic_3_body')</p>
            </article>
            <article class="feature-card r r--d3">
                <span class="feature-card__marker" aria-hidden="true"></span>
                <h3 class="feature-card__title">@t('photoquote.lic_common_heading')</h3>
                <ul class="feature-card__list">
                    <li>@t('photoquote.lic_common_1')</li>
                    <li>@t('photoquote.lic_common_2')</li>
                    <li>@t('photoquote.lic_common_3')</li>
                    <li>@t('photoquote.lic_common_4')</li>
                </ul>
            </article>
        </div>
        <p class="plans-note r u-mt-8">@t('photoquote.lic_site_note')</p>
    </section>

    <section class="section" aria-labelledby="net-h">

            <div class="sec-head"><span class="kicker r"><span class="kicker__index">@t('photoquote.net_kicker')</span> @t('photoquote.net_kicker_label')</span><h2 id="net-h" class="r">@t('photoquote.net_heading')</h2><p class="r">@t('photoquote.net_intro')</p></div>
            <div class="breakdown-viz r">
                <svg class="donut" viewBox="0 0 200 200" role="img" aria-label="@t('photoquote.donut_aria')">
                    <circle class="seg-tax" cx="100" cy="100" r="80" stroke-dasharray="125.7 376.9" transform="rotate(-90 100 100)"></circle>
                    <circle class="seg-soc" cx="100" cy="100" r="80" stroke-dasharray="90.5 412.2" transform="rotate(0 100 100)"></circle>
                    <circle class="seg-pension" cx="100" cy="100" r="80" stroke-dasharray="40.2 462.5" transform="rotate(64.8 100 100)"></circle>
                    <circle class="seg-buffer" cx="100" cy="100" r="80" stroke-dasharray="30.2 472.5" transform="rotate(93.6 100 100)"></circle>
                    <circle class="seg-lic" cx="100" cy="100" r="80" stroke-dasharray="25.1 477.5" transform="rotate(115.2 100 100)"></circle>
                    <circle class="seg-travel" cx="100" cy="100" r="80" stroke-dasharray="20.1 482.5" transform="rotate(133.2 100 100)"></circle>
                    <circle class="seg-oh" cx="100" cy="100" r="80" stroke-dasharray="30.2 472.5" transform="rotate(147.6 100 100)"></circle>
                    <circle class="seg-net" cx="100" cy="100" r="80" stroke-dasharray="140.7 362.0" transform="rotate(169.2 100 100)"></circle>
                    <text class="donut__net" x="100" y="97" text-anchor="middle" font-size="30">28 €</text>
                    <text class="donut__lbl" x="100" y="118" text-anchor="middle" font-size="8" letter-spacing="1.6">@t('photoquote.donut_net_label')</text>
                </svg>
                <ul class="pie-legend">
                    <li><i class="l-tax"></i> @t('photoquote.legend_tax') <span class="amt">25 €</span><b>25%</b></li>
                    <li><i class="l-soc"></i> @t('photoquote.legend_soc') <span class="amt">18 €</span><b>18%</b></li>
                    <li><i class="l-pension"></i> @t('photoquote.legend_pension') <span class="amt">8 €</span><b>8%</b></li>
                    <li><i class="l-buffer"></i> @t('photoquote.legend_buffer') <span class="amt">6 €</span><b>6%</b></li>
                    <li><i class="l-lic"></i> @t('photoquote.legend_lic') <span class="amt">5 €</span><b>5%</b></li>
                    <li><i class="l-travel"></i> @t('photoquote.legend_travel') <span class="amt">4 €</span><b>4%</b></li>
                    <li><i class="l-oh"></i> @t('photoquote.legend_oh') <span class="amt">6 €</span><b>6%</b></li>
                    <li><i class="l-net"></i> @t('photoquote.legend_net') <span class="amt">28 €</span><b>28%</b></li>
                </ul>
            </div>
            <p class="r u-mt-8">@tRaw('photoquote.net_footnote')</p>

    </section>

    <section class="section section--alt" aria-labelledby="ptravel-h">

            <div class="sec-head"><span class="kicker r"><span class="kicker__index">@t('quote.travel_viz_kicker')</span> @t('quote.travel_viz_label')</span><h2 id="ptravel-h" class="r">@t('quote.travel_viz_heading')</h2><p class="r">@t('quote.travel_viz_intro')</p></div>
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
@endsection
