<ul class="SiteFooter__social">
    @foreach($items as $item)
        <li>
            <a href="{{$item['href']}}" class="SiteFooter__social-btn" aria-label="{{$item['label']}}" rel="noopener">
                <i class="{{$item['icon']}}" aria-hidden="true"></i>
            </a>
        </li>
    @endforeach
</ul>
