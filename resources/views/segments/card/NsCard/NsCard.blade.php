<section class="NsCard">
    @php($me = auth('customer')->user())
    @php($incomplete = $me && ($me->mobile == null || $me->mobile == '' || $me->addresses()->count() == 0))
    <div class="{{gfx()['container']}}">
        @include('components.err')
        @if(cardCount() == 0)
            {{-- Empty --}}
            <div class="nc-empty">
                <span class="nc-empty-icon" aria-hidden="true"><i class="ri-shopping-bag-3-line"></i></span>
                <p>{{__("There is nothing added to card!")}}</p>
                <a href="{{route('client.products')}}" class="nc-btn is-ghost">
                    <i class="ri-store-2-line" aria-hidden="true"></i>
                    {{__("Products")}}
                </a>
            </div>
        @else
            <form method="post" class="safe-form" id="card-form">
                <input type="hidden" class="safe-url" data-url="{{route('client.card.check')}}">
                @csrf
                <ns-card
                    :items='@json(cardItems())'
                    :qs='{{\Cookie::get("q")}}'
                    symbol="{{config('app.currency.symbol')}}"
                    credit="{{$me->credit ?? '0'}}"
                    @if($me)
                        :addresses='@json($me->addresses)'
                    @endif
                    card-link="{{route('client.product-card-toggle','')}}/"
                    discount-link="{{route('client.card.discount','')}}/"
                    product-link="{{route('client.product','')}}/"
                    credit-link="{{route('client.card.check.credit')}}"
                    :transports='@json(transports())'
                    :def-transport="{{defTrannsport()}}"
                    :can-pay="{{!$me || $incomplete ? 'false' : 'true'}}"
                    :translate='{{vueTranslate([
                    'shopping-card' => __('Shopping card'),
                    'transport' => __('Transport'),
                    'discount-pay' => __('Payment & discount'),
                    'total-price' => __('Total price'),
                    'image' => __('Image'),
                    'name' => __('Name'),
                    'quantity' => __('Quantity'),
                    'price' => __('Price'),
                    'count' => __('Count'),
                    'sent-to' => __('Sent to'),
                    'check-dis' => __('Check discount'),
                    'check' => __('Check'),
                    'extra-desc' => __('Extra description'),
                    'your-msg' => __('Your message for this order...'),
                    'pay-now' => __('Pay now'),
                    'plz' => __('Please, Login or complete information to pay'),
                    'cr' => __('I will pay this amount from my account credit')
                    ])}}'
                >
                    {{-- Customer --}}
                    @if(!$me)
                        <a href="{{route('client.sign-in')}}" class="nc-btn">
                            <i class="ri-login-box-line" aria-hidden="true"></i>
                            {{__("You need to sign in/up to continue")}}
                        </a>
                    @else
                        <div class="nc-who">
                            <img src="{{$me->avatar()}}" alt="{{$me->name}}">
                            <span class="nc-who-text">
                                <small>{{__("Welcome back")}}</small>
                                <strong>{{$me->name}}</strong>
                            </span>
                        </div>
                        @if($incomplete)
                            <a href="{{route('client.profile')}}" class="nc-btn is-warn">
                                <i class="ri-user-settings-line" aria-hidden="true"></i>
                                {{__("You need complete your information")}}
                            </a>
                        @endif
                    @endif
                </ns-card>
            </form>
        @endif
    </div>
</section>
