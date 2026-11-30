@php
    $shop = (bool) partSetting($data, 'btn', true);
@endphp
@include('segments.menu.SiteHeader.SiteHeader', ['data' => $data, 'preset' => ['variant' => 'centered', 'logo' => 'png', 'social' => true, 'search' => true, 'cta_title' => $shop ? partSetting($data, 'title', __('Shop')) : '', 'cta_link' => route('client.products')]])
