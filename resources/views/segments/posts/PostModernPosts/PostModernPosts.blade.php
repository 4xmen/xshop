@include('segments.posts.PostShelf.PostShelf', ['data' => $data, 'preset' => [
    'layout' => 'grid',
    'query' => (getSetting($data->area_name . '_' . $data->part . '_group') ?? 1) . ',id,DESC',
    'limit' => 4,
    'subtitle' => null,
    'btn' => null,
    'variant' => 'default',
]])
