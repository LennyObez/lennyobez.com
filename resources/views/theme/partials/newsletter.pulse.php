{{-- Double opt-in subscribe form protected by CSRF, honeypot and time-trap, working without JavaScript. Tokens
     come from NewsletterFormComposer; callers may override the copy through nlTitleKey and nlSubKey. --}}
<section class="section section--alt">
    <div class="subscribe r">
        <div class="subscribe__head">
            <span class="subscribe__title">@t($nlTitleKey ?? 'blog.subscribe_title')</span>
            <span class="subscribe__sub">@t($nlSubKey ?? 'blog.subscribe_sub')</span>
        </div>

        @if(($nlError ?? '') !== '')
            <p class="form-error" role="alert">{{ $nlError }}</p>
        @endif

        <form class="subscribe__form" action="@route('newsletter.subscribe')" method="post">
            <input type="hidden" name="_csrf_token" value="{{ $nlCsrfToken ?? '' }}">
            <input type="hidden" name="form_ts" value="{{ $nlTimeTrapToken ?? '' }}">

            <div class="hp" aria-hidden="true">
                <label>@t('contact.hp_label')<input type="text" name="ref_code" tabindex="-1" autocomplete="new-password"></label>
            </div>

            <div class="field">
                <label class="field__label" for="nl-email">@t('newsletter.label_email')</label>
                <input id="nl-email" name="email" type="email" autocomplete="email" required placeholder="@t('newsletter.ph_email')" value="{{ $nlOldEmail ?? '' }}" @if(($nlError ?? '') !== '') aria-invalid="true" @endif>
            </div>

            <button class="btn btn--primary" type="submit">@t('blog.subscribe_cta') <span class="btn__arrow">&#8594;</span></button>
        </form>

        <div class="subscribe__alt">
            <span>@t('newsletter.gdpr')</span>
            <a href="/feed.xml">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 11a9 9 0 0 1 9 9"/><path d="M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/></svg>
                @t('blog.rss_link')
            </a>
        </div>
    </div>
</section>
