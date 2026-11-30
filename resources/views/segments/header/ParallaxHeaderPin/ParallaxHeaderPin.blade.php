@php
    $image = $bg ?? asset('upload/images/' . $data->area_name . '.' . $data->part . '.jpg');
@endphp
<header class="ParallaxHeaderPin live-setting" data-live="{{ $data->area_name . '_' . $data->part }}"
        style="background-image: url('{{ $image }}')">
    <div class="ParallaxHeaderPin__inner {{ gfx()['container'] }}">
        <div class="ParallaxHeaderPin__text">
            @php($hTag = filled($title ?? null) ? pageHeading() : 'p')<{{ $hTag }} class="ParallaxHeaderPin__title">{{ $title ?? '' }}</{{ $hTag }}>
            @if(filled($subtitle ?? null))
                <p class="ParallaxHeaderPin__subtitle">{{ $subtitle }}</p>
            @endif
        </div>
        <div class="ParallaxHeaderPin__pin fake-container" aria-hidden="true"></div>
    </div>
</header>
