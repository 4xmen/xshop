@php
    $date = getSetting($data->area_name . '_' . $data->part . '_date');
@endphp
<x-ui.section :data="$data" class="under-page under-page--timer" spacing="flush" :container="false">
    <div class="under-shell">
        @include('segments.under.SimpleUnderConstruction.inc.body', ['timestamp' => (int) $date, 'legacyIds' => true])
    </div>
    <input type="hidden" id="under-count-down-time-timestamp" value="{{ $date }}">
</x-ui.section>
