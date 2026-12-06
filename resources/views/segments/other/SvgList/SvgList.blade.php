@php($key = $data->area_name.'_'.$data->part)
<section class="SvgList live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        <ul class="svl-grid">
            @for($i = 1; $i <= 4; $i++)
                @php($icon = 'upload/images/'.$data->area_name.'.'.$data->part.$i.'.svg')
                <li>
                    <a class="svl-item" href="{{getSetting($key.'_link'.$i)}}">
                        <span class="svl-icon">
                            @if(file_exists(public_path($icon)))
                                <img src="{{asset($icon)}}" alt="" loading="lazy">
                            @endif
                        </span>
                        <h3 class="svl-title">{{getSetting($key.'_title'.$i)}}</h3>
                    </a>
                </li>
            @endfor
        </ul>
    </div>
</section>
