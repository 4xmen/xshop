<ul class="hm-links">
    @foreach($hmList as $item)
        @php($hmSubs = ($item->meta == null && $item->dest != null && in_array($item->menuable_type, [\App\Models\Group::class, \App\Models\Category::class])) ? $item->dest->children()->where('hide',false)->get() : collect())
        <li class="hm-item @if($hmSubs->count()) has-sub @endif">
            <a class="hm-link" href="{{$item->webUrl()}}">
                {{$item->title}}
                @if($hmSubs->count())
                    <i class="ri-arrow-down-s-line hm-caret"></i>
                @endif
            </a>
            @if($hmSubs->count())
                <button type="button" class="hm-expand" aria-expanded="false" aria-label="{{$item->title}}">
                    <i class="ri-arrow-down-s-line"></i>
                </button>
                <ul class="hm-sub">
                    @foreach($hmSubs as $itm)
                        <li>
                            <a href="{{$itm->webUrl()}}">{{$itm->name}}</a>
                            @php($hmGrand = $itm->children()->where('hide',false)->get())
                            @if($hmGrand->count())
                                <ul>
                                    @foreach($hmGrand as $subItem)
                                        <li>
                                            <a href="{{$subItem->webUrl()}}">{{$subItem->name}}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </li>
    @endforeach
</ul>
