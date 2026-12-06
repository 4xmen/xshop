<section class="GalleriesList content live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">
        {{-- Title row, when no default header shows it --}}
        @if(!findArea($data->area_name)?->use_default)
            <header class="gl-head">
                <h1 class="gl-title">{{$title}}</h1>
                <span class="gl-count">{{number_format($galleries->total())}} {{__("Galleries")}}</span>
            </header>
        @endif

        {{-- Gallery cards --}}
        <div class="gl-grid">
            @foreach($galleries as $gallery)
                <article class="gallrey-item">
                    <div class="gl-cover">
                        <img src="{{$gallery->imgUrl()}}" alt="{{$gallery->title}}" loading="lazy">
                        <span class="gl-chip">
                            <i class="ri-image-2-line" aria-hidden="true"></i>
                            {{number_format($gallery->images()->count())}}
                        </span>
                    </div>
                    <div class="gl-body">
                        <h2 class="gl-name">
                            <a href="{{$gallery->webUrl()}}">{{$gallery->title}}</a>
                        </h2>
                        @if(trim(strip_tags((string)$gallery->description)) != '')
                            <p class="gl-text">{{\Str::limit(strip_tags($gallery->description), 160)}}</p>
                        @endif
                        <span class="gl-meta">
                            <i class="ri-eye-line" aria-hidden="true"></i>
                            {{number_format($gallery->view)}} {{__("Visits")}}
                        </span>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($galleries->hasPages())
            <nav class="gl-pages">
                {{$galleries->withQueryString()->links()}}
            </nav>
        @endif
    </div>
</section>
