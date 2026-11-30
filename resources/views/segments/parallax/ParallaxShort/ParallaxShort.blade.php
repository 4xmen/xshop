@php
    $imagePath = 'upload/images/' . $data->area_name . '.' . $data->part . '.jpg';
    $image = file_exists(public_path($imagePath)) ? asset($imagePath) : null;
    $height = partSetting($data, 'height', 'short');
    $height = in_array($height, ['medium', 'tall'], true) ? $height : 'short';
    $align = partSetting($data, 'align', 'start') === 'center' ? 'center' : 'start';
@endphp
<x-ui.section :data="$data" spacing="flush" class="parallax-short--{{ $height }} parallax-short--{{ $align }}"
              :style="$image ? '--parallax-short-image: url(\'' . $image . '\')' : null">
    <div class="parallax-short-body">
        <x-ui.heading :title="partSetting($data, 'title')" :subtitle="partSetting($data, 'subtitle')"
                      size="lg" :align="$align"/>
    </div>
</x-ui.section>
