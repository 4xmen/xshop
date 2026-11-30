@php
    $articleTags = $post->tags ?? collect();
    $articleHasImage = $post->getMedia()->count() > 0;
@endphp
<article class="post-article">
    <header class="post-article__head">
        <nav class="post-article__crumbs" aria-label="{{ __('Breadcrumb') }}">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ homeUrl() }}">{{ config('app.name') }}</a>
                </li>
                @if($post->mainGroup)
                    <li class="breadcrumb-item">
                        <a href="{{ $post->mainGroup->webUrl() }}">{{ $post->mainGroup->name }}</a>
                    </li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ $post->title }}</li>
            </ol>
        </nav>
        @php($hTag = pageHeading())<{{ $hTag }} class="x-title x-title--lg post-article__title">{{ $post->title }}</{{ $hTag }}>
        @if(filled($post->subtitle))
            <p class="x-subtitle post-article__lead">{{ $post->subtitle }}</p>
        @endif
        <ul class="post-article__meta">
            <li>
                <i class="ri-calendar-line" aria-hidden="true"></i>
                <time datetime="{{ $post->created_at?->toAtomString() }}">{{ $post->created_at?->ldate('Y/m/d H:i') }}</time>
            </li>
            <li>
                <i class="ri-time-line" aria-hidden="true"></i>
                {{ __('Time spend') }}: {{ $post->spendTime() }}
            </li>
            <li>
                <i class="ri-message-line" aria-hidden="true"></i>
                <span class="x-sr-only">{{ __('Comments') }}:</span>
                {{ number_format($post->approvedComments()->count()) }}
            </li>
            <li>
                <i class="ri-eye-line" aria-hidden="true"></i>
                <span class="x-sr-only">{{ __('Visits') }}:</span>
                {{ number_format($post->view) }}
            </li>
            <li>
                <a href="#share-modal" class="share-btn x-btn x-btn--ghost x-btn--sm x-btn--icon" aria-label="{{ __('Share') }}">
                    <i class="ri-share-line" aria-hidden="true"></i>
                </a>
            </li>
            @if(config('app.xlang.active'))
                @foreach(\App\Models\XLang::all() as $lang)
                    @if($lang->tag != app()->getLocale() && ($post->getTranslation('body', $lang) != null && strlen($post->getTranslation('body', $lang)) > 10))
                        <li>
                            <a href="{{ $post->webUrlLang($lang->tag) }}" hreflang="{{ $lang->tag }}" aria-label="{{ $lang->tag }}">{{ $lang->emoji }}</a>
                        </li>
                    @endif
                @endforeach
            @endif
        </ul>
        @if($articleTags->isNotEmpty())
            <ul class="x-chips post-article__tags" aria-label="{{ __('Tags') }}">
                @foreach($articleTags as $tag)
                    <li>
                        <a href="{{ tagUrl($tag->slug) }}" class="tag">
                            <i class="ri-price-tag-line" aria-hidden="true"></i>
                            {{ $tag->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </header>
    @if($articleHasImage)
        <figure class="post-article__media x-media">
            <x-ui.image :src="$post->orgUrl()" :alt="$post->title" width="1200" height="675" :lazy="false"/>
        </figure>
    @endif
    <div class="post-content x-prose">
        @if($post->table_of_contents)
            {!! $post->tableOfContents() !!}
            {!! fixShortCode($post->bodyContent()) !!}
        @else
            {!! fixShortCode($post->body) !!}
        @endif
    </div>
</article>
