@extends('theme.layouts.main')

@section('content')
<section class="hero">
    <div class="wrap">
        <span class="kicker r"><span class="kicker__index">/</span> @t('explore.gear_kicker')</span>
        <h1 class="hero__h1 r r--d1">@t('seo.h1_explore_gear')</h1>
        <p class="hero__lead r r--d2">@t('explore.gear_lead')</p>
    </div>
</section>

{{-- One coherent kit list: four categories (camera, tech, safety, vehicle),
     every published item rendered under the category it belongs to. The drone
     and phone sit under Tech, not Camera. --}}
<section class="section u-pt-0" aria-label="@t('explore.gear_list_label')">

        <div class="stack-groups">
            <div class="stack-group r">
                <div class="stack-group__head">@t('explore.gear_camera')</div>
                @if(empty($cameraGear))
                    <div class="stack-row"><div class="stack-row__why">@t('explore.gear_empty')</div></div>
                @else
                    @foreach($cameraGear ?? [] as $item)
                        <div class="stack-row"><div class="stack-row__name">{{ $item->name ?? '' }}</div><div class="stack-row__why">{{ $item->description ?? '' }}</div></div>
                    @endforeach
                @endif
            </div>
            <div class="stack-group r r--d1">
                <div class="stack-group__head">@t('explore.gear_tech')</div>
                @if(empty($techGear))
                    <div class="stack-row"><div class="stack-row__why">@t('explore.gear_empty')</div></div>
                @else
                    @foreach($techGear ?? [] as $item)
                        <div class="stack-row"><div class="stack-row__name">{{ $item->name ?? '' }}</div><div class="stack-row__why">{{ $item->description ?? '' }}</div></div>
                    @endforeach
                @endif
            </div>
            <div class="stack-group r r--d2">
                <div class="stack-group__head">@t('explore.gear_safety')</div>
                @if(empty($safetyGear))
                    <div class="stack-row"><div class="stack-row__why">@t('explore.gear_empty')</div></div>
                @else
                    @foreach($safetyGear ?? [] as $item)
                        <div class="stack-row"><div class="stack-row__name">{{ $item->name ?? '' }}</div><div class="stack-row__why">{{ $item->description ?? '' }}</div></div>
                    @endforeach
                @endif
            </div>
            <div class="stack-group r r--d3">
                <div class="stack-group__head">@t('explore.gear_vehicle')</div>
                @if(empty($vehicleGear))
                    <div class="stack-row"><div class="stack-row__why">@t('explore.gear_empty')</div></div>
                @else
                    @foreach($vehicleGear ?? [] as $item)
                        <div class="stack-row"><div class="stack-row__name">{{ $item->name ?? '' }}</div><div class="stack-row__why">{{ $item->description ?? '' }}</div></div>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="hero__actions r u-mt-12">
            <a class="btn btn--primary" href="@route('explore/locations')">@t('explore.gear_cta_locations') <span class="btn__arrow">→</span></a>
            <a class="btn btn--secondary" href="@route('explore/portfolio')">@t('explore.gear_cta_photographs')</a>
        </div>

</section>
@endsection
