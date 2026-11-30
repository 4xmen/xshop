@php
    $variant = partSetting($data, 'variant', 'primary');
    $variant = in_array($variant, ['primary', 'secondary', 'gradient', 'surface'], true) ? $variant : 'primary';
    $title = partSetting($data, 'title');
    $btn = partSetting($data, 'btn');
    $link = partSetting($data, 'link');
@endphp
<x-ui.section :data="$data" :variant="in_array($variant, ['primary', 'secondary', 'surface'], true) ? $variant : 'default'"
              class="text-link--{{ $variant }}">
    <div class="text-link">
        @if(filled($title))
            <h2 class="x-title x-title--sm text-link__title">{{ $title }}</h2>
        @endif
        @if(filled($btn) && filled($link))
            <x-ui.button :href="$link" :variant="$variant === 'surface' ? 'primary' : 'light'" size="lg">
                {{ $btn }}
            </x-ui.button>
        @endif
    </div>
</x-ui.section>
