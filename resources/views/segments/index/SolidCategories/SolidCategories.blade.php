<section class="SolidCategories live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        {{-- Bento of four category tiles --}}
        <div class="sld-grid">
            @foreach(getCategoriesSet($data->area_name.'_'.$data->part.'_categories') as $category)
                <a class="sld-item" href="{{$category->webUrl()}}">
                    <img src="{{$category->imgUrl()}}" alt="{{$category->name}}" loading="lazy">
                    <div class="sld-text">
                        <h3 class="sld-name">{{$category->name}}</h3>
                        @if(!empty($category->subtitle))
                            <span class="sld-sub">{{$category->subtitle}}</span>
                        @endif
                    </div>
                    <span class="sld-arrow" aria-hidden="true"><i class="ri-arrow-right-up-line"></i></span>
                </a>
            @endforeach
        </div>
    </div>
</section>
