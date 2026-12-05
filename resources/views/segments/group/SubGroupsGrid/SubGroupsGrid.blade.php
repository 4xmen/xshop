@php($children = $group->children)
<section class="SubGroupsGrid content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        @if($children->count() > 0)
            <h2 class="sgg-title">{{__("Sub groups")}}</h2>
            <ul class="sgg-grid">
                @foreach($children as $subGroup)
                    <li>
                        <a class="sgg-card" href="{{$subGroup->webUrl()}}">
                            <img src="{{$subGroup->imgUrl()}}" alt="" loading="lazy">
                            <span class="sgg-name">{{$subGroup->name}}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
