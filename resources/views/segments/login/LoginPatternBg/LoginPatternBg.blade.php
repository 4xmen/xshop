@php
    $pattern = asset('upload/images/' . $data->area_name . '.' . $data->part . '.png');
@endphp
<x-ui.section :data="$data" id="LoginPatternBg" class="content" spacing="flush" :container="false">
    <div id="login-container" style="--login-pattern: url('{{ $pattern }}')">
        @include('segments.login.LoginBigBg.inc.form')
    </div>
</x-ui.section>
