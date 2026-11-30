<x-ui.section :data="$data" spacing="tight">
    @include('components.err')
    @if(cardCount() == 0)
        <x-ui.empty icon="ri-shopping-bag-3-line" :message="__('There is nothing added to card!')">
            <x-ui.button :href="productsUrl()" variant="outline" icon="ri-store-2-line">
                {{ __('Products') }}
            </x-ui.button>
        </x-ui.empty>
    @else
        <form method="post" class="safe-form" id="card-form">
            <input type="hidden" class="safe-url" data-url="{{route('client.card.check')}}">
            @csrf
            <ns-card
            :items='@json(cardItems())'
            :qs='{{\Cookie::get("q")}}'
            symbol="{{config('app.currency.symbol')}}"
            credit="{{auth('customer')->user()->credit??'0'}}"
            @if(auth('customer')->check())
                :addresses='@json(auth('customer')->user()->addresses)'
            @endif
            card-link="{{route('client.product-card-toggle','')}}/"
            discount-link="{{route('client.card.discount','')}}/"
            product-link="{{route('client.product','')}}/"
            credit-link="{{route('client.card.check.credit')}}"
            :transports='@json(transports())'
            :def-transport="{{defTrannsport()}}"
            :can-pay="{{!auth('customer')->check() || auth('customer')->user()->mobile == null ||  auth('customer')->user()->mobile == '' || auth('customer')->user()->addresses()->count() == 0?'false':'true'}}"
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
                @if(!auth('customer')->check())
                    <a href="{{ route('client.sign-in') }}" class="x-btn x-btn--light x-btn--block ns-card-cta">
                        <i class="ri-login-box-line" aria-hidden="true"></i>
                        {{ __('You need to sign in/up to continue') }}
                    </a>
                @else
                    <p class="ns-card-welcome">
                        {{ __('Welcome back') }}: <strong>{{ auth('customer')->user()->name }}</strong>
                    </p>
                    @if(auth('customer')->user()->mobile == null ||  auth('customer')->user()->mobile == '' || auth('customer')->user()->addresses()->count() == 0)
                        <a href="{{ route('client.profile') }}" class="x-btn x-btn--light x-btn--block ns-card-cta">
                            <i class="ri-user-settings-line" aria-hidden="true"></i>
                            {{ __('You need complete your information') }}
                        </a>
                    @endif
                @endif
            </ns-card>
        </form>
    @endif
</x-ui.section>
