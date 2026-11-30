@php
    $titleTag = pageHeading();
@endphp
<x-ui.section :data="$data" class="content" spacing="tight">
    <div class="creator-layout">
        <div class="creator-media">
            <x-ui.image :src="$creator->imgUrl()" :alt="$creator->name" width="600" height="600" :lazy="false"/>
        </div>
        <div class="creator-info">
            <{{ $titleTag }} class="creator-name">{{ $creator->name }}</{{ $titleTag }}>
            @if(filled($creator->subtitle))
                <p class="creator-subtitle">{{ $creator->subtitle }}</p>
            @endif
            @if(filled($creator->description))
                <p class="creator-desc">{{ $creator->description }}</p>
            @endif
        </div>
    </div>
</x-ui.section>
