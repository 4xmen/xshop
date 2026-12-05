@php
    $key = $data->area_name.'_'.$data->part;
    $cats = getCategorySubCatsBySetting($key.'_category');
    if (count($cats) == 0) {
        $cats = \App\Models\Category::where('id', getSetting($key.'_category'))->get();
    }
@endphp
<section class="TalWaveProducts live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading and category tabs --}}
        <div class="tw-head">
            <h2 class="tw-title">{{getSetting($key.'_title')}}</h2>
            @if(count($cats) > 1)
                <div class="tw-tabs" role="tablist">
                    @foreach($cats as $k => $cat)
                        <button type="button" role="tab" class="tw-tab"
                                id="{{$key}}-tab-{{$cat->id}}" aria-controls="{{$key}}-pane-{{$cat->id}}"
                                aria-selected="{{$k == 0 ? 'true' : 'false'}}" tabindex="{{$k == 0 ? 0 : -1}}">
                            {{$cat->name}}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- One grid of product cards per category --}}
        @foreach($cats as $k => $cat)
            <div class="tw-pane" role="tabpanel" id="{{$key}}-pane-{{$cat->id}}"
                 aria-labelledby="{{$key}}-tab-{{$cat->id}}" @if($k != 0) hidden @endif>
                <div class="tw-grid">
                    @foreach($cat->products()->where('status',1)->orderByDesc('id')->limit(4)->get() as $product)
                        @include(\App\Models\Area::where('name','product-grid')->first()->defPart(),compact('product'))
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
