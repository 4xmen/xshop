@php
    $mask = 'upload/images/'.$data->area_name.'.'.$data->part.'.svg';
@endphp
<section class='PostModernPosts live-setting' data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading --}}
        <h2 class="pm-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>

        {{-- Posts in a shaped frame --}}
        <div class="pm-grid">
            @foreach(getGroupPostsBySetting($data->area_name.'_'.$data->part.'_group',4) as $post)
                <article class="pm-item">
                    <div class="pm-frame">
                        <img src="{{$post->imgUrl()}}" alt="{{$post->title}}" loading="lazy">
                        @if(file_exists(public_path($mask)))
                            <img src="{{asset($mask)}}" class="pm-mask" alt="">
                        @endif
                    </div>
                    <h3 class="pm-name">
                        <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                    </h3>
                </article>
            @endforeach
        </div>
    </div>
</section>
