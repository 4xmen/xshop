<x-ui.section :data="$data" spacing="tight">
    @isset($group)
        <div class="x-grid x-grid--split">
            <div class="group-description__text">
                @php($hTag = pageHeading())<{{ $hTag }} class="x-title x-title--lg">{{ $group->name }}</{{ $hTag }}>
                <div class="x-prose">
                    {!! $group->description !!}
                </div>
            </div>
            <div class="group-description__media">
                <x-ui.image :src="$group->imgUrl()" :alt="$group->name" width="800" height="600" :lazy="false"/>
            </div>
        </div>
    @else
        <x-ui.empty icon="ri-folder-line"/>
    @endisset
</x-ui.section>
