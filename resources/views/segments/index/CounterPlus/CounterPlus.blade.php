@php
    $variant = partSetting($data, 'variant', 'cards') === 'band' ? 'band' : 'cards';
    $suffix = partSetting($data, 'suffix', '+');
    $items = [];
    for ($i = 1; $i <= \Resources\Views\Segments\CounterPlus::$count; $i++) {
        $items[] = [
            'icon' => partSetting($data, 'icon' . $i),
            'title' => partSetting($data, 'title' . $i),
            'link' => partSetting($data, 'link' . $i),
            'number' => (int) partSetting($data, 'number' . $i, 0),
        ];
    }
@endphp
<x-ui.section :data="$data" id="CounterPlus" :variant="$variant === 'band' ? 'secondary' : 'default'"
              class="counter--{{ $variant }}">
    <ul class="x-grid counter-list">
        @foreach($items as $item)
            <li class="cplus-item">
                @if(filled($item['icon']))
                    <i class="{{ $item['icon'] }} counter-icon" aria-hidden="true"></i>
                @endif
                <p class="counter-number">
                    <span class="x-sr-only">{{ number_format($item['number']) }}{{ $suffix }}</span>
                    <span class="counter-value" aria-hidden="true"><span class="plus-counter" data-min="0" data-max="{{ $item['number'] }}">{{ number_format($item['number']) }}</span>{{ $suffix }}</span>
                </p>
                @if(filled($item['title']))
                    <h3 class="counter-title">
                        @if(filled($item['link']))
                            <a href="{{ $item['link'] }}">{{ $item['title'] }}</a>
                        @else
                            {{ $item['title'] }}
                        @endif
                    </h3>
                @endif
            </li>
        @endforeach
    </ul>
</x-ui.section>
