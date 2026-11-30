@php
    $groups = collect(getSubGroupSetting($data->area_name . '_' . $data->part . '_group'));
    $btn = partSetting($data, 'btn');
@endphp
<x-ui.section :data="$data">
    <x-ui.heading :title="partSetting($data, 'title')" :subtitle="partSetting($data, 'subtitle')"/>
    @if($groups->isEmpty())
        <x-ui.empty icon="ri-folder-3-line" :message="__('No groups yet')"/>
    @else
        <div class="x-grid x-grid--2">
            @foreach($groups as $group)
                <article class="group-gradient-item x-card x-card--link">
                    <div class="gg-img-container">
                        <x-ui.image :src="$group->imgUrl()" :alt="$group->name" width="400" height="400"/>
                    </div>
                    <div class="gg-body">
                        <h3 class="x-card__title">
                            <a href="{{ $group->webUrl() }}">{{ $group->name }}</a>
                        </h3>
                        @if(filled($group->subtitle))
                            <p class="gg-text">{{ $group->subtitle }}</p>
                        @endif
                        @if(filled($btn))
                            <span class="gg-more" aria-hidden="true">
                                {{ $btn }}
                                <i class="ri-arrow-left-line x-flip-ltr"></i>
                            </span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</x-ui.section>
