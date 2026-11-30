@php
    $postGroup = \App\Models\Group::find(getSetting($data->area_name . '_' . $data->part . '_group') ?? 1);
@endphp
@include('segments.posts.PostShelf.PostShelf', ['data' => $data, 'preset' => [
    'layout' => 'featured',
    'query' => ($postGroup?->id ?? -1) . ',id,DESC',
    'limit' => 4,
    'title' => $postGroup?->name,
    'subtitle' => $postGroup?->subtitle,
    'url' => $postGroup?->webUrl(),
    'variant' => 'default',
]])
