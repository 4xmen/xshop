@php($key = $data->area_name.'_'.$data->part)
<section class="SimplePostList content live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        {{-- Title row, when no default header shows it --}}
        @if(!findArea($data->area_name)?->use_default)
            <header class="spl-head">
                <h1 class="spl-title">{{$title ?? __("Posts")}}</h1>
                <span class="spl-count">{{number_format($posts->total())}} {{__("Posts")}}</span>
            </header>
        @endif

        {{-- Post rows --}}
        <div class="spl-rows">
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

        {{-- Pagination --}}
        <div class="spl-pages">
            {{$posts->links()}}
        </div>
    </div>
</section>
