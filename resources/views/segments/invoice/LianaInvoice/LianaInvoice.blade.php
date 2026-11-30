@php
    $customer = $invoice->customer;
    $address = $invoice->address;
    $footer = partSetting($data, 'desc');
    $hasNote = filled(trim(strip_tags((string) $footer)));
    $hasFooter = filled($invoice->desc) || $address != null || $hasNote;
@endphp
<x-ui.section :data="$data" spacing="tight">
    <article class="liana-sheet">
        <header class="liana-head">
            <div class="liana-brand">
                <x-ui.image :src="asset('upload/images/logo.png')" :alt="config('app.name')" class="liana-logo"
                            width="64" height="64" :lazy="false"/>
                <div>
                    <p class="liana-shop">{{ config('app.name') }}</p>
                    @php($hTag = pageHeading())<{{ $hTag }} class="liana-title">{{ $title ?? __('Invoice') }}</{{ $hTag }}>
                </div>
            </div>
            <x-ui.image :src="$qr->render(route('client.invoice', $invoice->hash))" :alt="__('QR code')"
                        class="qr-code" width="150" height="150" :lazy="false"/>
        </header>

        <dl class="liana-meta">
            <div>
                <dt>{{ __('Date') }}</dt>
                <dd>{{ $invoice->created_at?->ldate('Y-m-d') }}</dd>
            </div>
            <div>
                <dt>{{ __('Customer') }}</dt>
                <dd>{{ $customer?->name }}</dd>
            </div>
            <div>
                <dt>{{ __('ID') }}</dt>
                <dd>{{ $invoice->hash }} <span class="x-badge">{{ __($invoice->status) }}</span></dd>
            </div>
            <div>
                <dt>{{ __('Customer mobile') }}</dt>
                <dd dir="ltr">{{ $customer?->mobile }}</dd>
            </div>
        </dl>

        <div class="liana-scroll">
            <table class="table table-striped table-bordered align-middle text-center liana-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">{{ __('Product') }}</th>
                        <th scope="col">{{ __('Count') }}</th>
                        <th scope="col">{{ __('Quantity') }}</th>
                        <th scope="col">{{ __('Price') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->orders as $k => $order)
                        <tr>
                            <td>{{ $k + 1 }}</td>
                            <td>{{ $order->product?->name }}</td>
                            <td>{{ number_format($order->count) }}</td>
                            <td>
                                @if(($order->quantity->meta ?? null) == null)
                                    -
                                @else
                                    @foreach($order->quantity->meta as $m)
                                        <span>{!! $m['human_value'] ?? '-' !!}</span>
                                    @endforeach
                                @endif
                            </td>
                            <td>{{ number_format($order->price_total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td>-</td>
                        <td>{{ __('Transport') }} {{ number_format($invoice->transport_price) }}</td>
                        <td colspan="2">{{ __('Total price') }} <b>{{ number_format($invoice->total_price) }}</b></td>
                        <td>{{ __('Orders count') }}: ({{ number_format($invoice->count) }})</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($hasFooter)
        <footer class="inv-footer">
            @if(filled($invoice->desc))
                <p>{{ $invoice->desc }}</p>
            @endif
            @if($address != null)
                <p class="liana-address">
                    <strong>{{ __('Address') }}:</strong>
                    {{ $address->state?->name }}, {{ $address->city?->name }}, {{ $address->address }}, {{ $address->zip }}
                </p>
            @endif
            @if($hasNote)
                <div class="x-prose liana-note">
                    {!! $footer !!}
                </div>
            @endif
        </footer>
        @endif

        <button type="button" class="no-print x-btn x-btn--block liana-print" onclick="window.print()">
            <i class="ri-printer-line" aria-hidden="true"></i>
            {{ __('Print') }}
        </button>
    </article>
</x-ui.section>
