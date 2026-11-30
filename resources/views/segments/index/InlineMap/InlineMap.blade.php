@php
    $loc = array_map('trim', explode(',', (string) partSetting($data, 'loc', '')));
    $lat = is_numeric($loc[0] ?? null) ? (float) $loc[0] : 35.83266;
    $lng = is_numeric($loc[1] ?? null) ? (float) $loc[1] : 50.99155;
    $zoom = is_numeric($loc[2] ?? null) ? (int) $loc[2] : 13;
    $title = partSetting($data, 'title');
    $link = partSetting($data, 'link');
@endphp
<x-ui.section :data="$data" id="InlineMap" spacing="flush" :container="false">
    @if(filled($title))
        <div class="{{ gfx()['container'] ?? 'container' }}">
            <h2 class="x-title x-title--sm map-title">
                @if(filled($link))
                    <a href="{{ $link }}">{{ $title }}</a>
                @else
                    {{ $title }}
                @endif
            </h2>
        </div>
    @endif
    <div id="mapContainer" @class(['map-container', 'dark-mode' => partSetting($data, 'dark')]) role="region"
         aria-label="{{ filled($title) ? $title : __('Map') }}"></div>
    <input type="hidden" id="maplat" value="{{ $lat }}">
    <input type="hidden" id="maplng" value="{{ $lng }}">
    <input type="hidden" id="mapzoom" value="{{ $zoom }}">
</x-ui.section>
