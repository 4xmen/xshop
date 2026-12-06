@php($key = $data->area_name.'_'.$data->part)
<section class="PageSidebar content live-setting" data-live="{{$key}}">
    <div class="{{gfx()['container']}}">
        <div class="pgb-layout @if(getSetting($key.'_invert')) is-inverted @endif">
            <div class="pgb-main">
                <article class="pa">
                    {{-- Heading --}}
                    <header>
                        <nav aria-label="breadcrumb">
                            <ol class="pa-crumbs">
                                <li><a href="{{homeUrl()}}">{{config('app.name')}}</a></li>
                                @if($page->parent_id != null)
                                    <li><a href="{{$page->parent->webUrl()}}">{{$page->parent->title}}</a></li>
                                @endif
                                <li aria-current="page"><span>{{$page->title}}</span></li>
                            </ol>
                        </nav>
                        @unless(findArea($data->area_name, $page)?->use_default)
                            <h1 class="pa-title">{{$page->title}}</h1>
                            @if($page->subtitle)
                                <p class="pa-lead">{{$page->subtitle}}</p>
                            @endif
                        @endunless
                        <ul class="pa-meta">
                            <li>
                                <i class="ri-calendar-line" aria-hidden="true"></i>
                                <time datetime="{{$page->created_at->toAtomString()}}">{{$page->created_at->ldate('Y/m/d H:i')}}</time>
                            </li>
                            <li>
                                <i class="ri-eye-line" aria-hidden="true"></i>
                                {{number_format($page->view)}}
                            </li>
                            @if(config('app.xlang.active'))
                                @foreach(\App\Models\XLang::all() as $lang)
                                    @if($lang->tag != app()->getLocale() && ($page->getTranslation('body',$lang) != null && strlen($page->getTranslation('body',$lang)) > 10))
                                        <li>
                                            <a href="{{$page->webUrlLang($lang->tag)}}" hreflang="{{$lang->tag}}">{{$lang->emoji}}</a>
                                        </li>
                                    @endif
                                @endforeach
                            @endif
                            <li class="pa-share-item">
                                <a href="#share-modal" class="share-btn pa-share">
                                    <i class="ri-share-line" aria-hidden="true"></i>
                                    {{__("Share")}}
                                </a>
                            </li>
                        </ul>
                    </header>

                    {{-- Cover --}}
                    @if($page->hasMedia())
                        <figure class="pa-hero">
                            <img src="{{$page->orgUrl()}}" alt="{{$page->title}}">
                        </figure>
                    @endif

                    {{-- Body --}}
                    <div class="post-content">
                        {!! fixShortCode($page->body) !!}
                    </div>
                </article>
            </div>

            {{-- Sidebar --}}
            <div class="pgb-aside">
                @include('segments.page.PageSidebar.inc.sidebar')
            </div>
        </div>
    </div>
</section>
