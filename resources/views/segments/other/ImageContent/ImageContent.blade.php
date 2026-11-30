@php
    $imagePath = 'upload/images/' . $data->area_name . '.' . $data->part . '.jpg';
    $image = file_exists(public_path($imagePath)) ? asset($imagePath) : null;
    $title = partSetting($data, 'title');
    $subtitle = partSetting($data, 'subtitle');
    $btn = partSetting($data, 'btn');
    $link = partSetting($data, 'link');
    $align = partSetting($data, 'align', 'center') === 'start' ? 'start' : 'center';
    $height = partSetting($data, 'height', 'medium');
    $height = in_array($height, ['compact', 'tall'], true) ? $height : 'medium';
@endphp
<x-ui.section :data="$data" spacing="tight" class="image-content--{{ $align }} image-content--{{ $height }}">
    <div class="image-content-frame">
        @if($image)
            <x-ui.image :src="$image" alt="" width="1650" height="1100" class="image-content-bg"/>
        @endif
        <div class="image-content-shade" aria-hidden="true"></div>
        <div class="image-content-body">
            @if(filled($title))
                <h2 class="x-title x-title--lg">{{ $title }}</h2>
            @endif
            @if(filled($subtitle))
                <div class="x-prose">{!! $subtitle !!}</div>
            @endif
            @if(filled($btn))
                <x-ui.button :href="filled($link) ? $link : '/'" size="lg">{{ $btn }}</x-ui.button>
            @endif
        </div>
    </div>
</x-ui.section>
