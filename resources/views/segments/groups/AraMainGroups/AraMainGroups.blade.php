@php
    $groupKey = $data->area_name . '_' . $data->part . '_group';
    $mainGroup = \App\Models\Group::find(getSetting($groupKey) ?? 1);
    $title = getSetting($data->area_name . '_' . $data->part . '_title');
    $children = getSubGroupSetting($groupKey);
@endphp
<x-ui.section :data="$data">
    <x-ui.heading :title="$title" :subtitle="$mainGroup?->subtitle"/>
    @if($children->isEmpty())
        <x-ui.empty icon="ri-folder-line"/>
    @else
        <div class="ara-row">
            @foreach($children as $child)
                <article class="x-card x-card--link ara-group">
                    <x-ui.image :src="$child->imgUrl()" :alt="$child->name" width="600" height="450"/>
                    <div class="ara-data">
                        <h3 class="x-card__title">
                            <a href="{{ $child->webUrl() }}">{{ $child->name }}</a>
                        </h3>
                        @if(filled($child->subtitle))
                            <p>{{ $child->subtitle }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
    @if($mainGroup && filled($title))
        <div class="ara-more">
            <x-ui.button :href="$mainGroup->webUrl()" variant="outline">{{ $title }}</x-ui.button>
        </div>
    @endif
</x-ui.section>
