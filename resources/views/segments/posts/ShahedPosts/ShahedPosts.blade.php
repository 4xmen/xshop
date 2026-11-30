@include('segments.posts.PostShelf.PostShelf', ['data' => $data, 'preset' => [
    'layout' => 'grid',
    'query' => '0,updated_at,DESC',
    'limit' => 3,
    'subtitle' => null,
    'btn' => __('Read the Blog'),
    'url' => postsUrl(),
    'variant' => 'default',
]])
