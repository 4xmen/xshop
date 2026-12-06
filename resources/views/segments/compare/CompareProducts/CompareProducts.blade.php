<section class="CompareProducts content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php
        $hTag = findArea($data->area_name)?->use_default ? 'h2' : 'h1';
        $specs = [];
        $values = [];
        foreach ($products as $product) {
            foreach ($product->fullMeta() as $meta) {
                $key = $meta['data']->name;
                $specs[$key] ??= ['label' => $meta['data']->label, 'sort' => $meta['data']->sort];
                $values[$product->id][$key] = $meta['human_value'];
            }
        }
        uasort($specs, fn ($a, $b) => $a['sort'] <=> $b['sort']);
    @endphp
    <div class="{{gfx()['container']}}">
        {{-- Head --}}
        <div class="cp-head">
            <{{$hTag}} class="cp-title">{{$title}}</{{$hTag}}>
            <span class="cp-count">{{count($products)}}</span>
        </div>

        @if(count($products) == 0)
            <p class="cp-empty">
                <i class="ri-scales-3-line" aria-hidden="true"></i>
                {{__("There is nothing to show!")}}
            </p>
        @else
            {{-- Table --}}
            <div class="cp-scroll" style="--cp-cols: {{count($products)}}">
                <table class="cp-table">
                    <thead>
                    <tr>
                        <th class="cp-corner" scope="col"></th>
                        @foreach($products as $product)
                            <th scope="col" class="compare">
                                <div class="cp-product">
                                    <a href="{{route('client.product-compare-toggle',$product->slug)}}" class="cp-remove"
                                       aria-label="{{__("Remove")}}: {{$product->name}}">
                                        <i class="ri-close-line" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{route('client.product',$product->slug)}}" class="cp-img">
                                        <img src="{{$product->originalImageUrl()}}" alt="{{$product->name}}" loading="lazy">
                                    </a>
                                    <a href="{{route('client.product',$product->slug)}}" class="cp-name">{{$product->name}}</a>
                                    <span class="cp-price">{{$product->getPrice()}}</span>
                                    <a href="{{route('client.product-card-toggle',$product->slug)}}" class="cp-add add-to-card">
                                        <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                                        {{__("Add to card")}}
                                    </a>
                                </div>
                            </th>
                        @endforeach
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($specs as $key => $spec)
                        <tr>
                            <th scope="row">{{$spec['label']}}</th>
                            @foreach($products as $product)
                                <td>
                                    @if(isset($values[$product->id][$key]))
                                        {!! $values[$product->id][$key] !!}
                                    @else
                                        <span class="cp-none" aria-hidden="true">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</section>
