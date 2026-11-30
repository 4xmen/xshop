@php
    $groupsKey = $data->area_name . '_' . $data->part . '_groups';
    $groups = is_array(json_decode((string) getSetting($groupsKey), true)) ? getGroupsSet($groupsKey) : collect();
@endphp
<x-ui.section :data="$data">
    @if($groups->isEmpty())
        <x-ui.empty icon="ri-folder-line"/>
    @else
        <div class="grid-grp-container">
            @foreach($groups as $group)
                <article class="x-card x-card--link grid-grp-item">
                    <x-ui.image :src="$group->imgUrl()" :alt="$group->name" width="800" height="800"/>
                    <i class="ri-quote-text grid-grp-item__icon" aria-hidden="true"></i>
                    <h3 class="x-card__title">
                        <a href="{{ $group->webUrl() }}">{{ $group->name }}</a>
                    </h3>
                </article>
            @endforeach
        </div>
    @endif
</x-ui.section>
