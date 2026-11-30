@php
    $mapData = array_map('trim', explode(',', (string) partSetting($data, 'loc')));
@endphp
@include('segments.footer.SiteFooter.SiteFooter', ['data' => $data, 'preset' => [
    'layout' => 'columns',
    'about' => partSetting($data, 'first'),
    'columns' => [
        ['title' => partSetting($data, 'title'), 'html' => partSetting($data, 'last')],
    ],
    'badges' => null,
    'show_contact' => false,
    'show_social' => true,
    'form' => true,
    'map' => [
        'lat' => is_numeric($mapData[0] ?? null) ? $mapData[0] : '35.83266',
        'lng' => is_numeric($mapData[1] ?? null) ? $mapData[1] : '50.99155',
        'zoom' => is_numeric($mapData[2] ?? null) ? $mapData[2] : '13',
        'dark' => (bool) partSetting($data, 'dark'),
    ],
]])
