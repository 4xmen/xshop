@php
    $items = [];
    for ($i = 1; $i <= 4; $i++) {
        $path = 'upload/images/' . $data->area_name . '.' . $data->part . $i . '.svg';
        $items[] = [
            'title' => partSetting($data, 'title' . $i),
            'link' => partSetting($data, 'link' . $i),
            'image' => file_exists(public_path($path)) ? asset($path) : null,
        ];
    }
    $items = array_values(array_filter($items, fn($item) => filled($item['title']) || $item['image']));
@endphp
<x-ui.section :data="$data">
    @if($items === [])
        <x-ui.empty icon="ri-apps-line"/>
    @else
        <div class="x-grid x-grid--4 svg-list-grid">
            @foreach($items as $item)
                <article class="svg-list-item">
                    @if($item['image'])
                        <x-ui.image :src="$item['image']" alt="" width="128" height="128" class="svg-list-icon"/>
                    @endif
                    @if(filled($item['title']))
                        <h3 class="svg-list-title">
                            @if(filled($item['link']))
                                <a href="{{ $item['link'] }}">{{ $item['title'] }}</a>
                            @else
                                {{ $item['title'] }}
                            @endif
                        </h3>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</x-ui.section>
