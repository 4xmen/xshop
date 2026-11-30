@cache('go_top'. cacheNumber())
<button type="button" id="SimpleGoTop" class="SimpleGoTop live-setting"
        data-live="{{$data->area_name.'_'.$data->part}}" aria-label="{{__('Back to top')}}">
    <i class="{{getSetting($data->area_name.'_'.$data->part.'_icon') ?: 'ri-arrow-up-line'}}" aria-hidden="true"></i>
</button>
@endcache
