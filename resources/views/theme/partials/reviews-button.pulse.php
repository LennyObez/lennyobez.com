{{-- Provider-agnostic reviews link: the visible cells are aria-hidden and the aria-label carries the meaning. No
     review JSON-LD, since self-hosted reviews make a page ineligible for rich results. Takes $rbUrl, $rbCount (a
     literal figure), the i18n keys $rbScoreKey, $rbWordKey and $rbAriaKey, and an optional $rbClass. --}}
<a class="reviews-button {{ $rbClass ?? '' }}" href="{{ $rbUrl }}" target="_blank" rel="noopener" aria-label="@t($rbAriaKey)">
    <span class="reviews-button__rate" aria-hidden="true"><span class="reviews-button__star">&#9733;</span>@t($rbScoreKey)</span>
    <span class="reviews-button__count" aria-hidden="true">{{ $rbCount }} <span class="reviews-button__word">@t($rbWordKey)</span> <span class="reviews-button__ext">&#8599;</span></span>
</a>
