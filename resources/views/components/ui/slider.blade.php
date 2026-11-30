@props([
    'items' => ['xs' => 1],
    'autoplay' => false,
    'interval' => 5000,
    'nav' => true,
    'controls' => false,
    'loop' => true,
    'center' => false,
    'gutter' => 16,
    'edge' => 0,
    'label' => null,
])
@php
    $options = [
        'items' => $items,
        'autoplay' => (bool)$autoplay,
        'interval' => (int)$interval,
        'nav' => (bool)$nav,
        'controls' => (bool)$controls,
        'loop' => (bool)$loop,
        'center' => (bool)$center,
        'gutter' => (int)$gutter,
        'edge' => (int)$edge,
    ];
@endphp
<div {{ $attributes->class(['x-slider']) }} data-x-slider='@json($options)'
     role="region" aria-roledescription="carousel" @if($label) aria-label="{{ $label }}" @endif>
    <div class="x-slider__track">
        {{ $slot }}
    </div>
</div>
