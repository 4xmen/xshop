@include('segments.footer.SiteFooter.SiteFooter', ['data' => $data, 'preset' => [
    'layout' => 'columns',
    'about' => null,
    'columns' => [
        ['title' => partSetting($data, 'title1'), 'group' => 'group1', 'limit' => 5, 'chars' => 40],
        ['title' => partSetting($data, 'title2'), 'group' => 'group2', 'limit' => 5, 'chars' => 40],
        ['html' => partSetting($data, 'last')],
    ],
    'badges' => null,
    'show_contact' => false,
    'show_social' => true,
]])
