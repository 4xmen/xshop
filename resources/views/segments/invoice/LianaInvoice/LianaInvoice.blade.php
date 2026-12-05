<section class="LianaInvoice live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($symbol = config('app.currency.symbol'))
    @php($footer = getSetting($data->area_name.'_'.$data->part.'_desc'))
    @php($hTag = findArea($data->area_name)?->use_default ? 'h2' : 'h1')
    <div class="{{gfx()['container']}}">
        <article class="li-doc">
            {{-- Head --}}
            <header class="li-head">
                <div class="li-brand">
                    <img src="{{asset('upload/images/'.(file_exists(public_path('upload/images/logo.png')) ? 'logo.png' : 'logo.svg'))}}"
                         class="li-logo" alt="{{config('app.name')}}">
                    <strong>{{config('app.name')}}</strong>
                </div>
                <div class="li-id">
                    <{{$hTag}} class="li-title">{{__("Invoice")}}</{{$hTag}}>
                    <span class="li-code">#{{$invoice->hash}}</span>
                    <span class="li-status" data-status="{{$invoice->status}}">{{__($invoice->status)}}</span>
                </div>
                <img src="{{$qr->render(route('client.invoice',$invoice->hash))}}" alt="QR" class="li-qr">
            </header>

            {{-- Meta --}}
            <dl class="li-meta">
                <div>
                    <dt>{{__("Date")}}</dt>
                    <dd>{{$invoice->created_at->ldate('Y-m-d')}}</dd>
                </div>
                <div>
                    <dt>{{__("Customer")}}</dt>
                    <dd>{{$invoice->customer->name}}</dd>
                </div>
                <div>
                    <dt>{{__("Customer mobile")}}</dt>
                    <dd><span class="li-ltr">{{$invoice->customer->mobile}}</span></dd>
                </div>
                @if($invoice->address != null)
                    <div class="li-meta-wide">
                        <dt>{{__("Address")}}</dt>
                        <dd>
                            {{$invoice->address->state->name}}, {{$invoice->address->city->name}},
                            {{$invoice->address->address}}
                            @if($invoice->address->zip)
                                <span class="li-ltr">({{$invoice->address->zip}})</span>
                            @endif
                        </dd>
                    </div>
                @endif
            </dl>

            {{-- Items --}}
            <table class="li-table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>{{__("Product")}}</th>
                    <th>{{__("Quantity")}}</th>
                    <th>{{__("Count")}}</th>
                    <th>{{__("Price")}}</th>
                </tr>
                </thead>
                <tbody>
                @foreach($invoice->orders as $k => $order)
                    <tr>
                        <td>{{$k + 1}}</td>
                        <td class="li-product">{{$order->product->name}}</td>
                        <td data-label="{{__("Quantity")}}">
                            @if(($order->quantity->meta ?? null) == null)
                                <span class="li-none">-</span>
                            @else
                                <span class="li-variants">
                                    @foreach($order->quantity->meta as $m)
                                        <span>{!! $m['human_value'] ?? '-' !!}</span>
                                    @endforeach
                                </span>
                            @endif
                        </td>
                        <td data-label="{{__("Count")}}">&times;{{number_format($order->count)}}</td>
                        <td data-label="{{__("Price")}}" class="li-num">{{number_format($order->price_total)}}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            {{-- Totals --}}
            <div class="li-bottom">
                @if(trim((string)$invoice->desc) != '')
                    <div class="li-note">
                        <h2>{{__("Description")}}</h2>
                        <p>{{$invoice->desc}}</p>
                    </div>
                @endif
                <dl class="li-totals">
                    <div>
                        <dt>{{__("Orders count")}}</dt>
                        <dd>{{number_format($invoice->count)}}</dd>
                    </div>
                    <div>
                        <dt>{{__("Transport")}}</dt>
                        <dd>{{number_format($invoice->transport_price)}} <small>{{$symbol}}</small></dd>
                    </div>
                    <div class="li-grand">
                        <dt>{{__("Total price")}}</dt>
                        <dd>{{number_format($invoice->total_price)}} <small>{{$symbol}}</small></dd>
                    </div>
                </dl>
            </div>

            {{-- Footer --}}
            @if(trim(strip_tags((string)$footer)) != '')
                <footer class="li-footer">
                    {!! $footer !!}
                </footer>
            @endif
        </article>

        <div class="li-actions no-print">
            <button type="button" class="li-print" onclick="window.print()">
                <i class="ri-printer-line" aria-hidden="true"></i>
                {{__("Print")}}
            </button>
        </div>
    </div>
</section>
