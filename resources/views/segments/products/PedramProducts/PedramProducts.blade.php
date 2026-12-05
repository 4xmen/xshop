@php
    $key = $data->area_name.'_'.$data->part;
    $cats = getCategorySubCatsBySetting($key.'_category');
    if (count($cats) == 0) {
        $cats = \App\Models\Category::where('id', getSetting($key.'_category'))->get();
    }
    $decor = [];
    foreach (['1', '2'] as $n) {
        $file = 'upload/images/'.$data->area_name.'.'.$data->part.$n.'.png';
        if (file_exists(public_path($file))) {
            $decor[$n] = asset($file);
        }
    }
@endphp
<section class="PedramProducts live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        <div class="pp-panel">

            {{-- Decorative images --}}
            @isset($decor['1'])
                <img src="{{$decor['1']}}" alt="" class="pp-decor pp-decor-start" aria-hidden="true">
            @endisset
            @isset($decor['2'])
                <img src="{{$decor['2']}}" alt="" class="pp-decor pp-decor-end" aria-hidden="true">
            @endisset

            {{-- Heading and category tabs --}}
            <div class="pp-head">
                <h2 class="pp-title">{{getSetting($key.'_title')}}</h2>
                @if(count($cats) > 1)
                    <div class="pp-tabs" role="tablist">
                        @foreach($cats as $k => $cat)
                            <button type="button" role="tab" class="pp-tab"
                                    id="{{$key}}-tab-{{$cat->id}}" aria-controls="{{$key}}-pane-{{$cat->id}}"
                                    aria-selected="{{$k == 0 ? 'true' : 'false'}}" tabindex="{{$k == 0 ? 0 : -1}}">
                                {{$cat->name}}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- One list of products per category --}}
            @foreach($cats as $k => $cat)
                <div class="pp-pane" role="tabpanel" id="{{$key}}-pane-{{$cat->id}}"
                     aria-labelledby="{{$key}}-tab-{{$cat->id}}" @if($k != 0) hidden @endif>
                    <div class="pp-list">
                        @foreach($cat->products()->where('status',1)->orderByDesc('id')->limit(6)->get() as $product)
                            <a class="pp-item" href="{{$product->webUrl()}}">
                                <span class="pp-thumb">
                                    <img src="{{$product->thumbUrl()}}" alt="{{$product->name}}" loading="lazy">
                                </span>
                                <span class="pp-info">
                                    <span class="pp-name">{{$product->name}}</span>
                                    <span class="pp-excerpt">{{strip_tags($product->excerpt)}}</span>
                                </span>
                                <span class="pp-price">{{$product->getPrice()}}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
