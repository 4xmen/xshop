@php
    $text = partSetting($data, 'text');
@endphp
<x-ui.section :data="$data" spacing="flush" :container="false">
    <div class="spliter-card x-prose">
        {!! $text !!}
    </div>
</x-ui.section>
