@php
    $listItems = $posts ?? collect();
    $listLayout = $listLayout ?? 'grid';
    $listSidebar = in_array($listSidebar ?? null, ['start', 'end'], true) ? $listSidebar : 'none';
    $listSidebarView = $listSidebarView ?? 'segments.post.SimplePost.inc.sidebar';
    $listPaginated = $listItems instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    $listThumb = imageSizeConvertValidate('post_thumb');
@endphp
<div @class(['post-layout', 'post-layout--sidebar' => $listSidebar !== 'none', 'post-layout--start' => $listSidebar === 'start'])>
    <div class="post-layout__main">
        @if($listItems->isEmpty())
            <x-ui.empty icon="ri-article-line"/>
        @elseif($listLayout === 'list')
            <div class="post-rows">
                @foreach($listItems as $post)
                    <article class="x-card x-card--link post-row">
                        <div class="post-row__media">
                            <x-ui.image :src="$post->imgUrl()" :alt="$post->title" :width="$listThumb[0]" :height="$listThumb[1]"/>
                        </div>
                        <div class="x-card__body">
                            <h3 class="x-card__title">
                                <a href="{{ $post->webUrl() }}">{{ $post->title }}</a>
                            </h3>
                            <div class="x-card__meta">
                                <span>
                                    <i class="ri-calendar-line" aria-hidden="true"></i>
                                    {{ $post->created_at?->ldate('Y/m/d') }}
                                </span>
                                @if($post->mainGroup)
                                    <span>
                                        <i class="ri-folder-line" aria-hidden="true"></i>
                                        {{ $post->mainGroup->name }}
                                    </span>
                                @endif
                                <span>
                                    <i class="ri-eye-line" aria-hidden="true"></i>
                                    <span class="x-sr-only">{{ __('Visits') }}:</span>
                                    {{ number_format($post->view) }}
                                </span>
                            </div>
                            @if(filled($post->subtitle))
                                <p class="x-card__text">{{ $post->subtitle }}</p>
                            @endif
                            <span class="x-link post-row__more" aria-hidden="true">
                                {{ __('Read more') }}
                                <i class="ri-arrow-left-line x-flip-ltr"></i>
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>
            @if($listPaginated)
                <div class="post-pagination">
                    {{ $listItems->links() }}
                </div>
            @endif
        @else
            <div class="x-grid x-grid--3" id="list-row">
                @foreach($listItems as $post)
                    <x-ui.post-card :post="$post"/>
                @endforeach
            </div>
            @if($listPaginated)
                @include('website.inc.website-lazy-pagination', ['items' => $listItems])
            @endif
        @endif
    </div>
    @if($listSidebar !== 'none')
        @include($listSidebarView)
    @endif
</div>
