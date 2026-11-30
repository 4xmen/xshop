@props([
    'category',
    'ratio' => '1 / 1',
    'level' => 3,
])
<article {{ $attributes->class(['x-card', 'x-card--link', 'x-category-card']) }}>
    <div class="x-card__media" style="--x-ratio: {{ $ratio }}">
        <x-ui.image :src="$category->imgUrl()" :alt="$category->name" width="400" height="400"/>
    </div>
    <div class="x-card__body">
        <h{{ $level }} class="x-card__title">
            <a href="{{ $category->webUrl() }}">{{ $category->name }}</a>
        </h{{ $level }}>
        {{ $slot }}
    </div>
</article>
