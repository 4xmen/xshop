@cache('x_post_sidebar_' . app()->getLocale() . cacheNumber(), 90)
@php
    $asideRecent = \App\Models\Post::where('status', 1)->orderByDesc('id')->limit(5)->get();
    $asideGroups = \App\Models\Group::whereNull('parent_id')->get();
@endphp
<aside class="post-aside" aria-label="{{ __('Sidebar') }}">
    <section class="post-aside__box">
        <h2 class="post-aside__title">{{ __('Search') }}</h2>
        <form action="{{ route('client.search') }}" class="side-data post-aside__search" role="search">
            <input type="search" name="q" placeholder="{{ __('Search') }}..." aria-label="{{ __('Search') }}">
            <x-ui.button type="submit" variant="outline" icon="ri-search-2-line" :aria-label="__('Search')"/>
        </form>
    </section>
    @if($asideRecent->isNotEmpty())
        <section class="post-aside__box">
            <h2 class="post-aside__title">{{ __('Recent posts') }}</h2>
            <ul class="post-aside__recent">
                @foreach($asideRecent as $asidePost)
                    <li>
                        <a href="{{ $asidePost->webUrl() }}" class="post-aside__link">
                            <x-ui.image :src="$asidePost->imgUrl()" :alt="$asidePost->title" width="56" height="56"/>
                            <span class="post-aside__text">
                                <strong>{{ $asidePost->title }}</strong>
                                @if(filled($asidePost->subtitle))
                                    <small>{{ $asidePost->subtitle }}</small>
                                @endif
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
    @if($asideGroups->isNotEmpty())
        <section class="post-aside__box">
            <h2 class="post-aside__title">{{ __('Groups') }}</h2>
            <ul class="x-chips">
                @foreach($asideGroups as $asideGroup)
                    <li><a href="{{ $asideGroup->webUrl() }}">{{ $asideGroup->name }}</a></li>
                @endforeach
            </ul>
        </section>
    @endif
</aside>
@endcache
