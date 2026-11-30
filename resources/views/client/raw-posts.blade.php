@foreach($posts as $post)
    <x-ui.post-card :post="$post"/>
@endforeach
