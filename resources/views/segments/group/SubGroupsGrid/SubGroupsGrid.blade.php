@php
    $children = isset($group) ? $group->children : collect();
@endphp
<x-ui.section :data="$data" class="content" :spacing="$children->isEmpty() ? 'flush' : null">
    @if($children->isNotEmpty())
        <x-ui.heading :title="__('Sub groups')" align="center"/>
        <div class="x-grid x-grid--auto">
            @foreach($children as $subGroup)
                <article class="x-card x-card--link sub-group">
                    <x-ui.image :src="$subGroup->imgUrl()" :alt="$subGroup->name" width="600" height="600"/>
                    <h3 class="x-card__title">
                        <a href="{{ $subGroup->webUrl() }}">{{ $subGroup->name }}</a>
                    </h3>
                </article>
            @endforeach
        </div>
    @endif
</x-ui.section>
