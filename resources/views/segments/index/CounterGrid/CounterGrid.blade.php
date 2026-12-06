<section id='CounterGrid' class='CounterGrid live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Stats: icon, animated number, label --}}
        <ul class="cgr-grid">
            @for($i = 1; $i <= \Resources\Views\Segments\CounterGrid::$count; $i++)
                <li class="cgr-item">
                    <span class="cgr-icon" aria-hidden="true">
                        <i class="{{getSetting($data->area_name.'_'.$data->part.'_icon'.$i)}}"></i>
                    </span>
                    <span class="cgr-number grid-counter" data-min="0"
                          data-max="{{getSetting($data->area_name.'_'.$data->part.'_number'.$i)}}">0</span>
                    <h3 class="cgr-label">{{getSetting($data->area_name.'_'.$data->part.'_title'.$i)}}</h3>
                </li>
            @endfor
        </ul>
    </div>
</section>
