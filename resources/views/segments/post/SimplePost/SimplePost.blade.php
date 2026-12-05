<section class="SimplePost content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        <article class="pa">
            {{-- Heading --}}
            <header>
                <nav aria-label="breadcrumb">
                    <ol class="pa-crumbs">
                        <li><a href="{{homeUrl()}}">{{config('app.name')}}</a></li>
                        <li><a href="{{$post->mainGroup->webUrl()}}">{{$post->mainGroup->name}}</a></li>
                        <li aria-current="page"><span>{{$post->title}}</span></li>
                    </ol>
                </nav>
                @unless(findArea($data->area_name, $post)?->use_default)
                    <h1 class="pa-title">{{$post->title}}</h1>
                    @if($post->subtitle)
                        <p class="pa-lead">{{$post->subtitle}}</p>
                    @endif
                @endunless
                <ul class="pa-meta">
                    <li>
                        <i class="ri-calendar-line" aria-hidden="true"></i>
                        <time datetime="{{$post->created_at->toAtomString()}}">{{$post->created_at->ldate('Y/m/d H:i')}}</time>
                    </li>
                    <li title="{{__("Time spend")}}">
                        <i class="ri-time-line" aria-hidden="true"></i>
                        {{$post->spendTime()}}
                    </li>
                    <li title="{{__("Comments")}}">
                        <i class="ri-chat-3-line" aria-hidden="true"></i>
                        {{number_format($post->approvedComments()->count())}}
                    </li>
                    <li>
                        <i class="ri-eye-line" aria-hidden="true"></i>
                        {{number_format($post->view)}}
                    </li>
                    @if(config('app.xlang.active'))
                        @foreach(\App\Models\XLang::all() as $lang)
                            @if($lang->tag != app()->getLocale() && ($post->getTranslation('body',$lang) != null && strlen($post->getTranslation('body',$lang)) > 10))
                                <li>
                                    <a href="{{$post->webUrlLang($lang->tag)}}" hreflang="{{$lang->tag}}">{{$lang->emoji}}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                </ul>
            </header>

            {{-- Cover --}}
            @if($post->hasMedia())
                <figure class="pa-hero">
                    <img src="{{$post->orgUrl()}}" alt="{{$post->title}}">
                </figure>
            @endif

            {{-- Table of contents --}}
            @if($post->table_of_contents)
                <details class="pa-toc" open>
                    <summary>
                        <span>{{__("Table of contents")}}</span>
                        <i class="ri-arrow-down-s-line" aria-hidden="true"></i>
                    </summary>
                    {!! $post->tableOfContents() !!}
                </details>
            @endif

            {{-- Body --}}
            <div class="post-content">
                {!! fixShortCode($post->table_of_contents ? $post->bodyContent() : $post->body) !!}
            </div>

            {{-- Tags --}}
            @if($post->tags->isNotEmpty())
                <footer class="pa-tags">
                    <span>{{__("Tags")}}</span>
                    @foreach($post->tags as $tag)
                        <a href="{{tagUrl($tag->slug)}}" class="tag">
                            <i class="ri-price-tag-3-line" aria-hidden="true"></i>
                            {{$tag->name}}
                        </a>
                    @endforeach
                </footer>
            @endif
        </article>
    </div>
</section>
