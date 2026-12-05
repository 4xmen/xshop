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
