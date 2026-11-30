@php
    $variant = partSetting($data, 'variant', 'simple');
    $variant = in_array($variant, ['simple', 'timer'], true) ? $variant : 'simple';
    $date = $variant === 'timer' ? partSetting($data, 'date', null) : null;
@endphp
<x-ui.section :data="$data" @class(['under-page', 'under-page--' . $variant]) spacing="flush" :container="false">
    <div class="under-shell">
        @include('segments.under.SimpleUnderConstruction.inc.body', ['timestamp' => filled($date) ? $date : null])
    </div>
</x-ui.section>
