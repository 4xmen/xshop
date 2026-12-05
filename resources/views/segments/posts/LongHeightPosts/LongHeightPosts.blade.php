@php
    $key = $data->area_name.'_'.$data->part;
    $group = getGroupBySetting($key.'_group');
    $bg = 'upload/images/'.$data->area_name.'.'.$data->part.'.jpg';
@endphp
<section class='LongHeightPosts live-setting' data-live="{{$key}}"
         @if(file_exists(public_path($bg))) style="--lh-bg: url('{{asset($bg)}}')" @endif>
    <div class="{{gfx()['container']}}">

        {{-- Heading --}}
        @if($group)
            <div class="lh-head">
                <h2 class="lh-title">
                    <a href="{{$group->webUrl()}}">{{$group->name}}</a>
                </h2>
            </div>
        @endif

        {{-- Tall post tiles --}}
        <div class="lh-grid">
            @foreach(getGroupPostsBySetting($key.'_group',4) as $post)
                <article class="lh-tile">
                    <img src="{{$post->imgUrl()}}" alt="{{$post->title}}" loading="lazy">
                    <div class="lh-text">
                        <h3 class="lh-name">
                            <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                        </h3>
                        @if($post->subtitle)
                            <p class="lh-sub">{{$post->subtitle}}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Group subtitle and link --}}
        @if($group)
            <div class="lh-foot">
                @if($group->subtitle)
                    <p class="lh-note">{{$group->subtitle}}</p>
                @endif
                <a href="{{$group->webUrl()}}" class="lh-more">
                    {{getSetting($key.'_btn')}}
                    <i class="ri-arrow-right-line"></i>
                </a>
            </div>
        @endif
    </div>
</section>
