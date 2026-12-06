<section id="AvisaCustomer" class="live-setting" data-live="{{$data->area_name.'_'.$data->part}}">
    @php($me = auth('customer')->user())
    @php($symbol = config('app.currency.symbol'))
    <div class="{{gfx()['container']}} ac-layout">
        {{-- Sidebar --}}
        <aside class="ac-side">
            <div class="ac-me">
                <button type="button" class="ac-avatar" onclick="document.querySelector('#avatar').click();"
                        aria-label="{{__("Avatar")}}">
                    <img src="{{$me->avatar()}}" alt="{{$me->name}}">
                    <span class="ac-avatar-edit" aria-hidden="true"><i class="ri-camera-line"></i></span>
                </button>
                <div class="ac-me-text">
                    <span class="ac-hello">{{__("Welcome back")}}</span>
                    <strong class="ac-name">{{$me->name}}</strong>
                </div>
            </div>
            <nav aria-label="{{__("Dashboard")}}">
                <ul class="tab-control ac-nav" id="avisa-tabs">
                    <li><a href="#summary" class="active"><i class="ri-home-5-line" aria-hidden="true"></i><span>{{__("Summary")}}</span></a></li>
                    <li><a href="#invoices"><i class="ri-file-list-3-line" aria-hidden="true"></i><span>{{__("Invoices")}}</span></a></li>
                    <li><a href="#profile"><i class="ri-user-3-line" aria-hidden="true"></i><span>{{__("Profile")}}</span></a></li>
                    <li><a href="#addresses"><i class="ri-map-pin-user-line" aria-hidden="true"></i><span>{{__("Addresses")}}</span></a></li>
                    <li><a href="#credit"><i class="ri-wallet-3-line" aria-hidden="true"></i><span>{{__("Credit")}}</span></a></li>
                    <li><a href="#tickets"><i class="ri-customer-service-2-line" aria-hidden="true"></i><span>{{__("Tickets")}}</span></a></li>
                    <li><a href="#submit-ticket"><i class="ri-mail-add-line" aria-hidden="true"></i><span>{{__("Submit new ticket")}}</span></a></li>
                    <li><a href="#comments"><i class="ri-chat-3-line" aria-hidden="true"></i><span>{{__("Comments")}}</span></a></li>
                    <li><a href="#favs"><i class="ri-heart-3-line" aria-hidden="true"></i><span>{{__("Favorites")}}</span></a></li>
                </ul>
            </nav>
            <a href="{{route('client.sign-out')}}" class="ac-out">
                <i class="ri-logout-box-r-line" aria-hidden="true"></i>{{__("Sign-out")}}
            </a>
        </aside>

        <div class="ac-main" id="tabs-content">
            {{-- Notifications --}}
            @include('components.err')
            @if(cardCount() > 0)
                <div class="ac-note is-info">
                    <i class="ri-shopping-bag-3-line" aria-hidden="true"></i>
                    <div class="ac-note-text">
                        <strong>{{__("System notification")}}</strong>
                        <span>{{__("You have some products in your shopping card.")}}</span>
                    </div>
                    <a href="{{route('client.card')}}" class="ac-btn is-sm">{{__("Continue")}}</a>
                </div>
            @endif
            @if($me->name == null || trim($me->name) == '')
                <div class="ac-note is-warn">
                    <i class="ri-error-warning-line" aria-hidden="true"></i>
                    <div class="ac-note-text">
                        <strong>{{__("System notification")}}</strong>
                        <span>{{__("Your information is insufficient, Please complete your information")}}</span>
                    </div>
                </div>
            @endif
            @if($me->addresses()->count() == 0)
                <div class="ac-note is-warn">
                    <i class="ri-map-pin-line" aria-hidden="true"></i>
                    <div class="ac-note-text">
                        <strong>{{__("System notification")}}</strong>
                        <span>{{__("You need at least one address to order, Please add address")}}</span>
                    </div>
                </div>
            @endif

            {{-- Summary --}}
            <div class="tab active" id="summary">
                <h2 class="ac-h">{{__("Summary")}}</h2>
                <div class="ac-stats">
                    @foreach([
                        ['invoices', 'ri-file-list-3-line', __("Invoices"), number_format($me->invoices()->count()), '#1570ef'],
                        ['credit', 'ri-wallet-3-line', __("Credits"), number_format($me->credit).' '.$symbol, '#079455'],
                        ['tickets', 'ri-customer-service-2-line', __("Tickets"), number_format($me->tickets()->count()), '#7a5af8'],
                        ['addresses', 'ri-map-pin-line', __("Addresses"), number_format($me->addresses()->count()), '#dc6803'],
                        ['comments', 'ri-chat-3-line', __("Comments"), number_format($me->comments()->count()), '#0e9384'],
                        ['favs', 'ri-heart-3-line', __("Favorites"), number_format($me->favorites()->count()), '#dd2590'],
                    ] as [$tab, $icon, $label, $value, $color])
                        <a href="#{{$tab}}" class="ac-stat" style="--c: {{$color}}">
                            <span class="ac-stat-icon" aria-hidden="true"><i class="{{$icon}}"></i></span>
                            <span class="ac-stat-label">{{$label}}</span>
                            <strong class="ac-stat-value">{{$value}}</strong>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Invoices --}}
            <div class="tab" id="invoices">
                <h2 class="ac-h">{{__("Invoices")}}</h2>
                @php($invoices = $me->invoices()->orderByDesc('id')->get())
                @if($invoices->count() == 0)
                    <p class="ac-empty"><i class="ri-file-list-3-line" aria-hidden="true"></i>{{__("There is nothing to show!")}}</p>
                @else
                    <div class="ac-table-wrap">
                        <table class="ac-table">
                            <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{__("Datetime")}}</th>
                                <th scope="col">{{__("Orders count")}}</th>
                                <th scope="col">{{__("Total price")}}</th>
                                <th scope="col">{{__("Status")}}</th>
                                <th scope="col"><span class="visually-hidden">{{__("Invoice")}}</span></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($invoices as $inv)
                                <tr>
                                    <td data-label="#"><span class="ac-code">{{$inv->hash}}</span></td>
                                    <td data-label="{{__("Datetime")}}">{{$inv->created_at->ldate('Y-m-d H:i')}}</td>
                                    <td data-label="{{__("Orders count")}}">{{number_format($inv->count)}}</td>
                                    <td data-label="{{__("Total price")}}"><strong>{{number_format($inv->total_price)}} {{$symbol}}</strong></td>
                                    <td data-label="{{__("Status")}}">
                                        <span class="ac-status inv-{{$inv->status}}" data-status="{{$inv->status}}">{{__($inv->status)}}</span>
                                    </td>
                                    <td class="ac-actions">
                                        @if(in_array($inv->status, ['PENDING', 'CANCELED', 'FAILED']) && $inv->created_at->timestamp > (time() - 3600))
                                            <a href="{{route('client.pay', $inv->hash)}}" class="ac-btn is-sm">
                                                <i class="ri-secure-payment-line" aria-hidden="true"></i>{{__("Pay now")}}
                                            </a>
                                        @endif
                                        <a href="{{route('client.invoice', $inv->hash)}}" class="ac-icon-btn"
                                           aria-label="{{__("Invoice")}} {{$inv->hash}}" title="{{__("Invoice")}}">
                                            <i class="ri-eye-line" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Profile --}}
            <div class="tab" id="profile">
                <h2 class="ac-h">{{__("Profile")}}</h2>
                <form action="{{route('client.profile.save')}}" method="post" enctype="multipart/form-data" class="ac-panel">
                    @csrf
                    <div class="ac-form">
                        <div class="ac-field">
                            <label for="ac-name">{{__('Name')}}</label>
                            <input name="name" id="ac-name" type="text" autocomplete="name"
                                   class="form-control @error('name') is-invalid @enderror" placeholder="{{__('Name')}}"
                                   value="{{old('name', $me->name ?? null)}}">
                        </div>
                        <div class="ac-field">
                            <label for="ac-email">{{__('Email')}}</label>
                            <input name="email" id="ac-email" type="email" autocomplete="email"
                                   class="form-control @error('email') is-invalid @enderror" placeholder="{{__('Email')}}"
                                   value="{{old('email', $me->email ?? null)}}">
                        </div>
                        <div class="ac-field">
                            <label for="ac-mobile">{{__('Mobile')}}</label>
                            <input name="mobile" id="ac-mobile" type="tel" autocomplete="tel" @if(config('app.sms.sign')) readonly @endif
                                   class="form-control @error('mobile') is-invalid @enderror" placeholder="{{__('Mobile')}}"
                                   value="{{old('mobile', $me->mobile ?? null)}}" minlength="10">
                        </div>
                        <div class="ac-field">
                            <label for="dp">{{__('Date of born')}}</label>
                            <vue-datetime-picker-input
                                :xmax="{{strtotime('yesterday')}}"
                                xid="dp" xname="dob" xtitle="{{__("Date of born")}}"
                                @if(app()->getLocale() != 'fa') def-tab="1" xshow="date" @else xshow="pdate" @endif
                                :xvalue="{{strtotime($me->dob)}}"
                                :timepicker="false"
                            ></vue-datetime-picker-input>
                        </div>
                        <div class="ac-field">
                            <label for="ac-height">{{__('Height')}}</label>
                            <input name="height" id="ac-height" type="text" inputmode="numeric"
                                   class="form-control @error('height') is-invalid @enderror" placeholder="{{__('Height')}}"
                                   value="{{old('height', $me->height ?? null)}}" minlength="2">
                        </div>
                        <div class="ac-field">
                            <label for="ac-weight">{{__('Weight')}}</label>
                            <input name="weight" id="ac-weight" type="text" inputmode="numeric"
                                   class="form-control @error('weight') is-invalid @enderror" placeholder="{{__('Weight')}}"
                                   value="{{old('weight', $me->weight ?? null)}}" minlength="2">
                        </div>
                        <div class="ac-field">
                            <label for="sex">{{__('Sex')}}</label>
                            <select name="sex" id="sex" class="form-control">
                                <option value="MALE">{{__("Male")}}</option>
                                <option value="FEMALE" @if($me->sex == 'FEMALE') selected @endif>{{__("Female")}}</option>
                            </select>
                        </div>
                        <div class="ac-field">
                            <label for="avatar">{{__("Avatar")}}</label>
                            <input type="file" name="avatar" id="avatar" class="form-control" accept="image/jpeg">
                        </div>
                    </div>

                    <fieldset class="ac-fieldset">
                        <legend>{{__('Password')}}</legend>
                        <p class="ac-hint">{{__("If you want to change the password, choose both the same. Otherwise, leave the password field blank.")}}</p>
                        <div class="ac-form">
                            <div class="ac-field">
                                <label for="ac-password">{{__('Password')}}</label>
                                <input name="password" id="ac-password" type="password" autocomplete="new-password"
                                       class="form-control @error('password') is-invalid @enderror" placeholder="{{__('Password')}}">
                            </div>
                            <div class="ac-field">
                                <label for="ac-password2">{{__('password repeat')}}</label>
                                <input name="password_confirmation" id="ac-password2" type="password" autocomplete="new-password"
                                       class="form-control @error('password_confirmation') is-invalid @enderror"
                                       placeholder="{{__('password repeat')}}">
                            </div>
                        </div>
                    </fieldset>

                    <div class="ac-submit-row">
                        <button class="ac-btn">
                            <i class="ri-save-3-line" aria-hidden="true"></i>{{__('Save')}}
                        </button>
                    </div>
                </form>
            </div>

            {{-- Addresses --}}
            <div class="tab" id="addresses">
                <h2 class="ac-h">{{__("Addresses")}}</h2>
                <address-input
                    list-link="{{route('client.addresses')}}"
                    add-link="{{route('client.address.store')}}"
                    update-link="{{route('client.address.update','')}}"
                    rem-link="{{route('client.address.destroy','')}}"
                    state-link="{{route('v1.state.index')}}"
                    cities-link="{{route('v1.state.show','')}}"
                    :dark-mode="false"
                    :translate='{{vueTranslate([
                        'addr-editor' => __('Address editor'),
                        'state' => __('State'),
                        'city' => __('City'),
                        'address' => __('Address'),
                        'post-code' => __('Post code'),
                    ])}}'
                ></address-input>
            </div>

            {{-- Credit --}}
            <div class="tab" id="credit">
                <h2 class="ac-h">{{__("Credit")}}</h2>
                <div class="ac-credit">
                    <div class="ac-balance">
                        <span class="ac-balance-label"><i class="ri-wallet-3-line" aria-hidden="true"></i>{{__("Credits")}}</span>
                        <strong class="ac-balance-value">{{number_format($me->credit)}} <small>{{$symbol}}</small></strong>
                    </div>
                    <form action="{{route('client.credit.charge.process')}}" method="post" class="ac-panel ac-charge">
                        @csrf
                        <h3 class="ac-sub">{{__("Increase credit")}}</h3>
                        <div class="ac-field">
                            <label for="amount">{{__("Amount")}}</label>
                            <currency-input xname="amount" xid="amount" :xvalue="100000"></currency-input>
                        </div>
                        <button class="ac-btn">
                            <i class="ri-secure-payment-line" aria-hidden="true"></i>{{__("Pay now")}}
                        </button>
                    </form>
                </div>

                <h3 class="ac-sub">{{__("Credit history")}}</h3>
                @if($me->creditHistory->count() == 0)
                    <p class="ac-empty"><i class="ri-history-line" aria-hidden="true"></i>{{__("There is nothing to show!")}}</p>
                @else
                    <ul class="ac-history">
                        @foreach($me->creditHistory as $cr)
                            @php($crData = is_array($cr->data) ? $cr->data : json_decode((string)$cr->data, true))
                            <li class="{{$cr->amount > 0 ? 'is-in' : 'is-out'}}">
                                <span class="ac-history-icon" aria-hidden="true">
                                    <i class="{{$cr->amount > 0 ? 'ri-arrow-down-line' : 'ri-arrow-up-line'}}"></i>
                                </span>
                                <div class="ac-history-text">
                                    <span>{{$crData['message'] ?? __("Credit")}}</span>
                                    <time>{{$cr->created_at->ldate('Y-m-d H:i')}}</time>
                                </div>
                                <strong class="ac-history-amount">{{$cr->amount > 0 ? '+' : ''}}{{number_format($cr->amount)}} {{$symbol}}</strong>
                                @if($cr->invoice_id != null && $cr->invoice)
                                    <a href="{{route('client.invoice', $cr->invoice->hash)}}" class="ac-icon-btn"
                                       aria-label="{{__("Invoice")}} {{$cr->invoice->hash}}" title="{{__("Invoice")}}">
                                        <i class="ri-eye-line" aria-hidden="true"></i>
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Tickets --}}
            <div class="tab" id="tickets">
                <div class="ac-h-row">
                    <h2 class="ac-h">{{__("Tickets")}}</h2>
                    <a href="#submit-ticket" class="ac-btn is-sm is-ghost">
                        <i class="ri-add-line" aria-hidden="true"></i>{{__("Submit new ticket")}}
                    </a>
                </div>
                @php($tickets = $me->main_tickets()->orderByDesc('id')->get())
                @if($tickets->count() == 0)
                    <p class="ac-empty"><i class="ri-customer-service-2-line" aria-hidden="true"></i>{{__("There is nothing to show!")}}</p>
                @else
                    <ul class="ac-list">
                        @foreach($tickets as $ticket)
                            <li>
                                <a href="{{route('client.ticket.show', $ticket->id)}}" class="ac-list-item">
                                    <span class="ac-list-icon" aria-hidden="true"><i class="ri-chat-1-line"></i></span>
                                    <span class="ac-list-text">
                                        <strong>{{$ticket->title}}</strong>
                                        <time>{{$ticket->created_at?->ldate('Y-m-d')}}</time>
                                    </span>
                                    <span class="ac-status" data-status="{{$ticket->status}}">{{__($ticket->status)}}</span>
                                    <i class="ri-arrow-right-s-line ac-chevron" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- New ticket --}}
            <div class="tab" id="submit-ticket">
                <h2 class="ac-h">{{__("Submit new ticket")}}</h2>
                <form action="{{route('client.ticket.submit')}}" method="post" class="ac-panel">
                    @csrf
                    <div class="ac-field">
                        <label for="title">{{__("Title")}}</label>
                        <input type="text" id="title" name="title" value="{{old('title')}}" placeholder="{{__("Title")}}"
                               class="form-control">
                    </div>
                    <div class="ac-field">
                        <label for="ac-body">{{__("Description Text")}}</label>
                        <textarea rows="6" name="body" id="ac-body" class="form-control"
                                  placeholder="{{__("Your message ...")}}">{{old('body')}}</textarea>
                    </div>
                    <div class="ac-submit-row">
                        <button class="ac-btn">
                            <i class="ri-send-plane-2-line" aria-hidden="true"></i>{{__("Send ticket")}}
                        </button>
                    </div>
                </form>
            </div>

            {{-- Comments --}}
            <div class="tab" id="comments">
                <h2 class="ac-h">{{__("Comments")}}</h2>
                @if($me->comments()->count() == 0)
                    <p class="ac-empty"><i class="ri-chat-3-line" aria-hidden="true"></i>{{__("You don't have any comments, We are so pleased to hear your look-out")}}</p>
                @else
                    <ul class="ac-comments">
                        @foreach($me->comments as $comment)
                            <li class="ac-comment">
                                <div class="ac-comment-head">
                                    <strong>{{$comment->commentable?->name ?? $comment->commentable?->title}}</strong>
                                    <time>{{$comment->created_at->ldate('Y-m-d')}}</time>
                                </div>
                                <p>{{$comment->body}}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Favorites --}}
            <div class="tab" id="favs">
                <h2 class="ac-h">{{__("Favorites")}}</h2>
                @if($me->favorites->count() == 0)
                    <p class="ac-empty"><i class="ri-heart-3-line" aria-hidden="true"></i>{{__("There is nothing to show!")}}</p>
                @else
                    <div class="ac-favs">
                        @foreach($me->favorites as $fav)
                            <article class="ac-fav">
                                <a href="{{route('client.product', $fav->slug)}}" class="ac-fav-img">
                                    <img src="{{$fav->imgUrl()}}" alt="{{$fav->name}}" loading="lazy">
                                </a>
                                <div class="ac-fav-body">
                                    <h3><a href="{{route('client.product', $fav->slug)}}">{{$fav->name}}</a></h3>
                                    <p>{{$fav->excerpt}}</p>
                                </div>
                                <button type="button" class="fav-btn ac-fav-btn" data-slug="{{$fav->slug}}"
                                        data-is-fav="{{$fav->isFav()}}" title="{{__("Add to / Remove from favorites")}}"
                                        aria-label="{{__("Add to / Remove from favorites")}}">
                                    <i class="ri-heart-line" aria-hidden="true"></i>
                                    <i class="ri-heart-fill" aria-hidden="true"></i>
                                </button>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
