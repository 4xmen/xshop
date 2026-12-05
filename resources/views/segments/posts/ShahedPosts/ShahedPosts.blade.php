<section class="ShahedPosts live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    <div class="{{gfx()['container']}}">

        {{-- Heading and blog link --}}
        <div class="sh-head">
            <h2 class="sh-title">{{getSetting($data->area_name.'_'.$data->part.'_title')}}</h2>
            <a href="{{route('client.posts')}}" class="sh-more">
                {{__("Read the Blog")}}
                <i class="ri-arrow-right-line"></i>
            </a>
        </div>

        {{-- Latest posts --}}
        <div class="sh-grid">
            @foreach(\App\Models\Post::with('mainGroup')->where('status',1)->orderByDesc('updated_at')->limit(3)->get() as $post)
                <article class="sh-card">
                    <a href="{{$post->webUrl()}}" class="sh-media" tabindex="-1" aria-hidden="true">
                        <img src="{{$post->imgUrl()}}" alt="" loading="lazy">
                    </a>
                    <p class="sh-meta">
                        @if($post->mainGroup)
                            <a href="{{$post->mainGroup->webUrl()}}" class="sh-group">{{$post->mainGroup->name}}</a>
                        @endif
                        <span class="sh-time" title="{{__("Time spend")}}">
                            <i class="ri-time-line"></i>
                            {{$post->spendTime()}}
                        </span>
                    </p>
                    <h3 class="sh-name">
                        <a href="{{$post->webUrl()}}">{{$post->title}}</a>
                    </h3>
                </article>
            @endforeach
        </div>
    </div>
</section>
