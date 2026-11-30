@php
    $items = [];
    for ($i = 1; $i <= \Resources\Views\Segments\CounterGrid::$count; $i++) {
        $items[] = [
            'icon' => partSetting($data, 'icon' . $i),
            'title' => partSetting($data, 'title' . $i),
            'number' => (int) partSetting($data, 'number' . $i, 0),
        ];
    }
@endphp
<x-ui.section :data="$data" id="CounterGrid" variant="secondary">
    <ul class="x-grid counter-list">
        @foreach($items as $item)
            <li class="counter-item">
                @if(filled($item['icon']))
                    <i class="{{ $item['icon'] }} counter-icon" aria-hidden="true"></i>
                @endif
                @if(filled($item['title']))
                    <h3 class="counter-title">{{ $item['title'] }}</h3>
                @endif
                <p class="counter-number">
                    <span class="x-sr-only">{{ number_format($item['number']) }}</span>
                    <span class="grid-counter" data-min="0" data-max="{{ $item['number'] }}" aria-hidden="true">{{ number_format($item['number']) }}</span>
                </p>
            </li>
        @endforeach
    </ul>
</x-ui.section>
