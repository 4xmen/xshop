@php
    $gif = 'upload/images/PreloaderImage.gif';
@endphp
<div id="PreloaderImage" role="status" aria-live="polite">
    <span class="pi-frame">
        <img src="{{asset($gif)}}?v={{@filemtime(public_path($gif))}}" alt="" width="256" height="256">
    </span>
    <span class="visually-hidden">{{__('Loading...')}}</span>
</div>
