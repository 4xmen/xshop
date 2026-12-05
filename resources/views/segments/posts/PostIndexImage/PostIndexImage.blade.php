@php
    $key = $data->area_name.'_'.$data->part;
    $group = getGroupBySetting($key.'_group');
@endphp
<section class='PostIndexImage live-setting' data-live="{{$key}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading --}}
        @if($group)
            <div class="pi-head">
                <h2 class="pi-title">
                    <a href="{{$group->webUrl()}}">{{$group->name}}</a>
                </h2>
                @if($group->description)
                    <p class="pi-desc">{{strip_tags($group->description)}}</p>
                @endif
            </div>
        @endif

        {{-- Post cards --}}
        <div class="pi-grid">
            @foreach(getGroupPostsBySetting($key.'_group',4) as $post)
                <article class="pi-card">
                    <div class="pi-media">
                        <img src="{{$post->imgUrl()}}" alt="{{$post->title}}" loading="lazy">
                    </div>
                    <div class="pi-body">
                        <h3 class="pi-name">
                            <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                        </h3>
                        @if($post->subtitle)
                            <p class="pi-sub">{{$post->subtitle}}</p>
                        @endif
                        <span class="pi-link" aria-hidden="true">
                            {{__("Read more")}}
                            <i class="ri-arrow-right-line"></i>
                        </span>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Group link --}}
        @if($group)
            <div class="pi-foot">
                <a href="{{$group->webUrl()}}" class="pi-more">
                    {{getSetting($key.'_btn')}}
                </a>
            </div>
        @endif
    </div>
</section>
