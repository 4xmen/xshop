@php($key = $data->area_name.'_'.$data->part)
<section class="SimplePostListSideBar content live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        {{-- Title row, when no default header shows it --}}
        @if(!findArea($data->area_name)?->use_default)
            <header class="sps-head">
                <h1 class="sps-title">{{$title ?? __("Posts")}}</h1>
                <span class="sps-count">{{number_format($posts->total())}} {{__("Posts")}}</span>
            </header>
        @endif

        <div class="sps-layout @if(getSetting($key.'_invert')) is-inverted @endif">
            {{-- Post rows --}}
            <div class="sps-main">
                <div class="sps-rows">
                    @foreach($posts as $post)
                        <article class="post-list-item">
                            <a class="pli-media" href="{{$post->webUrl()}}" tabindex="-1" aria-hidden="true">
                                <img src="{{$post->imgUrl()}}" alt="{{$post->title}}" loading="lazy">
                            </a>
                            <div class="pli-body">
                                <div class="pli-meta">
                                    <span class="pli-chip">{{$post->mainGroup->name}}</span>
                                    <span>{{$post->created_at->ldate('Y/m/d')}}</span>
                                </div>
                                <h2 class="pli-title">
                                    <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                                </h2>
                                @if($post->subtitle)
                                    <p class="pli-text">{{$post->subtitle}}</p>
                                @endif
                                <span class="pli-more" aria-hidden="true">
                                    {{__("Read more")}}
                                    <i class="ri-arrow-right-line"></i>
                                </span>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="sps-pages">
                    {{$posts->links()}}
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="sps-aside">
                @include('segments.posts_page.SimplePostListSideBar.inc.sidebar')
            </div>
        </div>
    </div>
</section>
