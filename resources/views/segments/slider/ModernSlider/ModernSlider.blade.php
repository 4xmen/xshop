@php
    $legacyVariant = partSetting($data, 'variant', 'modern');
@endphp
@include('segments.slider.HeroSlider.HeroSlider', ['data' => $data, 'preset' => ['variant' => in_array($legacyVariant, ['split', 'caption'], true) ? $legacyVariant : 'overlay']])
