@php
    $key = $data->area_name.'_'.$data->part;
    $galleries = \App\Models\Gallery::where('status', 1)->orderBy('id')->limit((int) getSetting($key.'_limit') ?: 3)->get();
@endphp
<section class="GridGallery live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        <div class="ggl-head">
            <h2 class="ggl-title">{{getSetting($key.'_title')}}</h2>
            <a href="{{route('client.galleries')}}" class="ggl-more">
                {{__("Find more")}}
                <i class="ri-arrow-right-line"></i>
            </a>
        </div>
        <div class="ggl-grid">
            @foreach($galleries as $gallery)
                <a class="ggl-item" href="{{$gallery->webUrl()}}">
                    <img src="{{$gallery->imgUrl()}}" alt="" loading="lazy">
                    <span class="ggl-icon" aria-hidden="true"><i class="ri-gallery-line"></i></span>
                    <h3 class="ggl-name">{{$gallery->title}}</h3>
                </a>
            @endforeach
        </div>
    </div>
</section>
