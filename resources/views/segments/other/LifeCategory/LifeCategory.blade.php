<section class="LifeCategory live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <ul class="lfc-grid">
            @foreach(getCategoriesSet($data->area_name.'_'.$data->part.'_categories') as $category)
                <li>
                    <article class="lfc-card">
                        <div class="lfc-media">
                            <img src="{{$category->imgUrl()}}" alt="{{$category->name}}" loading="lazy">
                            <span class="lfc-count">
                                {{number_format($category->products->count())}} {{__("Products")}}
                            </span>
                        </div>
                        <div class="lfc-body">
                            <h3 class="lfc-name">
                                <a href="{{$category->webUrl()}}">{{$category->name}}</a>
                            </h3>
                            <span class="lfc-go" aria-hidden="true"><i class="ri-arrow-right-up-line"></i></span>
                        </div>
                    </article>
                </li>
            @endforeach
        </ul>
    </div>
</section>
