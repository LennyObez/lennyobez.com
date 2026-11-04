@extends('theme.layouts.main')

@section('content')
<section class="hero">
    <div class="wrap">
        <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('navigation.clients')</span>
        <h1 class="hero__h1 r r--d1">@t('seo.h1_clients')</h1>
        <p class="hero__lead r r--d2">@t('seo.clients')</p>
        <div class="hero__actions r r--d3">
            <a class="btn btn--primary" href="@route('contact')">@t('navigation.get_in_touch') <span class="btn__arrow">&#8594;</span></a>
        </div>
    </div>
</section>

<section class="section" aria-label="@t('navigation.clients')">
    @if(empty($bySector))
        <p class="muted r">@t('development.clients_empty')</p>
    @else
        @foreach($bySector as $sector => $clients)
        <div class="clients-sector r">
            @if($sector)<h2 class="clients-sector__label">{{ $sector }}</h2>@endif
            <div class="clients">
                @foreach($clients as $client)
                <a class="client client--{{ $client->slug }}" href="{{ $clientsUrl ?? '#' }}/{{ $client->slug }}">
                    <span class="client__tile">@if($client->logoImage)<img class="client__logo" src="{{ $client->logoImage }}" alt="Logo {{ $client->name }}" loading="lazy" decoding="async">@else<span class="client__logo-text" aria-hidden="true">{{ $client->name }}</span>@endif</span>
                    <span class="client__name">{{ $client->name }}</span>
                    @if($client->summary)<span class="client__desc">{{ $client->summary }}</span>@endif
                    <span class="client__country">@include('theme.partials.flag', ['code' => $client->country])<span class="client__country-name">@include('theme.partials.country-name', ['code' => $client->country])</span></span>
                </a>
                @endforeach
            </div>
        </div>
        @endforeach
    @endif
</section>
@endsection
