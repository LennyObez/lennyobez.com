{{-- FAQ section. Visible, concise Q/A (h2 > h3) drive featured snippets / PAA;
     the FAQPage JSON-LD is emitted in the head from $faqJsonLd. Rendered only
     when the controller supplies $faq. --}}
@if(!empty($faq))
<section class="faq" aria-labelledby="{{ $faqId ?? 'faq-heading' }}">
    <h2 id="{{ $faqId ?? 'faq-heading' }}" class="faq__heading">{{ $faqHeading ?? 'FAQ' }}</h2>
    <div class="faq__list">
        @foreach($faq as $item)
        <details class="faq__item">
            <summary class="faq__q"><h3>{{ $item['q'] }}</h3></summary>
            <div class="faq__a"><p>{{ $item['a'] }}</p></div>
        </details>
        @endforeach
    </div>
</section>
@endif
