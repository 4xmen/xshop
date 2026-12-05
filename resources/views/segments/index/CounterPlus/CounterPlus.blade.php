<section class="CounterPlus live-setting" id="CounterPlus" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Stat cards, each one links somewhere --}}
        <ul class="cpl-grid">
            @for($i = 1; $i <= \Resources\Views\Segments\CounterPlus::$count; $i++)
                <li class="cpl-item">
                    <span class="cpl-icon" aria-hidden="true">
                        <i class="{{getSetting($data->area_name.'_'.$data->part.'_icon'.$i)}}"></i>
                    </span>
                    <span class="cpl-number">
                        <span class="plus-counter" data-min="0"
                              data-max="{{getSetting($data->area_name.'_'.$data->part.'_number'.$i)}}">0</span>+
                    </span>
                    <h3 class="cpl-label">
                        <a href="{{getSetting($data->area_name.'_'.$data->part.'_link'.$i)}}">
                            {{getSetting($data->area_name.'_'.$data->part.'_title'.$i)}}
                        </a>
                    </h3>
                </li>
            @endfor
        </ul>
    </div>
</section>
