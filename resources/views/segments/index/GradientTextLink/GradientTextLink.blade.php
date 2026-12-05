<section class='GradientTextLink live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        {{-- Call to action on a gradient band --}}
        <div class="gtl-band">
            <h2 class="gtl-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
            <a class="gtl-btn" href="{{getSetting($data->area_name.'_'.$data->part.'_link')}}">
                {{getSetting($data->area_name.'_'.$data->part.'_btn')}}
                <i class="ri-arrow-right-line"></i>
            </a>
        </div>
    </div>
</section>
