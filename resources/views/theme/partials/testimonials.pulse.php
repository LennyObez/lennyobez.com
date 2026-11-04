{{-- Social proof for humans only, deliberately without Review or aggregateRating JSON-LD: search engines treat
     reviews a site hosts about itself as self-serving (see App\Support\Testimonials). Rendered only when
     $testimonials is supplied. --}}
@if(!empty($testimonials))
<section class="section" aria-labelledby="tmnls-heading">
    <div class="sec-head">
        @if(!empty($testimonialsKicker))<span class="kicker r"><span class="kicker__index">/</span> {{ $testimonialsKicker }}</span>@endif
        <h2 id="tmnls-heading" class="r">{{ $testimonialsHeading ?? 'Testimonials' }}</h2>
    </div>
    <div class="tmnls__grid">
        @foreach($testimonials as $t)
        <figure class="tmnl">
            <blockquote class="tmnl__quote">{{ $t['text'] }}</blockquote>
            <figcaption class="tmnl__by">
                @if($t['photo'])
                    <img class="tmnl__photo" src="{{ $t['photo'] }}" alt="{{ $t['author'] }}" width="48" height="48" loading="lazy" decoding="async">
                @else
                    <span class="tmnl__photo tmnl__photo--initials" aria-hidden="true">{{ $t['initials'] }}</span>
                @endif
                <span class="tmnl__meta">
                    <span class="tmnl__name">{{ $t['author'] }}</span>
                    @if($t['role'])<span class="tmnl__role">{{ $t['role'] }}</span>@endif
                </span>
            </figcaption>
        </figure>
        @endforeach
    </div>
    @if(!empty($testimonialsMore))
    <a class="link tmnls__more" href="{{ $testimonialsMore }}">@t('testimonials.see_all') <span aria-hidden="true">&#8594;</span></a>
    @endif
</section>
@endif
