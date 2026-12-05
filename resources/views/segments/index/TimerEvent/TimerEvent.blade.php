@php($img = 'upload/images/'.$data->area_name.'.'.$data->part.'.jpg')
<section class="TimerEvent live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <div class="tev-card @if(!file_exists(public_path($img))) is-text-only @endif">

            {{-- Event photo --}}
            @if(file_exists(public_path($img)))
                <div class="tev-media">
                    <img src="{{asset($img)}}" alt="{{getSetting($data->area_name.'_'.$data->part.'_title')}}" loading="lazy">
                </div>
            @endif

            {{-- Title, countdown and details --}}
            <div class="tev-body">
                <h2 class="tev-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
                <div class="tev-countdown" role="timer" aria-live="off">
                    <div class="tev-unit"><span class="tev-num" data-unit="d">00</span><small>{{__("Day(s)")}}</small></div>
                    <div class="tev-unit"><span class="tev-num" data-unit="h">00</span><small>{{__("Hour(s)")}}</small></div>
                    <div class="tev-unit"><span class="tev-num" data-unit="m">00</span><small>{{__("Minute(s)")}}</small></div>
                    <div class="tev-unit"><span class="tev-num" data-unit="s">00</span><small>{{__("Second(s)")}}</small></div>
                </div>
                <div class="tev-text">
                    {!! getSetting($data->area_name.'_'.$data->part.'_last') !!}
                </div>
            </div>
        </div>
        <input type="hidden" class="tev-time" id="count-down-time-timestamp" value="{{ getSetting($data->area_name.'_'.$data->part.'_date')}}">
    </div>
</section>
