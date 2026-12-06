@php($children = $category->children)
<section class="SubCategoriesGrid content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        @if($children->count() > 0)
            <h2 class="scg-title">{{__("Sub categories")}}</h2>
            <ul class="scg-grid">
                @foreach($children as $subCat)
                    <li>
                        <a class="scg-card" href="{{$subCat->webUrl()}}">
                            <span class="scg-media">
                                <img src="{{$subCat->imgUrl()}}" alt="" loading="lazy">
                            </span>
                            <span class="scg-name">{{$subCat->name}}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
