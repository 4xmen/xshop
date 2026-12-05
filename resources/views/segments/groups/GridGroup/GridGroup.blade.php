<section class="GridGroup live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <div class="ggr-grid">
            @foreach(getGroupsSet($data->area_name.'_'.$data->part.'_groups') as $group)
                <a href="{{$group->webUrl()}}" class="ggr-item">
                    <img src="{{$group->imgUrl()}}" alt="" loading="lazy">
                    <div class="ggr-text">
                        <span class="ggr-count">
                            <i class="ri-article-line"></i>
                            {{$group->posts->count()}}
                        </span>
                        <h3 class="ggr-name">{{$group->name}}</h3>
                    </div>
                    <span class="ggr-arrow" aria-hidden="true"><i class="ri-arrow-right-up-line"></i></span>
                </a>
            @endforeach
        </div>
    </div>
</section>
