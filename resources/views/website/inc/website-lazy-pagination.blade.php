<div class="row" id="place-holder">
    @for($i = 0; $i < 3; $i++)
    <div class="{{getSetting('grid-class')}}">
        <img class="placeholder-img" src="{{asset('assets/default/placeholder.svg')}}" alt="" aria-hidden="true" width="210" height="297" loading="lazy" decoding="async">
    </div>
    @endfor
</div>
<div id="active-pagination">
    {{$items->withQueryString()->links()}}
</div>
<input type="hidden" id="max-page" value="{{ $items->lastPage() }}">
