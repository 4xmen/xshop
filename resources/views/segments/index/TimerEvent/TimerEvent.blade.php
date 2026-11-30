@php
    $file = 'upload/images/' . $data->area_name . '.' . $data->part . '.jpg';
    $image = is_file(public_path($file)) ? asset($file) : null;
    $title = partSetting($data, 'title');
    $raw = partSetting($data, 'date');
    $timestamp = is_numeric($raw) ? (int) $raw : (int) strtotime((string) $raw);
    $left = max(0, $timestamp - time());
    $units = [
        ['id' => 'dcd', 'value' => intdiv($left, 86400), 'label' => __('Day(s)')],
        ['id' => 'hcd', 'value' => intdiv($left % 86400, 3600), 'label' => __('Hour(s)')],
        ['id' => 'mcd', 'value' => intdiv($left % 3600, 60), 'label' => __('Minute(s)')],
        ['id' => 'scd', 'value' => $left % 60, 'label' => __('Second(s)')],
    ];
@endphp
<x-ui.section :data="$data">
    <div class="contents">
        @if(filled($title))
            <x-ui.heading :title="$title" align="center"/>
        @endif
        <div @class(['timer-grid', 'timer-grid--media' => $image])>
            @if($image)
                <div class="timer-media">
                    <x-ui.image :src="$image" :alt="$title ?? ''" width="3300" height="2200"/>
                </div>
            @endif
            <div class="timer-body">
                <div id="countdown" role="timer" aria-live="off">
                    @foreach($units as $unit)
                        <div class="cd-unit">
                            <span id="{{ $unit['id'] }}" class="cd-value" data-text="{{ $unit['label'] }}">{{ str_pad($unit['value'], 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="cd-label">{{ $unit['label'] }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="timer-text x-prose">
                    {!! partSetting($data, 'last') !!}
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" id="count-down-time-timestamp" value="{{ $timestamp }}">
</x-ui.section>
