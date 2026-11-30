@php
    $layout = partSetting($data, 'layout', 'overlay');
    $layout = in_array($layout, ['overlay', 'split'], true) ? $layout : 'overlay';
    $background = asset('upload/images/' . $data->area_name . '.' . $data->part . '.jpg');
@endphp
<x-ui.section :data="$data" id="LoginBigBg" class="content" spacing="flush" :container="false">
    <div @class(['login-shell', 'login-shell--' . $layout])>
        <div class="login-media">
            <x-ui.image :src="$background" alt="" width="1500" height="1000" :lazy="false"/>
        </div>
        <div class="login-wrap">
            @include('segments.login.LoginBigBg.inc.form')
        </div>
    </div>
</x-ui.section>
