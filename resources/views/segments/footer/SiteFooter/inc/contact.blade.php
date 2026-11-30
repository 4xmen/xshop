@if(count($items))
    <ul class="SiteFooter__contact">
        @foreach($items as $item)
            <li>
                <span class="SiteFooter__contact-icon"><i class="{{$item['icon']}}" aria-hidden="true"></i></span>
                <a href="{{$item['href']}}" class="SiteFooter__link" dir="ltr" aria-label="{{$item['name']}}: {{$item['label']}}">{{$item['label']}}</a>
            </li>
        @endforeach
    </ul>
@endif
@if(filled($html))
    <div class="SiteFooter__about">{!! $html !!}</div>
@endif
