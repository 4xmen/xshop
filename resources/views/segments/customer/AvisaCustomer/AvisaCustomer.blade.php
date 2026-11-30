@php
    $customer = auth('customer')->user();
    $currency = config('app.currency.symbol');
    $addressCount = $customer->addresses()->count();
    $commentCount = $customer->comments()->count();
    $stats = [
        ['icon' => 'ri-list-check-3', 'label' => __('Invoices'), 'value' => number_format($customer->invoices()->count())],
        ['icon' => 'ri-bank-card-2-line', 'label' => __('Credits'), 'value' => number_format($customer->credit) . ' ' . $currency],
        ['icon' => 'ri-customer-service-2-line', 'label' => __('Tickets'), 'value' => number_format($customer->tickets()->count())],
        ['icon' => 'ri-map-pin-line', 'label' => __('Addresses'), 'value' => number_format($addressCount)],
        ['icon' => 'ri-message-3-line', 'label' => __('Comments'), 'value' => number_format($commentCount)],
        ['icon' => 'ri-hearts-line', 'label' => __('Favorites'), 'value' => number_format($customer->favorites()->count())],
    ];
    $tabs = [
        'summary' => ['ri-home-2-line', __('Summary')],
        'invoices' => ['ri-file-list-3-line', __('Invoices')],
        'profile' => ['ri-user-3-line', __('Profile')],
        'addresses' => ['ri-map-pin-user-line', __('Addresses')],
        'credit' => ['ri-bank-card-2-line', __('Credit')],
        'tickets' => ['ri-customer-service-fill', __('Tickets')],
        'submit-ticket' => ['ri-mail-add-line', __('Submit new ticket')],
        'comments' => ['ri-message-2-line', __('Comments')],
        'favs' => ['ri-hearts-line', __('Favorites')],
    ];
    $hTag = pageHeading();
@endphp
<x-ui.section :data="$data" id="AvisaCustomer" spacing="tight">
    <div class="avisa-layout">
        <aside class="avisa-side">
            <div class="avisa-user">
                <label for="avatar" class="avisa-avatar" title="{{ __('Avatar') }}">
                    <x-ui.image :src="$customer->avatar()" :alt="$customer->name" width="128" height="128"
                                :lazy="false"/>
                    <i class="ri-camera-line" aria-hidden="true"></i>
                </label>
                <div class="avisa-hello">
                    <span>{{ __('Welcome back') }}</span>
                    <{{ $hTag }} class="avisa-name">{{ $customer->name }}</{{ $hTag }}>
                </div>
            </div>
            <nav aria-label="{{ __('Profile') }}">
                <ul class="tab-control" id="avisa-tabs">
                    @foreach($tabs as $id => [$icon, $label])
                        <li>
                            <a href="#{{ $id }}" @class(['active' => $loop->first])>
                                <i class="{{ $icon }}" aria-hidden="true"></i>
                                <span>{{ $label }}</span>
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="{{ route('client.sign-out') }}" class="avisa-signout">
                            <i class="ri-logout-box-line" aria-hidden="true"></i>
                            <span>{{ __('Sign-out') }}</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <div class="avisa-main" id="tabs-content">
            @include('components.err')
            @if(cardCount() > 0)
                <div class="alert alert-info avisa-alert">
                    <div>
                        <h2 class="alert-heading">{{ __('System notification') }}</h2>
                        <p>{{ __('You have some products in your shopping card.') }}</p>
                    </div>
                    <x-ui.button :href="route('client.card')" size="sm">{{ __('Continue') }}</x-ui.button>
                </div>
            @endif
            @if($customer->name == null || trim($customer->name) == '')
                <div class="alert alert-danger avisa-alert">
                    <div>
                        <h2 class="alert-heading">{{ __('System notification') }}</h2>
                        <p>{{ __('Your information is insufficient, Please complete your information') }}</p>
                    </div>
                </div>
            @endif
            @if($addressCount == 0)
                <div class="alert alert-danger avisa-alert">
                    <div>
                        <h2 class="alert-heading">{{ __('System notification') }}</h2>
                        <p>{{ __('You need at least one address to order, Please add address') }}</p>
                    </div>
                </div>
            @endif

            <div class="tab active" id="summary">
                <h2 class="avisa-title">{{ __('Summary') }}</h2>
                <div class="avisa-stats">
                    @foreach($stats as $stat)
                        <div class="avisa-grid">
                            <div class="grid-item">
                                <i class="{{ $stat['icon'] }}" aria-hidden="true"></i>
                                <p class="avisa-stat__value">{{ $stat['value'] }}</p>
                                <p class="avisa-stat__label">{{ $stat['label'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="tab" id="invoices">
                <h2 class="avisa-title">{{ __('Invoices') }}</h2>
                <div class="avisa-scroll">
                    <table class="table table-striped text-center avisa-table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ __('Datetime') }}</th>
                                <th scope="col">{{ __('Orders count') }}</th>
                                <th scope="col">{{ __('Total price') }}</th>
                                <th scope="col">{{ __('Status') }}</th>
                                <th scope="col"><span class="visually-hidden">{{ __('Actions') }}</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->invoices()->orderByDesc('id')->get() as $inv)
                                <tr>
                                    <td>{{ $inv->hash }}</td>
                                    <td>{{ $inv->created_at?->ldate('Y-m-d H:i') }}</td>
                                    <td>{{ number_format($inv->count) }}</td>
                                    <td><b>{{ number_format($inv->total_price) }} {{ $currency }}</b></td>
                                    <td><span class="inv-{{ $inv->status }}">{{ __($inv->status) }}</span></td>
                                    <td class="avisa-actions">
                                        <a href="{{ route('client.invoice', $inv->hash) }}"
                                           class="x-btn x-btn--outline x-btn--sm x-btn--icon" aria-label="{{ __('View') }}">
                                            <i class="ri-eye-line" aria-hidden="true"></i>
                                        </a>
                                        @if(in_array($inv->status, ['PENDING', 'CANCELED', 'FAILED']) && $inv->created_at?->timestamp > (time() - 3600))
                                            <a href="{{ route('client.pay', $inv->hash) }}" class="x-btn x-btn--outline x-btn--sm">
                                                <i class="ri-secure-payment-line" aria-hidden="true"></i>
                                                {{ __('Pay now') }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <x-ui.empty icon="ri-file-list-3-line" :message="__('Nothing to show yet')"/>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab" id="profile">
                <h2 class="avisa-title">{{ __('Profile') }}</h2>
                <div class="alert alert-info avisa-alert">
                    <p>{{ __('If you want to change the password, choose both the same. Otherwise, leave the password field blank.') }}</p>
                </div>
                <form action="{{route('client.profile.save')}}" method="post" enctype="multipart/form-data"
                      class="avisa-form">
                    @csrf
                    <div class="avisa-fields avisa-fields--3">
                        <div class="avisa-field">
                            <label for="name" class="form-label">{{ __('Name') }}</label>
                            <input name="name" id="name" type="text" autocomplete="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="{{ __('Name') }}"
                                   value="{{ old('name', $customer->name ?? null) }}"/>
                        </div>
                        <div class="avisa-field">
                            <label for="email" class="form-label">{{ __('Email') }}</label>
                            <input name="email" id="email" type="email" autocomplete="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="{{ __('Email') }}"
                                   value="{{ old('email', $customer->email ?? null) }}"/>
                        </div>
                        <div class="avisa-field">
                            <label for="mobile" class="form-label">{{ __('Mobile') }}</label>
                            <input name="mobile" id="mobile" type="text" @if(config('app.sms.sign')) readonly @endif
                                   class="form-control @error('mobile') is-invalid @enderror"
                                   placeholder="{{ __('Mobile') }}" autocomplete="tel" dir="ltr"
                                   value="{{ old('mobile', $customer->mobile ?? null) }}"
                                   min-length="10"/>
                        </div>
                    </div>
                    <div class="avisa-fields avisa-fields--4">
                        <div class="avisa-field">
                            <label for="dp" class="form-label">{{ __('Date of born') }}</label>
                            <vue-datetime-picker-input
                                :xmax="{{strtotime('yesterday')}}"
                                xid="dp" xname="dob" xtitle="{{__("Date of born")}}"
                                @if(app()->getLocale() != 'fa')  def-tab="1" xshow="date" @else xshow="pdate"
                                @endif
                                :xvalue="{{ $customer->dob ? strtotime($customer->dob) : 'null' }}"
                                :timepicker="false"
                            ></vue-datetime-picker-input>
                        </div>
                        <div class="avisa-field">
                            <label for="height" class="form-label">{{ __('Height') }}</label>
                            <input name="height" id="height" type="text" inputmode="decimal"
                                   class="form-control @error('height') is-invalid @enderror"
                                   placeholder="{{ __('Height') }}"
                                   value="{{ old('height', $customer->height ?? null) }}"
                                   minlength="2"/>
                        </div>
                        <div class="avisa-field">
                            <label for="weight" class="form-label">{{ __('Weight') }}</label>
                            <input name="weight" id="weight" type="text" inputmode="decimal"
                                   class="form-control @error('weight') is-invalid @enderror"
                                   placeholder="{{ __('Weight') }}"
                                   value="{{ old('weight', $customer->weight ?? null) }}"
                                   minlength="2"/>
                        </div>
                        <div class="avisa-field">
                            <label for="sex" class="form-label">{{ __('Sex') }}</label>
                            <select name="sex" id="sex" class="form-select">
                                <option value="MALE">{{ __('Male') }}</option>
                                <option value="FEMALE" @selected($customer->sex == 'FEMALE')>{{ __('Female') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="avisa-fields avisa-fields--3">
                        <div class="avisa-field">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input name="password" id="password" type="password" autocomplete="new-password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="{{ __('Password') }}" value=""/>
                        </div>
                        <div class="avisa-field">
                            <label for="password_confirmation" class="form-label">{{ __('password repeat') }}</label>
                            <input name="password_confirmation" id="password_confirmation" type="password"
                                   autocomplete="new-password"
                                   class="form-control @error('password_confirmation') is-invalid @enderror"
                                   placeholder="{{ __('password repeat') }}" value=""/>
                        </div>
                        <div class="avisa-field">
                            <label for="avatar" class="form-label">{{ __('Avatar') }}</label>
                            <input type="file" name="avatar" class="form-control" id="avatar" accept="image/jpeg">
                        </div>
                    </div>
                    <button type="submit" class="x-btn x-btn--block">
                        <i class="ri-save-3-line" aria-hidden="true"></i>
                        {{ __('Save') }}
                    </button>
                </form>
            </div>

            <div class="tab" id="credit">
                <h2 class="avisa-title">{{ __('Credit') }}</h2>
                <div class="avisa-grid avisa-grid--wide">
                    <div class="grid-item">
                        <i class="ri-bank-card-2-line" aria-hidden="true"></i>
                        <p class="avisa-stat__value">{{ number_format($customer->credit) }} {{ $currency }}</p>
                        <p class="avisa-stat__label">{{ __('Credits') }}</p>
                    </div>
                </div>

                <form action="{{route('client.credit.charge.process')}}" method="post" class="card avisa-card">
                    @csrf
                    <h3 class="card-header">{{ __('Increase credit') }}</h3>
                    <div class="card-body avisa-field">
                        <label for="amount" class="form-label">{{ __('Amount') }}</label>
                        <currency-input xname="amount" xid="amount" :xvalue="100000"></currency-input>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="x-btn x-btn--outline x-btn--block">
                            {{ __('Pay now') }}
                            <i class="ri-secure-payment-line" aria-hidden="true"></i>
                        </button>
                    </div>
                </form>

                <h3 class="avisa-subtitle">{{ __('Credit history') }}</h3>
                <ul class="avisa-history">
                    @foreach($customer->creditHistory as $cr)
                        @php
                            $crData = json_decode((string) $cr->data);
                        @endphp
                        <li @class(['avisa-history__item', 'is-plus' => $cr->amount > 0, 'is-minus' => $cr->amount <= 0])>
                            @if($cr->invoice_id != null && $cr->invoice)
                                <a href="{{ route('client.invoice', $cr->invoice->hash) }}"
                                   class="x-btn x-btn--outline x-btn--sm x-btn--icon" aria-label="{{ __('View') }}">
                                    <i class="ri-eye-line" aria-hidden="true"></i>
                                </a>
                            @endif
                            <span class="avisa-history__date">[{{ $cr->created_at?->ldate('Y-m-d H:i') }}]</span>
                            <b>{{ number_format($cr->amount) }} {{ $currency }}</b>
                            @if(isset($crData->message))
                                <i>{{ $crData->message }}</i>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="tab" id="tickets">
                <h2 class="avisa-title">{{ __('Tickets') }}</h2>
                <div class="avisa-scroll">
                    <table class="table table-striped avisa-table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ __('Title') }}</th>
                                <th scope="col">{{ __('Status') }}</th>
                                <th scope="col" class="text-center"><span class="visually-hidden">{{ __('Actions') }}</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customer->main_tickets()->orderByDesc('id')->get() as $i => $ticket)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $ticket->title }}</td>
                                    <td>{{ __($ticket->status) }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('client.ticket.show', $ticket->id) }}"
                                           class="x-btn x-btn--outline x-btn--sm">
                                            <i class="ri-eye-line" aria-hidden="true"></i>
                                            {{ __('View') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">
                                        <x-ui.empty icon="ri-customer-service-2-line" :message="__('Nothing to show yet')"/>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab" id="comments">
                <h2 class="avisa-title">{{ __('Comments') }}</h2>
                @if($commentCount == 0)
                    <x-ui.empty icon="ri-message-2-line"
                                :message="__('You don\'t have any comments, We are so pleased to hear your look-out')"/>
                @else
                    @foreach($customer->comments as $comment)
                        <article class="avisa-comment">
                            <header>
                                <h3>{{ $comment->commentable?->title }} {{ $comment->commentable?->name }}</h3>
                                <span class="comment-date">{{ $comment->created_at?->ldate('Y-m-d') }}</span>
                            </header>
                            <p>{{ $comment->body }}</p>
                        </article>
                    @endforeach
                @endif
            </div>

            <div class="tab" id="submit-ticket">
                <h2 class="avisa-title">{{ __('Submit new ticket') }}</h2>
                <form action="{{ route('client.ticket.submit') }}" method="post" class="avisa-form">
                    @csrf
                    <div class="avisa-field">
                        <label for="title" class="form-label">{{ __('Title') }}</label>
                        <input type="text" id="title" name="title" value="{{ old('title') }}"
                               placeholder="{{ __('Title') }}" class="form-control">
                    </div>
                    <div class="avisa-field">
                        <label for="body" class="form-label">{{ __('Description Text') }}</label>
                        <textarea rows="7" name="body" id="body" class="form-control"
                                  placeholder="{{ __('Your message ...') }}">{{ old('body') }}</textarea>
                    </div>
                    <button type="submit" class="x-btn x-btn--outline x-btn--block">
                        <i class="ri-send-plane-2-line" aria-hidden="true"></i>
                        {{ __('Send ticket') }}
                    </button>
                </form>
            </div>

            <div class="tab" id="addresses">
                <h2 class="avisa-title">{{ __('Addresses') }}</h2>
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

            <div class="tab" id="favs">
                <h2 class="avisa-title">{{ __('Favorites') }}</h2>
                <div class="avisa-favs">
                    @forelse($customer->favorites as $fav)
                        <article class="product-item">
                            <x-ui.image :src="$fav->imgUrl()" :alt="$fav->name" width="160" height="160"/>
                            <div class="product-item__body">
                                <h3><a href="{{ $fav->webUrl() }}">{{ $fav->name }}</a></h3>
                                <p>{{ $fav->excerpt }}</p>
                            </div>
                            <button type="button" class="fav-btn x-btn x-btn--outline x-btn--sm x-btn--icon"
                                    data-slug="{{ $fav->slug }}" data-is-fav="{{ $fav->isFav() }}"
                                    data-bs-custom-class="custom-tooltip"
                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                    title="{{ __('Add to / Remove from favorites') }}"
                                    aria-label="{{ __('Add to / Remove from favorites') }}">
                                <i class="ri-heart-line" aria-hidden="true"></i>
                                <i class="ri-heart-fill" aria-hidden="true"></i>
                            </button>
                        </article>
                    @empty
                        <x-ui.empty icon="ri-hearts-line"/>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-ui.section>
