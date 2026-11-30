@include('segments.footer.SiteFooter.SiteFooter', ['data' => $data, 'preset' => [
    'layout' => 'simple',
    'about' => partSetting($data, 'text'),
    'columns' => [],
    'badges' => null,
    'show_social' => true,
]])
