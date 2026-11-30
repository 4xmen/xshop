@foreach($products as $product)
    <div class="{{getSetting('grid-class')}}">
        @include(productGridBlade(),compact('product'))
    </div>
@endforeach
