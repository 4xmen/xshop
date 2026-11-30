@props([
    'data' => null,
    'variant' => null,
    'spacing' => null,
    'container' => true,
    'as' => 'section',
])
@php
    $liveKey = $data ? $data->area_name . '_' . $data->part : null;
    $containerClass = $container === true ? (gfx()['container'] ?? 'container') : $container;
@endphp
<{{ $as }} {{ $attributes->class([
    'x-section',
    $data?->part,
    'live-setting' => $data !== null,
    'x-section--' . $variant => $variant && $variant !== 'default',
    'x-section--' . $spacing => $spacing,
]) }} @if($liveKey) data-live="{{ $liveKey }}" @endif>
    @if($containerClass)
        <div class="{{ $containerClass }}">
            {{ $slot }}
        </div>
    @else
        {{ $slot }}
    @endif
</{{ $as }}>
