@php
    $style = partSetting($data, 'variant', 'bar');
@endphp
@include('segments.menu.SiteHeader.SiteHeader', ['data' => $data, 'preset' => ['variant' => 'default', 'logo' => 'svg', 'sticky' => $style !== 'bar', 'icons' => true, 'search' => true]])
