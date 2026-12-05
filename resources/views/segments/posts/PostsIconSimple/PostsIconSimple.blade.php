@php
    $key = $data->area_name.'_'.$data->part;
    $group = getGroupBySetting($key);
@endphp
<section class='PostsIconSimple live-setting' data-live="{{$key}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading --}}
        @if($group)
            <div class="pis-head">
                <h2 class="pis-title">
                    <a href="{{$group->webUrl()}}">{{$group->name}}</a>
                </h2>
                @if($group->description)
                    <p class="pis-desc">{{strip_tags($group->description)}}</p>
                @endif
            </div>
        @endif

        {{-- Icon cards --}}
        <div class="pis-grid">
            @foreach(getGroupPostsBySetting($key, getSetting($key.'_limit') ?: 3) as $post)
                <article class="pis-card">
                    <span class="pis-icon" aria-hidden="true">
                        <i class="{{$post->icon ?: 'ri-article-line'}}"></i>
                    </span>
                    <h3 class="pis-name">
                        <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                    </h3>
                    @if($post->subtitle)
                        <p class="pis-sub">{{$post->subtitle}}</p>
                    @endif
                    <span class="pis-link" aria-hidden="true">
                        {{__("Read more")}}
                        <i class="ri-arrow-right-line"></i>
                    </span>
                </article>
            @endforeach
        </div>
    </div>
</section>
