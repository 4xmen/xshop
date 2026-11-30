@props([
    'src' => null,
    'alt' => '',
    'width' => null,
    'height' => null,
    'lazy' => true,
    'sizes' => null,
])
@if(filled($src))
    <img src="{{ $src }}" alt="{{ $alt }}"
         @if($width) width="{{ $width }}" @endif
         @if($height) height="{{ $height }}" @endif
         @if($sizes) sizes="{{ $sizes }}" @endif
         loading="{{ $lazy ? 'lazy' : 'eager' }}"
         @unless($lazy) fetchpriority="high" @endunless
         decoding="async" {{ $attributes }}>
@endif
