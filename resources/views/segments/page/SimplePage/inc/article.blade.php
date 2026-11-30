@php
    $articleHasImage = $page->getMedia()->count() > 0;
@endphp
<article class="post-article">
    <header class="post-article__head">
        <nav class="post-article__crumbs" aria-label="{{ __('Breadcrumb') }}">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ homeUrl() }}">{{ config('app.name') }}</a>
                </li>
                @if($page->parent_id != null && $page->parent)
                    <li class="breadcrumb-item">
                        <a href="{{ $page->parent->webUrl() }}">{{ $page->parent->title }}</a>
                    </li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
            </ol>
        </nav>
        @php($hTag = pageHeading())<{{ $hTag }} class="x-title x-title--lg post-article__title">{{ $page->title }}</{{ $hTag }}>
        @if(filled($page->subtitle))
            <p class="x-subtitle post-article__lead">{{ $page->subtitle }}</p>
        @endif
        <ul class="post-article__meta">
            <li>
                <i class="ri-calendar-line" aria-hidden="true"></i>
                <time datetime="{{ $page->created_at?->toAtomString() }}">{{ $page->created_at?->ldate('Y/m/d H:i') }}</time>
            </li>
            <li>
                <i class="ri-eye-line" aria-hidden="true"></i>
                <span class="x-sr-only">{{ __('Visits') }}:</span>
                {{ number_format($page->view) }}
            </li>
            <li>
                <a href="#share-modal" class="share-btn x-btn x-btn--ghost x-btn--sm x-btn--icon" aria-label="{{ __('Share') }}">
                    <i class="ri-share-line" aria-hidden="true"></i>
                </a>
            </li>
            @if(config('app.xlang.active'))
                @foreach(\App\Models\XLang::all() as $lang)
                    @if($lang->tag != app()->getLocale() && ($page->getTranslation('body', $lang) != null && strlen($page->getTranslation('body', $lang)) > 10))
                        <li>
                            <a href="{{ $page->webUrlLang($lang->tag) }}" hreflang="{{ $lang->tag }}" aria-label="{{ $lang->tag }}">{{ $lang->emoji }}</a>
                        </li>
                    @endif
                @endforeach
            @endif
        </ul>
    </header>
    @if($articleHasImage)
        <figure class="post-article__media x-media">
            <x-ui.image :src="$page->orgUrl()" :alt="$page->title" width="1200" height="675" :lazy="false"/>
        </figure>
    @endif
    <div class="post-content x-prose">
        {!! fixShortCode($page->body) !!}
    </div>
</article>
