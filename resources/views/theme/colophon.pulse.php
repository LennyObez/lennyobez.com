@extends('theme.layouts.main')

@section('content')
<section class="hero">
    <div class="wrap">
        <span class="kicker r"><span class="kicker__index">/</span> @t('colophon.heading')</span>
        <h1 class="hero__h1 r r--d1">@t('seo.h1_colophon')</h1>
        <p class="hero__lead r r--d2">@t('colophon.intro_lead')</p>
    </div>
</section>

<section class="section u-pt-0 section--prose" aria-labelledby="fw-h">

        <div class="prose r">
            <h2 id="fw-h">@t('colophon.framework_heading')</h2>
            <p>@t('colophon.framework_body')</p>
            <h2>@t('colophon.tokens_heading')</h2>
            <p>@t('colophon.tokens_body')</p>
        </div>
        <div class="stats r u-my-6">
            <div class="stat stat--dev"><span class="stat__value">#0039CB</span><span class="stat__label">@t('colophon.stat_development')</span></div>
            <div class="stat stat--photo"><span class="stat__value">#D4A843</span><span class="stat__label">@t('colophon.stat_photography')</span></div>
            <div class="stat stat--explore"><span class="stat__value">#2D8F47</span><span class="stat__label">@t('colophon.stat_explore')</span></div>
            <div class="stat"><span class="stat__value stat__value--sm">1</span><span class="stat__label">@t('colophon.stat_accent')</span></div>
        </div>
        <div class="code-block r">
            <div class="code-block__bar"><span class="code-block__name">theme.css</span><button class="code-block__copy" type="button" data-code-copy>@t('colophon.copy')</button></div>
            <pre><code data-lang="css"><span class="ln"><span class="tok-com">/* one accent, re-pointed per section */</span></span><span class="ln"><span class="tok-key">[data-section</span>=<span class="tok-str">"photography"</span><span class="tok-key">]</span> {</span><span class="ln">  --accent: <span class="tok-key">var</span>(--color-photo);</span><span class="ln">  --accent-glow: <span class="tok-key">var</span>(--color-photo-glow);</span><span class="ln">}</span></code></pre>
        </div>

</section>

<section class="section section--prose" aria-labelledby="perf-h">

        <div class="prose r">
            <h2 id="perf-h">@t('colophon.perf_heading')</h2>
            <p>@t('colophon.perf_body_1')</p>
            <p>@t('colophon.perf_body_2')</p>
            <h2>@t('colophon.hosting_heading')</h2>
            <p>@t('colophon.hosting_body')</p>
        </div>

</section>

<section class="section section--prose" aria-labelledby="sec-h">

        <div class="prose r"><h2 id="sec-h">@t('colophon.security_heading')</h2><p>@t('colophon.security_body')</p></div>
        <div class="prose r u-mt-6">
            <h3>@t('colophon.forms_heading')</h3>
            <p>@t('colophon.forms_body')</p>
        </div>
        <div class="code-block r u-mt-6">
            <div class="code-block__bar"><span class="code-block__name">headers.conf</span><button class="code-block__copy" type="button" data-code-copy>@t('colophon.copy')</button></div>
            <pre><code data-lang="nginx"><span class="ln">Content-Security-Policy: default-src 'self';</span><span class="ln">  img-src 'self' data:; font-src 'self';</span><span class="ln">  script-src 'self'; style-src 'self'</span><span class="ln">Strict-Transport-Security: max-age=63072000; includeSubDomains; preload</span><span class="ln">X-Content-Type-Options: nosniff</span><span class="ln">Referrer-Policy: strict-origin-when-cross-origin</span><span class="ln">Permissions-Policy: geolocation=(), camera=(), microphone=()</span></code></pre>
        </div>
        <div class="hero__actions r u-mt-12">
            <a class="btn btn--primary" href="@route('development/open-source')">@tRaw('colophon.cta_pulsar')</a>
            <a class="btn btn--secondary" href="@route('development/stack')">@t('colophon.cta_stack')</a>
        </div>

</section>

<section class="section section--prose" aria-labelledby="media-h">

        <div class="prose r">
            <h2 id="media-h">@t('colophon.media_heading')</h2>
            <p>@tRaw('colophon.media_body')</p>
        </div>
        <div class="code-block r u-mt-6">
            <div class="code-block__bar"><span class="code-block__name">picture.html</span><button class="code-block__copy" type="button" data-code-copy>@t('colophon.copy')</button></div>
            <pre><code data-lang="html"><span class="ln">&lt;span class="media" style="--ar: 4 / 5"&gt;</span><span class="ln">  &lt;picture&gt;</span><span class="ln">    &lt;source type="image/avif" srcset="portrait-480.avif 480w, portrait-960.avif 960w" sizes="(max-width: 600px) 100vw, 480px"&gt;</span><span class="ln">    &lt;source type="image/webp" srcset="portrait-480.webp 480w, portrait-960.webp 960w" sizes="(max-width: 600px) 100vw, 480px"&gt;</span><span class="ln">    &lt;img src="portrait-960.jpg" width="960" height="1200" alt="@t('colophon.picture_alt')" loading="lazy" decoding="async"&gt;</span><span class="ln">  &lt;/picture&gt;</span><span class="ln">&lt;/span&gt;</span></code></pre>
        </div>
        <div class="code-block r u-mt-6">
            <div class="code-block__bar"><span class="code-block__name">fonts.css</span><button class="code-block__copy" type="button" data-code-copy>@t('colophon.copy')</button></div>
            <pre><code data-lang="css"><span class="ln"><span class="tok-com">/* preloaded in &lt;head&gt;, swapped, self-hosted woff2 */</span></span><span class="ln">@font-face {</span><span class="ln">  font-family: <span class="tok-str">'Montserrat'</span>;</span><span class="ln">  src: <span class="tok-key">url</span>(/fonts/montserrat-var.woff2) <span class="tok-key">format</span>(<span class="tok-str">'woff2-variations'</span>);</span><span class="ln">  font-weight: 100 900; font-display: swap;</span><span class="ln">}</span></code></pre>
        </div>

</section>
@endsection
