@switch($key)
    @case('desc')
        <div class="x-prose karen-prose">
            {!! fixShortCode($product->description) !!}
        </div>
        @break
    @case('table')
        <div class="x-prose karen-prose karen-scroll">
            {!! $product->table !!}
        </div>
        @break
    @case('info')
        <div class="karen-scroll">
            <table class="table table-striped table-bordered karen-meta">
                <tr>
                    <th class="w-50">{{ __('Item') }}</th>
                    <th>{{ __('Value') }}</th>
                </tr>
                @foreach($metas as $meta)
                    <tr>
                        <td>
                            <i class="{{ $meta['data']->icon }}" aria-hidden="true"></i>
                            {{ $meta['data']->label }}
                        </td>
                        <td class="text-center">{!! $meta['human_value'] !!}</td>
                    </tr>
                @endforeach
            </table>
        </div>
        @break
    @case('rate')
        <form id="rating-form" method="post" data-url="{{ route('client.rate') }}" class="karen-rate">
            @csrf
            <input type="hidden" name="rateable_id" value="{{ $product->id }}">
            <input type="hidden" name="rateable_type" value="{{ \App\Models\Product::class }}">
            @foreach($product->evaluations() as $e)
                <rate-input xtitle="{{ $e->title }}" xname="rate[{{ $e->id }}]"
                            :xvalue="{{ detectRateCustomer(\App\Models\Product::class, $product->id, $e->id) }}"></rate-input>
                <hr>
            @endforeach
            <button type="submit" class="x-btn x-btn--block">
                <i class="ri-send-plane-line" aria-hidden="true"></i>
                {{ __('Send') }}
            </button>
        </form>
        @break
@endswitch
