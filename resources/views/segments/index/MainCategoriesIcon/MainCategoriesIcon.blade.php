<section class='MainCategoriesIcon live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <h2 class="mci-title">{{getSetting($part->area_name . '_' . $part->part.'_title')}}</h2>

        {{-- Icon tiles for the main categories --}}
        <ul class="mci-grid">
            @foreach(getMainCategory(getSetting($part->area_name . '_' . $part->part.'_limit')) as $category)
                <li>
                    <a class="mci-tile" href="{{$category->webUrl()}}">
                        <span class="mci-icon">
                            <img src="{{$category->svgUrl()}}" alt="" loading="lazy">
                        </span>
                        <span class="mci-name">{{$category->name}}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
