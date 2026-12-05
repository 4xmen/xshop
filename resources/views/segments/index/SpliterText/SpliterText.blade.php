<section class='SpliterText live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        {{-- Short text between two rules, used to split page sections --}}
        <div class="spl-row">
            <div class="spl-text">
                {!! getSetting($data->area_name.'_'.$data->part.'_text') !!}
            </div>
        </div>
    </div>
</section>
