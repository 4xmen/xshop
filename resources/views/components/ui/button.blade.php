@props([
    'href' => null,
    'variant' => 'primary',
    'size' => null,
    'icon' => null,
    'iconEnd' => null,
    'block' => false,
    'type' => 'button',
])
@php
    $classes = [
        'x-btn',
        'x-btn--' . $variant => $variant !== 'primary',
        'x-btn--' . $size => $size,
        'x-btn--block' => $block,
        'x-btn--icon' => $slot->isEmpty() && $icon,
    ];
@endphp
@if($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        @if($icon)<i class="{{ $icon }}" aria-hidden="true"></i>@endif
        {{ $slot }}
        @if($iconEnd)<i class="{{ $iconEnd }}" aria-hidden="true"></i>@endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
        @if($icon)<i class="{{ $icon }}" aria-hidden="true"></i>@endif
        {{ $slot }}
        @if($iconEnd)<i class="{{ $iconEnd }}" aria-hidden="true"></i>@endif
    </button>
@endif
