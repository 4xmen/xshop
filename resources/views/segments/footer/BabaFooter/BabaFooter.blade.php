@include('segments.footer.SiteFooter.SiteFooter', ['data' => $data, 'preset' => [
    'layout' => 'columns',
    'about' => partSetting($data, 'text'),
    'badges' => partSetting($data, 'images'),
    'columns' => [
        ['title' => partSetting($data, 'title1'), 'group' => 'group1', 'limit' => 10, 'chars' => 15, 'hint' => true],
        ['title' => partSetting($data, 'title2'), 'group' => 'group2', 'limit' => 10, 'chars' => 15, 'hint' => true],
        ['title' => partSetting($data, 'title3'), 'group' => 'group3', 'limit' => 10, 'chars' => 15, 'hint' => true],
    ],
    'show_contact' => true,
    'contact_items' => ['tel'],
    'show_social' => true,
]])
