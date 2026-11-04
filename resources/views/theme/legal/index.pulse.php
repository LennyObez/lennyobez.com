@extends('theme.layouts.main')

@section('content')
    <section class="hero">
        <div class="wrap">
            <span class="kicker r"><span class="kicker__index">/</span> @t('navigation.legal')</span>
            <h1 class="hero__h1 r r--d1">@t('legal.page_heading')</h1>
            <p class="hero__lead r r--d2">@t('legal.page_intro')</p>
        </div>
    </section>

    {{-- One legal document, three parts. A single .section--prose (so the whole
         page shares one vertical rhythm instead of three stacked full-height
         sections) with the anchor ids carried on the h2 headings. --}}
    <section class="section u-pt-0 section--prose" aria-label="@t('legal.page_heading')">
        <div class="prose r">
            <h2 id="legal-notice">@t('legal.identity_heading')</h2>
            <p>@t('legal.identity_intro')</p>
            <dl class="contact__detail"><dt>@t('legal.identity_editor_label')</dt><dd>@t('legal.identity_editor_value')</dd></dl>
            <dl class="contact__detail"><dt>@t('legal.identity_entity_label')</dt><dd>@t('legal.identity_entity_value')</dd></dl>
            <dl class="contact__detail"><dt>@t('legal.identity_address_label')</dt><dd>@t('legal.identity_address_value')</dd></dl>
            <dl class="contact__detail"><dt>@t('legal.identity_email_label')</dt><dd><a class="cloak-mail" data-u="contact" data-d="lennyobez.com" href="{!! $contact['mailHref'] !!}">{!! $contact['mailText'] !!}</a></dd></dl>
            <dl class="contact__detail"><dt>@t('legal.identity_phone_label')</dt><dd><a class="cloak-tel" data-n="32495733136" href="{!! $contact['telHref'] !!}">+32 495 73 31 36</a></dd></dl>
            <dl class="contact__detail"><dt>@t('legal.identity_bce_label')</dt><dd>@t('legal.identity_bce_value')</dd></dl>
            <dl class="contact__detail"><dt>@t('legal.identity_vat_label')</dt><dd>@t('legal.identity_vat_value')</dd></dl>
            <dl class="contact__detail"><dt>@t('legal.identity_hosting_label')</dt><dd>@t('legal.identity_hosting_value')</dd></dl>

            {{-- Art. XII.6 §1 CDE requires the supervisory authority whenever the
                 activity is subject to an authorisation regime. Drone work is: it falls
                 under EU 2019/947 and the Belgian Civil Aviation Authority. --}}
            <h2 id="supervision">@t('legal.supervision_heading')</h2>
            <p>@t('legal.supervision_intro')</p>
            <dl class="contact__detail"><dt>@t('legal.supervision_authority_label')</dt><dd>@t('legal.supervision_authority_value')</dd></dl>
            <dl class="contact__detail"><dt>@t('legal.supervision_operator_label')</dt><dd>BELv58v5sfl69hk1 &middot; <a href="/assets/certs/drone-uas-operator.pdf" target="_blank" rel="noopener">@t('legal.supervision_document')</a></dd></dl>
            <dl class="contact__detail"><dt>@t('legal.supervision_pilot_label')</dt><dd>BEL-RP-x8rvdlvpqu90 &middot; <a href="/assets/certs/drone-a1a3-{{ $locale ?? 'en' }}.pdf" target="_blank" rel="noopener">@t('legal.supervision_document')</a></dd></dl>

            <h2 id="insurance">@t('legal.insurance_heading')</h2>
            <p>@tRaw('legal.insurance_body')</p>

            <h2 id="disputes">@t('legal.disputes_heading')</h2>
            <p>@tRaw('legal.disputes_body')</p>

            {{-- Privacy and terms are pointers to their own pages rather than a shorter copy, so this page
                 duplicates nothing and can be indexed. --}}
            <h2 id="privacy">@t('legal.privacy_title')</h2>
            <p>@tRaw('legal.privacy_pointer')</p>

            <h2 id="terms">@t('legal.terms_title')</h2>
            <p>@tRaw('legal.terms_pointer')</p>
        </div>
    </section>
@endsection
