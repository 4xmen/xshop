<ul @class(['SiteHeader__social', 'SiteHeader__social--drawer' => $drawer ?? false])>
    @foreach($socials as $network => $link)
        <li>
            <a href="{{ $link }}" class="SiteHeader__icon" rel="noopener" aria-label="{{ ucfirst($network) }}">
                <i class="ri-{{ $network }}-line" aria-hidden="true"></i>
            </a>
        </li>
    @endforeach
</ul>
