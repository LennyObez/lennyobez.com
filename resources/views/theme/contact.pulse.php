@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index">/</span> @t('navigation.contact')</span>
            <h1 class="hero__h1 r r--d1">@t('seo.h1_contact')</h1>
            <p class="hero__lead r r--d2">@t('contact.intro')</p>
            <p class="avail avail--line r r--d3"><span class="avail__dot" aria-hidden="true"></span>@t('navigation.availability')</p>
        </div>
    </section>

    <section class="section u-pt-0" aria-label="@t('contact.heading')">

            <div class="contact">
                <div>
                        <div class="contact__success" id="contact-success" tabindex="-1" role="status" @if(!($sent ?? false)) hidden @endif>
                            <div class="toast toast--success u-inline-flex">@t('contact.success')</div>
                            <p class="success-note">@tRaw('contact.success_note')</p>
                        </div>
                        <form class="contact__form" id="contact-form" action="@route('contact')" method="post" novalidate data-errors-found="@t('contact.errors_found')" @if($sent ?? false) hidden @endif>
                            <input type="hidden" name="_csrf_token" value="{{ $csrfToken ?? '' }}">
                            <input type="hidden" name="form_ts" value="{{ $timeTrapToken ?? '' }}">

                            <p class="form-notice"><span class="form-notice__dot" aria-hidden="true"></span><span>@tRaw('contact.notice')</span></p>

                            <div class="hp" aria-hidden="true">
                                <label>@t('contact.hp_label')<input type="text" name="ref_code" tabindex="-1" autocomplete="new-password"></label>
                            </div>

                            @if(isset($errors['form']))
                                <p class="form-error" role="alert">{{ $errors['form'] }}</p>
                            @endif

                            <div class="contact__row">
                                <div class="field">
                                    <label class="field__label" for="c-name">@t('contact.label_name')</label>
                                    <input id="c-name" name="name" type="text" autocomplete="name" required data-error-required="@t('contact.error_name')" value="{{ $old['name'] ?? '' }}" placeholder="@t('contact.ph_name')" @if(isset($errors['name'])) aria-invalid="true" aria-describedby="c-name-err" @endif>
                                    @if(isset($errors['name']))<span class="field__error" id="c-name-err">{{ $errors['name'] }}</span>@endif
                                </div>
                                <div class="field">
                                    <label class="field__label" for="c-email">@t('contact.label_email')</label>
                                    <input id="c-email" name="email" type="email" autocomplete="email" required data-error-required="@t('contact.error_email')" data-error-email="@t('contact.error_email')" value="{{ $old['email'] ?? '' }}" placeholder="@t('contact.ph_email')" @if(isset($errors['email'])) aria-invalid="true" aria-describedby="c-email-err" @endif>
                                    @if(isset($errors['email']))<span class="field__error" id="c-email-err">{{ $errors['email'] }}</span>@endif
                                </div>
                            </div>

                            <div class="field">
                                <label class="field__label" for="c-intent">@t('contact.label_intent')</label>
                                <select id="c-intent" name="intent">
                                    <option value="dev" @if(($old['intent'] ?? 'dev') === 'dev') selected @endif>@t('contact.intent_dev')</option>
                                    <option value="migration" @if(($old['intent'] ?? '') === 'migration') selected @endif>@t('contact.intent_migration')</option>
                                    <option value="photo" @if(($old['intent'] ?? '') === 'photo') selected @endif>@t('contact.intent_photo')</option>
                                    <option value="explore" @if(($old['intent'] ?? '') === 'explore') selected @endif>@t('contact.intent_explore')</option>
                                    <option value="other" @if(($old['intent'] ?? '') === 'other') selected @endif>@t('contact.intent_other')</option>
                                </select>
                            </div>

                            <div class="field">
                                <label class="field__label" for="c-subject">@t('contact.label_subject')</label>
                                <input id="c-subject" name="subject" type="text" required data-error-required="@t('contact.error_subject')" value="{{ $old['subject'] ?? '' }}" placeholder="@t('contact.ph_subject')" @if(isset($errors['subject'])) aria-invalid="true" aria-describedby="c-subject-err" @endif>
                                @if(isset($errors['subject']))<span class="field__error" id="c-subject-err">{{ $errors['subject'] }}</span>@endif
                            </div>

                            <div class="field">
                                <label class="field__label" for="c-message">@t('contact.label_message')</label>
                                <textarea id="c-message" name="message" required data-error-required="@t('contact.error_message')" placeholder="@t('contact.ph_message')" @if(isset($errors['message'])) aria-invalid="true" aria-describedby="c-message-err" @endif>{{ $old['message'] ?? '' }}</textarea>
                                @if(isset($errors['message']))<span class="field__error" id="c-message-err">{{ $errors['message'] }}</span>@endif
                            </div>

                            {{-- Invisible self-hosted proof-of-work (managed challenge). Renders nothing when disabled. --}}
                            @shield

                            <div><button class="btn btn--primary" type="submit">@t('contact.submit') <span class="btn__arrow">&#8594;</span></button></div>
                        </form>
                </div>

                <aside class="contact__aside">
                    <div class="contact__card r">
                        <dl class="contact__detail"><dt>@t('contact.detail_phone')</dt><dd><a class="cloak-tel" data-n="32495733136" href="{!! $contact['telHref'] ?? '#' !!}">+32 495 73 31 36</a></dd></dl>
                        <dl class="contact__detail"><dt>@t('contact.detail_based')</dt><dd>@t('contact.detail_based_value')</dd></dl>
                        <dl class="contact__detail"><dt>@t('contact.detail_entity')</dt><dd>Obez, Lenny Ind.</dd></dl>
                        <dl class="contact__detail"><dt>@t('contact.detail_languages')</dt><dd>FR &middot; EN</dd></dl>
                        <p class="contact__note">@t('contact.aside_note')</p>
                    </div>
                    @include('theme.partials.reviews-button', ['rbUrl' => 'https://g.page/LennyObez', 'rbCount' => '17', 'rbScoreKey' => 'testimonials.rating_google_score', 'rbWordKey' => 'testimonials.rating_google_word', 'rbAriaKey' => 'testimonials.rating_google_aria'])
                </aside>
            </div>

    </section>
@endsection
