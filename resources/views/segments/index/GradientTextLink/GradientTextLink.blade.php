@php
    $title = partSetting($data, 'title');
    $btn = partSetting($data, 'btn');
    $link = partSetting($data, 'link');
@endphp
<x-ui.section :data="$data">
    <div class="text-link">
        @if(filled($title))
            <h2 class="x-title x-title--sm text-link__title">{{ $title }}</h2>
        @endif
        @if(filled($btn) && filled($link))
            <x-ui.button :href="$link" variant="light" size="lg">
                {{ $btn }}
            </x-ui.button>
        @endif
    </div>
</x-ui.section>
