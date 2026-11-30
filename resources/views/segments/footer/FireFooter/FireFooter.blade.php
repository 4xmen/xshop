@include('segments.footer.SiteFooter.SiteFooter', ['data' => $data, 'preset' => [
    'layout' => 'columns',
    'about' => nl2br(e(partSetting($data, 'text'))),
    'columns' => [
        ['title' => partSetting($data, 'title2'), 'group' => 'group', 'limit' => 5, 'chars' => 40],
        ['html' => partSetting($data, 'last')],
    ],
    'badges' => null,
    'show_contact' => false,
    'show_social' => true,
]])
