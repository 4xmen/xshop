@php
    $file = 'upload/images/' . $data->area_name . '.' . $data->part . '.jpg';
    $image = is_file(public_path($file)) ? asset($file) : null;
    $text = partSetting($data, 'text');
    $btn = partSetting($data, 'btn');
    $link = partSetting($data, 'link');
@endphp
<x-ui.section :data="$data" spacing="flush">
    @if($image)
        <x-ui.image class="sina-bg" :src="$image" alt="" width="3000" height="2000"/>
    @endif
    <div class="sina-stage">
        <div class="sina-box">
            @if(filled($text))
                <div class="txt x-prose">
                    {!! $text !!}
                </div>
            @endif
            @if(filled($btn) && filled($link))
                <x-ui.button :href="$link" variant="outline">
                    {{ $btn }}
                </x-ui.button>
            @endif
        </div>
    </div>
</x-ui.section>
