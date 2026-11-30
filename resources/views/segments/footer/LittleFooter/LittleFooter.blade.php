@include('segments.footer.SiteFooter.SiteFooter', ['data' => $data, 'preset' => [
    'layout' => 'minimal',
    'about' => partSetting($data, 'text'),
    'columns' => [],
    'show_social' => true,
]])
