@php
    $mainLink = partSetting($data, 'main_link');
@endphp
@include('segments.footer.SiteFooter.SiteFooter', ['data' => $data, 'preset' => [
    'layout' => 'columns',
    'lead' => getSetting('subtitle'),
    'about' => partSetting($data, 'text'),
    'cta' => ['label' => partSetting($data, 'main_title'), 'url' => $mainLink ?: '#'],
    'social_contact' => true,
    'show_social' => true,
    'columns' => [
        ['title' => __('Most visits'), 'popular' => 5],
        ['title' => partSetting($data, 'sub_title'), 'pages' => 'pages'],
    ],
    'badges' => null,
    'show_contact' => true,
    'contact_items' => ['tel', 'email'],
    'contact_html' => partSetting($data, 'contact'),
    'powered' => true,
]])
