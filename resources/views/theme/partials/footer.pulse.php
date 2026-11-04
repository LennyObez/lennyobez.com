<footer class="footer" aria-labelledby="footer-heading">
    <h2 id="footer-heading" class="sr-only">@t('navigation.footer_site')</h2>
    <div class="footer__wrap">
        <div class="footer__grid">
            <div class="footer__brand">
                <p class="footer__statement">@tRaw('navigation.footer_statement')</p>
                <a class="btn btn--primary u-mt-5" href="@route('contact')">@t('navigation.get_in_touch') <span class="btn__arrow" aria-hidden="true">&#8594;</span></a>
                <div class="footer__contact">
                    {{-- Legal entity, then address, then contact: Art. XII.6 CDE requires easy, direct and
                         permanent access to the enterprise number, so it is shown to humans, not only in JSON-LD. --}}
                    <span>Obez, Lenny Ind.<br>@t('navigation.footer_enterprise_number')</span>
                    <span>Rue Ste Catherine 12/000A<br>4500 Huy, @t('navigation.country')</span>
                    <a class="cloak-tel" data-n="32495733136" href="{!! $contact['telHref'] ?? '#' !!}">+32 495 73 31 36</a>
                </div>
                {{-- Live pill from FooterStatusComposer (worst recorded status of the
                     day); 'unknown' is the neutral no-data/DB-error fallback and is
                     never shown green (see components.css). --}}
                <a class="footer__sys footer__sys--{{ $systemStatus ?? 'unknown' }}" href="@route('status')">
                    <span class="footer__sys-ping" aria-hidden="true"></span>@t($systemStatusLabel ?? 'navigation.systems_status')
                </a>
                {{-- Real <li> elements: role="listitem" on an <a> would override its link role, and assistive
                     technology would announce list items instead of links. --}}
                <ul class="footer__social" aria-label="@t('navigation.social_label')">
                    <li><a class="footer__soc" href="https://www.linkedin.com/in/lennyobez" target="_blank" rel="me noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a></li>
                    <li><a class="footer__soc" href="https://github.com/LennyObez" target="_blank" rel="me noopener" aria-label="GitHub"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23a11.5 11.5 0 0 1 3-.405c1.02.005 2.04.137 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg></a></li>
                    <li><a class="footer__soc" href="https://www.instagram.com/lennyobez" target="_blank" rel="me noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg></a></li>
                    <li><a class="footer__soc" href="https://www.youtube.com/@LennyObez" target="_blank" rel="me noopener" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a></li>
                    <li><a class="footer__soc" href="https://www.facebook.com/lennyobez" target="_blank" rel="me noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a></li>
                    <li><a class="footer__soc" href="https://x.com/LennyObez" target="_blank" rel="me noopener" aria-label="X"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"/></svg></a></li>
                </ul>
            </div>

            <nav class="footer__col" data-world="development" aria-labelledby="fcol-dev">
                <h3 class="footer__col-head" id="fcol-dev"><i class="dot dot--dev"></i>@t('navigation.footer_development')</h3>
                <ul>
                    <li><a href="@route('development')" aria-label="@t('navigation.footer_development') @t('navigation.overview')">@t('navigation.overview')</a></li>
                    <li><a href="@route('development/case-studies')">@t('navigation.case_studies')</a></li>
                    <li><a href="@route('development/services')" aria-label="@t('navigation.footer_development') @t('navigation.services')">@t('navigation.services')</a></li>
                    <li><a href="@route('development/migration')">@t('navigation.migration')</a></li>
                    <li><a href="@route('development/support')">@t('navigation.support')</a></li>
                    <li><a href="@route('development/stack')">@t('navigation.stack')</a></li>
                    <li><a href="@route('development/open-source')">@t('navigation.open_source')</a></li>
                    <li><a href="@route('quote')">@t('navigation.quote')</a></li>
                </ul>
            </nav>

            <nav class="footer__col" data-world="photography" aria-labelledby="fcol-photo">
                <h3 class="footer__col-head" id="fcol-photo"><i class="dot dot--photo"></i>@t('navigation.footer_photography')</h3>
                <ul>
                    <li><a href="@route('photography')" aria-label="@t('navigation.footer_photography') @t('navigation.overview')">@t('navigation.overview')</a></li>
                    <li><a href="@route('photography/galleries')">@t('navigation.gallery')</a></li>
                    <li><a href="@route('photography/behind-the-scenes')">@t('navigation.behind_the_scenes')</a></li>
                    <li><a href="@route('photography/articles')">@t('navigation.articles')</a></li>
                    <li><a href="@route('photography/services')" aria-label="@t('navigation.footer_photography') @t('navigation.services')">@t('navigation.services')</a></li>
                    <li><a href="@route('photography/quote')">@t('navigation.photo_quote')</a></li>
                </ul>
            </nav>

            <nav class="footer__col" data-world="explore" aria-labelledby="fcol-explore">
                <h3 class="footer__col-head" id="fcol-explore"><i class="dot dot--explore"></i>@t('navigation.footer_explore')</h3>
                <ul>
                    <li><a href="@route('explore')" aria-label="@t('navigation.footer_explore') @t('navigation.overview')">@t('navigation.overview')</a></li>
                    <li><a href="@route('explore/portfolio')">@t('navigation.portfolio')</a></li>
                    <li><a href="@route('explore/locations')">@t('navigation.locations')</a></li>
                    <li><a href="@route('explore/gear')">@t('navigation.gear')</a></li>
                    <li><a href="@route('explore/services')" aria-label="@t('navigation.footer_explore') @t('navigation.services')">@t('navigation.services')</a></li>
                    <li><a href="@route('explore/articles')">@t('navigation.articles')</a></li>
                </ul>
            </nav>

            {{-- data-world here too: without it, hovering this column falls back to the root accent, which is
                 the development blue, instead of the neutral slate the page shows on arrival. --}}
            <nav class="footer__col footer__col--company" data-world="neutral" aria-labelledby="fcol-company">
                <h3 class="footer__col-head footer__col-head--company" id="fcol-company">@t('navigation.footer_company')</h3>
                <ul>
                    <li><a href="@route('home')">@t('navigation.home')</a></li>
                    <li><a href="@route('about')">@t('navigation.about')</a></li>
                    <li><a href="@route('clients')">@t('navigation.clients')</a></li>
                    <li><a href="@route('testimonials')">@t('navigation.testimonials')</a></li>
                    <li><a href="@route('blog')">@t('navigation.blog')</a></li>
                    <li><a href="@route('press')">@t('navigation.press')</a></li>
                    <li><a href="@route('frequently-asked-questions')">@t('navigation.faq')</a></li>
                    <li><a href="@route('service-areas')">@t('navigation.service_areas')</a></li>
                </ul>
            </nav>
        </div>

        <nav class="footer__legal" aria-label="@t('navigation.footer_legal_info')">
            <div class="footer__legal-links">
                <span class="footer__legal-key">@t('navigation.footer_legal_meta')</span>
                <a href="@route('sitemap')">@t('navigation.sitemap')</a>
                <a href="@route('colophon')">@t('navigation.colophon')</a>
                <a href="@route('legal')">@t('navigation.legal')</a>
                <a href="@route('terms-of-sale')">@t('navigation.terms_of_sale')</a>
                <a href="@route('privacy')">@t('navigation.privacy')</a>
                <a href="@route('accessibility')">@t('navigation.accessibility')</a>
            </div>
            @include('theme.partials.lang-switcher', ['variant' => 'footer'])
        </nav>

        {{-- hosted_eu is a verified fact, not marketing: update the string if the hosting ever leaves the EU. --}}
        <p class="footer__attrib">&copy; 2014&ndash;2026 Lenny Obez &middot; @t('navigation.built_with') <a href="@route('development/open-source')">Pulsar</a> &middot; @t('navigation.hosted_eu')</p>
    </div>
</footer>
