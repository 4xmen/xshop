@php
    $legacyQuery = array_pad(explode(',', (string) (partSetting($data, 'query') ?: '0,id,DESC')), 3, null);
@endphp
@include('segments.products.ProductShelf.ProductShelf', ['data' => $data, 'preset' => ['layout' => 'slider', 'source' => (int) $legacyQuery[0] > 0 ? 'category' : 'latest', 'category' => (int) $legacyQuery[0], 'order' => $legacyQuery[1] ?: 'id', 'dir' => $legacyQuery[2] ?: 'DESC', 'limit' => partSetting($data, 'limit', 10), 'autoplay' => partSetting($data, 'autoplay', true), 'variant' => partSetting($data, 'variant', 'surface'), 'title' => partSetting($data, 'title')]])
