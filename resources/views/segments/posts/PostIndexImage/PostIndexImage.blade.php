@php
    $postGroup = \App\Models\Group::find(getSetting($data->area_name . '_' . $data->part . '_group') ?? 1);
    $layout = partSetting($data, 'layout', 'grid');
@endphp
@include('segments.posts.PostShelf.PostShelf', ['data' => $data, 'preset' => [
    'layout' => in_array($layout, ['list', 'slider'], true) ? $layout : 'grid',
    'query' => ($postGroup?->id ?? -1) . ',id,DESC',
    'limit' => partSetting($data, 'limit', 4),
    'title' => partSetting($data, 'title') ?: $postGroup?->name,
    'subtitle' => \Illuminate\Support\Str::limit(trim(strip_tags((string) $postGroup?->description)), 240),
    'url' => $postGroup?->webUrl(),
    'autoplay' => false,
]])
