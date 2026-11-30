<header class="SimpleHeader live-setting" data-live="{{ $data->area_name . '_' . $data->part }}">
    <div class="SimpleHeader__inner {{ gfx()['container'] }}">
        @php($hTag = filled($title ?? null) ? pageHeading() : 'p')<{{ $hTag }} class="SimpleHeader__title">{{ $title ?? '' }}</{{ $hTag }}>
        @if(filled($subtitle ?? null))
            <p class="SimpleHeader__subtitle">{{ $subtitle }}</p>
        @endif
    </div>
</header>
