@props([
    'title' => null,
    'subtitle' => null,
    'eyebrow' => null,
    'actionUrl' => null,
    'actionLabel' => null,
    'level' => 2,
    'size' => null,
    'align' => 'start',
])
@php($tag = (int)$level === 1 && filled($title) ? pageHeading() : 'h' . $level)
@if(filled($title) || filled($subtitle) || filled($eyebrow) || isset($action))
    <header {{ $attributes->class(['x-head', 'x-head--center' => $align === 'center']) }}>
        <div class="x-head__text">
            @if(filled($eyebrow))
                <p class="x-eyebrow">{{ $eyebrow }}</p>
            @endif
            @if(filled($title))
                <{{ $tag }} @class(['x-title', 'x-title--' . $size => $size])>{{ $title }}</{{ $tag }}>
            @endif
            @if(filled($subtitle))
                <p class="x-subtitle">{{ $subtitle }}</p>
            @endif
        </div>
        @isset($action)
            {{ $action }}
        @elseif(filled($actionUrl))
            <a href="{{ $actionUrl }}" class="x-link">
                {{ $actionLabel ?? __('View all') }}
                <i class="ri-arrow-left-line x-flip-ltr" aria-hidden="true"></i>
            </a>
        @endisset
    </header>
@endif
