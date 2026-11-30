@php
    $postGroup = \App\Models\Group::find(getSetting($data->area_name . '_' . $data->part) ?? 1);
@endphp
@include('segments.posts.PostShelf.PostShelf', ['data' => $data, 'preset' => [
    'layout' => 'grid',
    'query' => ($postGroup?->id ?? -1) . ',id,DESC',
    'limit' => partSetting($data, 'limit', 3),
    'title' => $postGroup?->name,
    'subtitle' => \Illuminate\Support\Str::limit(trim(strip_tags((string) $postGroup?->description)), 240),
    'btn' => __('View all'),
    'url' => $postGroup?->webUrl(),
    'variant' => 'default',
]])
