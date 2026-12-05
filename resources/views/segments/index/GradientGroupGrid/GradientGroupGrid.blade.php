<section class="GradientGroupGrid live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading --}}
        <div class="ggg-head">
            <h2 class="ggg-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
            <p class="ggg-sub">{{getSetting($data->area_name.'_'.$data->part.'_subtitle')}}</p>
        </div>

        {{-- Gradient cards for each sub-group --}}
        <div class="ggg-grid">
            @foreach(getSubGroupSetting($part->area_name . '_' . $part->part.'_group') as $group)
                <article class="ggg-card">
                    <div class="ggg-media">
                        <img src="{{$group->imgUrl()}}" alt="{{$group->name}}" loading="lazy">
                    </div>
                    <div class="ggg-body">
                        <h3 class="ggg-name">{{$group->name}}</h3>
                        @if(!empty($group->subtitle))
                            <p class="ggg-text">{{$group->subtitle}}</p>
                        @endif
                        <a class="ggg-link" href="{{$group->webUrl()}}">
                            {{getSetting($data->area_name.'_'.$data->part.'_btn')}}
                            <i class="ri-arrow-right-line"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
