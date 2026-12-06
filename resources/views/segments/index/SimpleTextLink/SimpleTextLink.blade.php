<section class='SimpleTextLink live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        {{-- One-line announcement with a button --}}
        <div class="stl-bar">
            <h2 class="stl-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
            <a class="stl-btn" href="{{getSetting($data->area_name.'_'.$data->part.'_link')}}">
                {{getSetting($data->area_name.'_'.$data->part.'_btn')}}
                <i class="ri-arrow-right-line"></i>
            </a>
        </div>
    </div>
</section>
