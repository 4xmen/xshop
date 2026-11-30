@php
    $layout = partSetting($data, 'layout', 'center') === 'pin' ? 'pin' : 'center';
    $image = $bg ?? asset('upload/images/' . $data->area_name . '.' . $data->part . '.jpg');
@endphp
<header class="ParallaxHeader ParallaxHeader--{{ $layout }} live-setting" data-live="{{ $data->area_name . '_' . $data->part }}"
        style="background-image: url('{{ $image }}')">
    <div class="ParallaxHeader__inner {{ gfx()['container'] }}">
        <div class="ParallaxHeader__text">
            @php($hTag = filled($title ?? null) ? pageHeading() : 'p')<{{ $hTag }} class="ParallaxHeader__title">{{ $title ?? '' }}</{{ $hTag }}>
            @if(filled($subtitle ?? null))
                <p class="ParallaxHeader__subtitle">{{ $subtitle }}</p>
            @endif
        </div>
        @if($layout === 'pin')
            <div class="ParallaxHeader__pin fake-container" aria-hidden="true"></div>
        @endif
    </div>
</header>
