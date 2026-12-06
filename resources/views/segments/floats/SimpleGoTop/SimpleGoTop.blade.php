@cache('go_top'. cacheNumber())
<button type="button" id="SimpleGoTop" aria-label="{{__("Go to top")}}" title="{{__("Go to top")}}">
    <i class="{{getSetting($data->area_name.'_'.$data->part.'_icon') ?: 'ri-arrow-up-line'}}"></i>
</button>
@endcache
