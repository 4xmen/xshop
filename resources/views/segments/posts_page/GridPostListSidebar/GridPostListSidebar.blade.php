@php($key = $data->area_name.'_'.$data->part)
<section class="GridPostListSidebar content live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        {{-- Title row, when no default header shows it --}}
        @if(!findArea($data->area_name)?->use_default)
            <header class="gps-head">
                <h1 class="gps-title">{{$title ?? __("Posts")}}</h1>
                <span class="gps-count">{{number_format($posts->total())}} {{__("Posts")}}</span>
            </header>
        @endif

        <div class="gps-layout @if(getSetting($key.'_invert')) is-inverted @endif">
            {{-- Post cards --}}
            <div class="gps-main">
                <div class="gps-grid" id="list-row">
                    @foreach($posts as $post)
                        <article class="grid-post-item">
                            <a class="gpi-media" href="{{$post->webUrl()}}" tabindex="-1" aria-hidden="true">
                                <img src="{{$post->imgUrl()}}" alt="{{$post->title}}" loading="lazy">
                            </a>
                            <span class="gpi-chip">{{$post->mainGroup->name}}</span>
                            <div class="gpi-body">
                                <h2 class="gpi-title">
                                    <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                                </h2>
                                @if($post->subtitle)
                                    <p class="gpi-text">{{$post->subtitle}}</p>
                                @endif
                                <div class="gpi-meta">
                                    <span>
                                        <i class="ri-calendar-line" aria-hidden="true"></i>
                                        {{$post->created_at->ldate('Y/m/d')}}
                                    </span>
                                    <span>
                                        <i class="ri-eye-line" aria-hidden="true"></i>
                                        {{number_format($post->view)}}
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                @include('website.inc.website-lazy-pagination',['items' => $posts])
            </div>

            {{-- Sidebar --}}
            <div class="gps-aside">
                @include('segments.posts_page.GridPostListSidebar.inc.sidebar')
            </div>
        </div>
    </div>
</section>
