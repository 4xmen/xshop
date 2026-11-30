<section class="HodHeader live-setting" data-live="{{ $data->area_name . '_' . $data->part }}">
    <div class="HodHeader__inner {{ gfx()['container'] }}">
        <div class="HodHeader__text">
            @php($hTag = filled($title ?? null) ? pageHeading() : 'p')<{{ $hTag }} class="HodHeader__title">{{ $title ?? '' }}</{{ $hTag }}>
            @if(filled($subtitle ?? null))
                <p class="HodHeader__subtitle">{{ $subtitle }}</p>
            @endif
        </div>
        <a href="{{ route('client.welcome') }}" class="HodHeader__logo" id="hod-logo">
            <x-ui.image :src="asset('upload/images/logo.png')" :alt="config('app.name')" width="75" height="75" :lazy="false"/>
        </a>
    </div>
</section>
