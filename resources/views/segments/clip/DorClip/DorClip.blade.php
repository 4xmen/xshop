<section class="DorClip content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($hTag = findArea($data->area_name, $clip)?->use_default ? 'h2' : 'h1')
    @php($more = \App\Models\Clip::where('status', 1)->where('id', '<>', $clip->id)->latest()->limit(3)->get())
    <div class="{{gfx()['container']}}">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb">
            <ol class="dc-crumbs">
                <li><a href="{{homeUrl()}}">{{config('app.name')}}</a></li>
                <li><a href="{{clipsUrl()}}">{{__("Video clips")}}</a></li>
                <li aria-current="page"><span>{{$clip->title}}</span></li>
            </ol>
        </nav>

        {{-- Title --}}
        <header class="dc-head">
            <{{$hTag}} class="dc-title">{{$clip->title}}</{{$hTag}}>
            <time class="dc-date" datetime="{{$clip->created_at?->toDateString()}}">
                <i class="ri-calendar-line" aria-hidden="true"></i>
                {{$clip->created_at?->ldate('Y/m/d')}}
            </time>
        </header>

        {{-- Player --}}
        <div class="dc-stage">
            <div id="video-preview-botz">
                <video controls src="{{$clip->fileUrl()}}" poster="{{$clip->imgUrl()}}" preload="none"></video>
            </div>
            <mp4player asset="{{$clip->fileUrl()}}" cover="{{$clip->imgUrl()}}"></mp4player>
        </div>

        {{-- Body --}}
        @if(trim(strip_tags((string)$clip->body)) != '')
            <div class="dc-body clip-body">
                {!! $clip->body !!}
            </div>
        @endif

        {{-- More clips --}}
        @if($more->count() > 0)
            <section class="dc-more" aria-labelledby="dor-more-title">
                <div class="dc-more-head">
                    <h2 id="dor-more-title">{{__("Video clips")}}</h2>
                    <a href="{{clipsUrl()}}" class="dc-all">
                        {{__("Video clips list")}}
                        <i class="ri-arrow-right-line" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="dc-grid">
                    @foreach($more as $c)
                        <article class="dc-card">
                            <div class="dc-cover">
                                <img src="{{$c->imgUrl()}}" alt="{{$c->title}}" loading="lazy">
                                <span class="dc-badge" aria-hidden="true"><i class="ri-play-fill"></i></span>
                            </div>
                            <h3 class="dc-card-title">
                                <a href="{{$c->webUrl()}}">{{$c->title}}</a>
                            </h3>
                            <span class="dc-card-date">{{$c->created_at?->ldate('Y/m/d')}}</span>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</section>
