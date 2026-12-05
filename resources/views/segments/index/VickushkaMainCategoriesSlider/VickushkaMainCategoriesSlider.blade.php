@php($mains = getMainCategory())
<section class='VickushkaMainCategoriesSlider live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <h2 class="vik-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>

        {{-- Main categories as tabs --}}
        <div class="vik-tabs" role="tablist">
            @foreach($mains as $k => $category)
                <button type="button" class="vik-tab" role="tab" id="vik-tab-{{$category->id}}"
                        aria-controls="v-cat-{{$category->id}}" aria-selected="{{$k == 0 ? 'true' : 'false'}}"
                        @if($k > 0) tabindex="-1" @endif>
                    <span class="vik-tab-icon"><img src="{{$category->svgUrl()}}" alt=""></span>
                    <span class="vik-tab-name">{{$category->name}}</span>
                </button>
            @endforeach
        </div>

        {{-- One panel of sub-categories per tab --}}
        @foreach($mains as $k => $category)
            <div class="vik-panel" id="v-cat-{{$category->id}}" role="tabpanel" aria-labelledby="vik-tab-{{$category->id}}"
                 @if($k > 0) hidden @endif>
                <div class="vik-panel-head">
                    <div>
                        <h3 class="vik-name">{{$category->name}}</h3>
                        @if(!empty($category->subtitle))
                            <p class="vik-sub">{{$category->subtitle}}</p>
                        @endif
                    </div>
                    <a class="vik-all" href="{{$category->webUrl()}}">
                        {{__("Find more")}}
                        <i class="ri-arrow-right-line"></i>
                    </a>
                </div>
                @if($category->children->isNotEmpty())
                    <ul class="vik-grid">
                        @foreach($category->children as $subCat)
                            <li>
                                <a class="vik-item" href="{{$subCat->webUrl()}}">
                                    <span class="vik-media"><img src="{{$subCat->imgUrl()}}" alt="" loading="lazy"></span>
                                    <span class="vik-item-name">{{$subCat->name}}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endforeach
    </div>
</section>
