<section class="ClipListGrid content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        {{-- Title row, when no default header shows it --}}
        @if(!findArea($data->area_name)?->use_default)
            <header class="clg-head">
                <h1 class="clg-title">{{$title}}</h1>
                <span class="clg-count">{{number_format($clips->total())}} {{__("Video clips")}}</span>
            </header>
        @endif

        {{-- Clip cards --}}
        <div class="clg-grid">
            @foreach($clips as $clip)
                <article class="clip-grid-item">
                    <div class="clg-cover">
                        <img src="{{$clip->imgUrl()}}" alt="{{$clip->title}}" loading="lazy">
                        <span class="clg-play" aria-hidden="true"><i class="ri-play-fill"></i></span>
                    </div>
                    <div class="clg-body">
                        <h2 class="clg-name">
                            <a href="{{$clip->webUrl()}}">{{$clip->title}}</a>
                        </h2>
                        <span class="clg-date">
                            <i class="ri-calendar-line" aria-hidden="true"></i>
                            {{$clip->created_at?->ldate('Y/m/d')}}
                        </span>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($clips->hasPages())
            <nav class="clg-pages">
                {{$clips->withQueryString()->links()}}
            </nav>
        @endif
    </div>
</section>
